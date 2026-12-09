<?php

namespace App\Services;

use App\Models\ReservasiModel;
use App\Models\SlotReservasiModel;
use App\Repositories\KendaraanRepository;
use App\Repositories\ReservasiRepository;
use App\Repositories\SlotReservasiRepository;

class ReservasiService
{
    protected $db;

    public function __construct(
        protected ReservasiModel $reservasiModel = new ReservasiModel(),
        protected SlotReservasiModel $slotModel = new SlotReservasiModel(),
        protected ReservasiRepository $reservasiRepo = new ReservasiRepository(),
        protected SlotReservasiRepository $slotRepo = new SlotReservasiRepository(),
        protected KendaraanRepository $kendaraanRepo = new KendaraanRepository(),
        protected AuditService $auditService = new AuditService(),
    ) {
        $this->db = \Config\Database::connect();
    }

    public function buatReservasi(int $pelangganId, array $input, int $actorPenggunaId): int
    {
        $kendaraanId = (int) $input['kendaraan_id'];
        $slotId = (int) $input['slot_reservasi_id'];

        if (! $this->kendaraanRepo->findOwned($kendaraanId, $pelangganId)) {
            throw new \DomainException('Kendaraan tidak valid atau bukan milik Anda.');
        }

        $this->db->transBegin();
        try {
            $slot = $this->slotRepo->findByIdForUpdate($slotId);
            if (! $slot || (int) $slot['status_aktif'] !== 1) {
                throw new \DomainException('Slot reservasi tidak ditemukan atau tidak aktif.');
            }
            if ($slot['tanggal'] < date('Y-m-d')) {
                throw new \DomainException('Tidak dapat memilih tanggal yang sudah berlalu.');
            }

            $terisi = $this->slotRepo->countActiveReservations($slotId);
            if ($terisi >= (int) $slot['kapasitas']) {
                throw new \DomainException('Kapasitas slot waktu ini telah penuh.');
            }

            $kode = 'RSV-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
            $id = (int) $this->reservasiModel->insert([
                'kode_reservasi'    => $kode,
                'pelanggan_id'      => $pelangganId,
                'kendaraan_id'      => $kendaraanId,
                'slot_reservasi_id' => $slotId,
                'keluhan'           => trim($input['keluhan']),
                'status'            => 'MENUNGGU_KONFIRMASI',
            ]);

            $this->auditService->log('BUAT_RESERVASI', 'reservasi', $id, null, ['kode_reservasi' => $kode, 'slot_id' => $slotId], $actorPenggunaId);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyimpan reservasi.');
            }
            $this->db->transCommit();
            return $id;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function rescheduleReservasi(int $reservasiId, int $pelangganId, int $newSlotId, int $actorPenggunaId): void
    {
        $this->db->transBegin();
        try {
            $reservasi = $this->reservasiRepo->findByIdForUpdate($reservasiId);
            if (! $reservasi || (int) $reservasi['pelanggan_id'] !== $pelangganId) {
                throw new \DomainException('Reservasi tidak ditemukan atau bukan milik Anda.');
            }
            if (! in_array($reservasi['status'], ['MENUNGGU_KONFIRMASI', 'DIKONFIRMASI'], true)) {
                throw new \DomainException('Reservasi dengan status saat ini tidak dapat dijadwalkan ulang.');
            }
            $oldSlotId = (int) $reservasi['slot_reservasi_id'];
            if ($oldSlotId === $newSlotId) {
                throw new \DomainException('Silakan pilih slot waktu yang berbeda.');
            }

            // Lock berurutan untuk mencegah deadlock
            $lockIds = [$oldSlotId, $newSlotId];
            sort($lockIds);
            foreach ($lockIds as $lid) {
                $this->slotRepo->findByIdForUpdate($lid);
            }

            $newSlot = $this->slotModel->find($newSlotId);
            if (! $newSlot || (int) $newSlot['status_aktif'] !== 1 || $newSlot['tanggal'] < date('Y-m-d')) {
                throw new \DomainException('Slot pengganti tidak valid atau sudah lewat.');
            }

            $terisiBaru = $this->slotRepo->countActiveReservations($newSlotId);
            if ($terisiBaru >= (int) $newSlot['kapasitas']) {
                throw new \DomainException('Slot waktu pengganti sudah penuh.');
            }

            $this->reservasiModel->update($reservasiId, ['slot_reservasi_id' => $newSlotId]);
            $this->auditService->log(
                'RESCHEDULE_RESERVASI',
                'reservasi',
                $reservasiId,
                ['slot_reservasi_id' => $oldSlotId],
                ['slot_reservasi_id' => $newSlotId],
                $actorPenggunaId
            );

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal mengubah jadwal reservasi.');
            }
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function batalkanReservasi(int $reservasiId, int $actorPenggunaId, ?int $pelangganId = null): void
    {
        $this->db->transBegin();
        try {
            $reservasi = $this->reservasiRepo->findByIdForUpdate($reservasiId);
            if (! $reservasi) {
                throw new \DomainException('Reservasi tidak ditemukan.');
            }
            if ($pelangganId !== null && (int) $reservasi['pelanggan_id'] !== $pelangganId) {
                throw new \DomainException('Anda tidak berhak membatalkan reservasi ini.');
            }
            if (! in_array($reservasi['status'], ['MENUNGGU_KONFIRMASI', 'DIKONFIRMASI'], true)) {
                throw new \DomainException('Reservasi tidak dapat dibatalkan.');
            }

            $this->reservasiModel->update($reservasiId, [
                'status'          => 'DIBATALKAN',
                'dibatalkan_pada' => date('Y-m-d H:i:s'),
            ]);

            $this->auditService->log(
                'BATALKAN_RESERVASI',
                'reservasi',
                $reservasiId,
                ['status' => $reservasi['status']],
                ['status' => 'DIBATALKAN'],
                $actorPenggunaId
            );

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal membatalkan reservasi.');
            }
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function konfirmasiAtauTolak(int $reservasiId, string $statusBaru, int $kasirPenggunaId): void
    {
        if (! in_array($statusBaru, ['DIKONFIRMASI', 'DITOLAK', 'TIDAK_HADIR'], true)) {
            throw new \InvalidArgumentException('Status reservasi tidak valid.');
        }

        $this->db->transBegin();
        try {
            $reservasi = $this->reservasiRepo->findByIdForUpdate($reservasiId);
            if (! $reservasi) {
                throw new \DomainException('Reservasi tidak ditemukan.');
            }
            if ($statusBaru !== 'TIDAK_HADIR' && $reservasi['status'] !== 'MENUNGGU_KONFIRMASI') {
                throw new \DomainException('Hanya reservasi menunggu konfirmasi yang dapat diproses.');
            }
            if ($statusBaru === 'TIDAK_HADIR' && $reservasi['status'] !== 'DIKONFIRMASI') {
                throw new \DomainException('Hanya reservasi terkonfirmasi yang dapat ditandai tidak hadir.');
            }

            $update = ['status' => $statusBaru];
            if ($statusBaru === 'DIKONFIRMASI') {
                $update['dikonfirmasi_pada'] = date('Y-m-d H:i:s');
            }
            $this->reservasiModel->update($reservasiId, $update);

            $this->auditService->log(
                'UPDATE_STATUS_RESERVASI',
                'reservasi',
                $reservasiId,
                ['status' => $reservasi['status']],
                ['status' => $statusBaru],
                $kasirPenggunaId
            );

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal memperbarui status reservasi.');
            }
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function ubahKapasitasSlot(int $slotId, int $kapasitasBaru, int $actorId): ?string
    {
        if ($kapasitasBaru < 0) {
            throw new \InvalidArgumentException('Kapasitas tidak boleh negatif.');
        }

        $this->db->transBegin();
        try {
            $slot = $this->slotRepo->findByIdForUpdate($slotId);
            if (! $slot) {
                throw new \DomainException('Slot reservasi tidak ditemukan.');
            }

            $terisi = $this->slotRepo->countActiveReservations($slotId);
            // BR-07: Penurunan kapasitas TIDAK membatalkan reservasi aktif secara otomatis
            $this->slotModel->update($slotId, ['kapasitas' => $kapasitasBaru]);
            $this->auditService->log(
                'UBAH_KAPASITAS_SLOT',
                'slot_reservasi',
                $slotId,
                ['kapasitas' => $slot['kapasitas']],
                ['kapasitas' => $kapasitasBaru, 'reservasi_aktif' => $terisi],
                $actorId
            );

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal mengubah kapasitas slot.');
            }
            $this->db->transCommit();

            if ($kapasitasBaru < $terisi) {
                return "Kapasitas diperbarui menjadi {$kapasitasBaru}. Terdapat {$terisi} reservasi aktif yang tetap dipertahankan (BR-07).";
            }
            return null;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }
}

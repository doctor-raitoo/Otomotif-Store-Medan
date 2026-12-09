<?php

namespace App\Services;

use App\Models\AntreanModel;
use App\Models\KaryawanModel;
use App\Models\KerusakanTambahanModel;
use App\Models\PenugasanMekanikModel;
use App\Models\ReservasiModel;
use App\Models\TindakanServisModel;
use App\Models\WorkOrderModel;
use App\Repositories\EstimasiRepository;
use App\Repositories\WorkOrderRepository;

class WorkOrderService
{
    protected $db;

    public function __construct(
        protected WorkOrderModel $woModel = new WorkOrderModel(),
        protected PenugasanMekanikModel $penugasanModel = new PenugasanMekanikModel(),
        protected TindakanServisModel $tindakanModel = new TindakanServisModel(),
        protected KerusakanTambahanModel $kerusakanModel = new KerusakanTambahanModel(),
        protected ReservasiModel $reservasiModel = new ReservasiModel(),
        protected AntreanModel $antreanModel = new AntreanModel(),
        protected KaryawanModel $karyawanModel = new KaryawanModel(),
        protected WorkOrderRepository $woRepo = new WorkOrderRepository(),
        protected EstimasiRepository $estimasiRepo = new EstimasiRepository(),
        protected AuditService $auditService = new AuditService(),
    ) {
        $this->db = \Config\Database::connect();
    }

    public function buatWorkOrder(array $input, int $kasirPenggunaId): int
    {
        $this->db->transBegin();
        try {
            $reservasiId = ! empty($input['reservasi_id']) ? (int) $input['reservasi_id'] : null;
            $antreanId = ! empty($input['antrean_id']) ? (int) $input['antrean_id'] : null;

            if ($reservasiId !== null) {
                $existing = $this->woModel->where('reservasi_id', $reservasiId)->first();
                if ($existing) {
                    throw new \DomainException('Reservasi ini sudah memiliki Work Order (' . $existing['kode_work_order'] . ').');
                }
            }
            if ($antreanId !== null) {
                $existingAntrean = $this->woModel->where('antrean_id', $antreanId)->first();
                if ($existingAntrean) {
                    throw new \DomainException('Antrean ini sudah memiliki Work Order (' . $existingAntrean['kode_work_order'] . ').');
                }
            }

            $pelangganId = (int) $input['pelanggan_id'];
            $kendaraanId = (int) $input['kendaraan_id'];
            $kodeWo = 'WO-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));

            $woId = (int) $this->woModel->insert([
                'kode_work_order' => $kodeWo,
                'pelanggan_id'    => $pelangganId,
                'kendaraan_id'    => $kendaraanId,
                'reservasi_id'    => $reservasiId,
                'antrean_id'      => $antreanId,
                'jenis_pekerjaan' => $input['jenis_pekerjaan'] ?? ($reservasiId ? 'RESERVASI' : 'WALK_IN'),
                'keluhan'         => trim($input['keluhan']),
                'status'          => 'MENUNGGU_PENUGASAN',
                'dibuka_pada'     => date('Y-m-d H:i:s'),
                'catatan'         => trim($input['catatan'] ?? ''),
            ]);

            if ($antreanId !== null) {
                $this->antreanModel->update($antreanId, ['status_antrean' => 'SEDANG_DILAYANI']);
            }

            if (! empty($input['mekanik_ids']) && is_array($input['mekanik_ids'])) {
                $this->tugaskanMekanikInternal($woId, $input['mekanik_ids'], $kasirPenggunaId);
            }

            $this->auditService->log('BUAT_WORK_ORDER', 'work_order', $woId, null, ['kode_work_order' => $kodeWo], $kasirPenggunaId);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal membuat Work Order.');
            }
            $this->db->transCommit();
            return $woId;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function tugaskanMekanik(int $workOrderId, array $karyawanIds, int $actorId): void
    {
        $this->db->transBegin();
        try {
            $this->tugaskanMekanikInternal($workOrderId, $karyawanIds, $actorId);
            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal menugaskan mekanik.');
            }
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    private function tugaskanMekanikInternal(int $workOrderId, array $karyawanIds, int $actorId): void
    {
        $wo = $this->woRepo->findByIdForUpdate($workOrderId);
        if (! $wo) {
            throw new \DomainException('Work Order tidak ditemukan.');
        }

        $assigned = 0;
        foreach ($karyawanIds as $kid) {
            $kid = (int) $kid;
            if ($kid <= 0) {
                continue;
            }
            $sudah = $this->penugasanModel
                ->where('work_order_id', $workOrderId)
                ->where('karyawan_id', $kid)
                ->where('status_penugasan', 'AKTIF')
                ->first();
            if (! $sudah) {
                $this->penugasanModel->insert([
                    'work_order_id'    => $workOrderId,
                    'karyawan_id'      => $kid,
                    'status_penugasan' => 'AKTIF',
                    'ditugaskan_pada'  => date('Y-m-d H:i:s'),
                ]);
                $assigned++;
            }
        }

        if ($assigned > 0 && $wo['status'] === 'MENUNGGU_PENUGASAN') {
            $this->woModel->update($workOrderId, ['status' => 'MENUNGGU_PEMERIKSAAN']);
        }
        $this->auditService->log('TUGASKAN_MEKANIK', 'work_order', $workOrderId, null, ['karyawan_ids' => $karyawanIds], $actorId);
    }

    public function catatTindakanServis(int $workOrderId, int $mekanikKaryawanId, array $input, int $actorPenggunaId): int
    {
        if (! $this->woRepo->isMekanikAssigned($workOrderId, $mekanikKaryawanId)) {
            throw new \DomainException('Anda tidak ditugaskan pada Work Order ini.');
        }

        $this->db->transBegin();
        try {
            $wo = $this->woRepo->findByIdForUpdate($workOrderId);
            if (! $wo) {
                throw new \DomainException('Work Order tidak ditemukan.');
            }

            // HARD GUARD BR-04: Wajib ada estimasi awal yang DISETUJUI pelanggan
            if (! $this->estimasiRepo->hasApprovedInitialEstimate($workOrderId)
                || ! in_array($wo['status'], ['SIAP_DIKERJAKAN', 'DALAM_PENGERJAAN'], true)) {
                throw new \DomainException('Pekerjaan servis dikunci (BR-04): Estimasi biaya awal belum disetujui oleh pelanggan.');
            }

            $id = (int) $this->tindakanModel->insert([
                'work_order_id'      => $workOrderId,
                'mekanik_id'         => $mekanikKaryawanId,
                'deskripsi_tindakan' => trim($input['deskripsi_tindakan']),
                'hasil_tindakan'     => trim($input['hasil_tindakan'] ?? ''),
                'tanggal_tindakan'   => date('Y-m-d H:i:s'),
            ]);

            $updateWo = ['status' => 'DALAM_PENGERJAAN'];
            if (empty($wo['dimulai_pada'])) {
                $updateWo['dimulai_pada'] = date('Y-m-d H:i:s');
            }
            $this->woModel->update($workOrderId, $updateWo);

            $this->auditService->log('CATAT_TINDAKAN_SERVIS', 'tindakan_servis', $id, null, ['work_order_id' => $workOrderId], $actorPenggunaId);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal mencatat tindakan servis.');
            }
            $this->db->transCommit();
            return $id;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function laporkanKerusakanTambahan(int $workOrderId, int $mekanikKaryawanId, array $input, int $actorPenggunaId): int
    {
        if (! $this->woRepo->isMekanikAssigned($workOrderId, $mekanikKaryawanId)) {
            throw new \DomainException('Anda tidak ditugaskan pada Work Order ini.');
        }

        $this->db->transBegin();
        try {
            $id = (int) $this->kerusakanModel->insert([
                'work_order_id'         => $workOrderId,
                'mekanik_id'            => $mekanikKaryawanId,
                'deskripsi_kerusakan'   => trim($input['deskripsi_kerusakan']),
                'rekomendasi_perbaikan' => trim($input['rekomendasi_perbaikan']),
                'status_persetujuan'    => 'MENUNGGU',
                'dicatat_pada'          => date('Y-m-d H:i:s'),
            ]);

            $this->woModel->update($workOrderId, ['status' => 'MENUNGGU_PERSETUJUAN_TAMBAHAN']);
            $this->auditService->log('LAPOR_KERUSAKAN_TAMBAHAN', 'kerusakan_tambahan', $id, null, ['work_order_id' => $workOrderId], $actorPenggunaId);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal melaporkan kerusakan tambahan.');
            }
            $this->db->transCommit();
            return $id;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function tandaiSiapPeriksaAkhir(int $workOrderId, int $mekanikKaryawanId, int $actorPenggunaId): void
    {
        if (! $this->woRepo->isMekanikAssigned($workOrderId, $mekanikKaryawanId)) {
            throw new \DomainException('Anda tidak ditugaskan pada Work Order ini.');
        }

        $wo = $this->woModel->find($workOrderId);
        if (! $wo || ! in_array($wo['status'], ['DALAM_PENGERJAAN', 'SIAP_DIKERJAKAN'], true)) {
            throw new \DomainException('Status Work Order tidak valid untuk ditandai selesai pengerjaan.');
        }

        $this->woModel->update($workOrderId, ['status' => 'MENUNGGU_PEMERIKSAAN_AKHIR']);
        $this->auditService->log('SIAP_PERIKSA_AKHIR', 'work_order', $workOrderId, ['status' => $wo['status']], ['status' => 'MENUNGGU_PEMERIKSAAN_AKHIR'], $actorPenggunaId);
    }

    public function selesaikanWorkOrder(int $workOrderId, int $kasirPenggunaId): void
    {
        $this->db->transBegin();
        try {
            $wo = $this->woRepo->findByIdForUpdate($workOrderId);
            if (! $wo) {
                throw new \DomainException('Work Order tidak ditemukan.');
            }

            $pendingEst = $this->db->table('estimasi_biaya')
                ->where('work_order_id', $workOrderId)
                ->where('status', 'MENUNGGU_PERSETUJUAN')
                ->countAllResults();
            if ($pendingEst > 0) {
                throw new \DomainException('Masih ada estimasi biaya yang menunggu persetujuan pelanggan.');
            }

            $pendingParts = $this->db->table('permintaan_barang')
                ->where('work_order_id', $workOrderId)
                ->whereIn('status', ['DIAMBIL', 'DIAMBIL_SEBAGIAN', 'DIGUNAKAN_SEBAGIAN', 'MENUNGGU_PENGEMBALIAN'])
                ->countAllResults();
            if ($pendingParts > 0) {
                throw new \DomainException('Masih ada permintaan suku cadang yang belum dikonfirmasi pemakaian/pengembaliannya.');
            }

            $now = date('Y-m-d H:i:s');
            $this->woModel->update($workOrderId, [
                'status'       => 'SELESAI',
                'selesai_pada' => $now,
            ]);

            if (! empty($wo['antrean_id'])) {
                $this->antreanModel->update((int) $wo['antrean_id'], ['status_antrean' => 'SELESAI']);
            }
            if (! empty($wo['reservasi_id'])) {
                $this->reservasiModel->update((int) $wo['reservasi_id'], ['status' => 'SELESAI']);
            }

            $this->db->table('penugasan_mekanik')
                ->where('work_order_id', $workOrderId)
                ->where('status_penugasan', 'AKTIF')
                ->update(['status_penugasan' => 'SELESAI', 'selesai_pada' => $now]);

            $this->auditService->log('SELESAIKAN_WORK_ORDER', 'work_order', $workOrderId, ['status' => $wo['status']], ['status' => 'SELESAI'], $kasirPenggunaId);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyelesaikan Work Order.');
            }
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }
}

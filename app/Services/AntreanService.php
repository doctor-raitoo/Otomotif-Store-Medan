<?php

namespace App\Services;

use App\Models\AntreanModel;
use App\Models\ReservasiModel;
use App\Repositories\AntreanRepository;
use App\Repositories\KendaraanRepository;

class AntreanService
{
    protected $db;

    public function __construct(
        protected AntreanModel $antreanModel = new AntreanModel(),
        protected ReservasiModel $reservasiModel = new ReservasiModel(),
        protected AntreanRepository $antreanRepo = new AntreanRepository(),
        protected KendaraanRepository $kendaraanRepo = new KendaraanRepository(),
        protected AuditService $auditService = new AuditService(),
    ) {
        $this->db = \Config\Database::connect();
    }

    public function daftarkanDariReservasi(int $reservasiId, int $kasirPenggunaId): int
    {
        $reservasi = $this->reservasiModel->find($reservasiId);
        if (! $reservasi || $reservasi['status'] !== 'DIKONFIRMASI') {
            throw new \DomainException('Reservasi harus berstatus DIKONFIRMASI untuk masuk antrean.');
        }

        $sudahAda = $this->antreanModel->where('reservasi_id', $reservasiId)->first();
        if ($sudahAda) {
            throw new \DomainException('Reservasi ini sudah terdaftar dalam antrean.');
        }

        return $this->daftarkanAntrean(
            'RESERVASI',
            (int) $reservasi['pelanggan_id'],
            (int) $reservasi['kendaraan_id'],
            $reservasiId,
            $kasirPenggunaId
        );
    }

    public function daftarkanAntrean(string $jenisAntrean, int $pelangganId, int $kendaraanId, ?int $reservasiId, int $actorId): int
    {
        if (! in_array($jenisAntrean, ['RESERVASI', 'WALK_IN'], true)) {
            throw new \InvalidArgumentException('Jenis antrean tidak valid.');
        }

        if (! $this->kendaraanRepo->findOwned($kendaraanId, $pelangganId)) {
            throw new \DomainException('Kendaraan tidak terdaftar atas pelanggan tersebut.');
        }

        $today = date('Y-m-d');
        $this->db->transBegin();
        try {
            $nomor = $this->antreanRepo->getNextNomorAntreanForUpdate($today);
            // BR-02: Prioritas RESERVASI selalu di atas WALK_IN
            $prioritas = ($jenisAntrean === 'RESERVASI') ? (100 + $nomor) : (10000 + $nomor);

            $id = (int) $this->antreanModel->insert([
                'reservasi_id'     => $reservasiId,
                'pelanggan_id'     => $pelangganId,
                'kendaraan_id'     => $kendaraanId,
                'tanggal_antrean'  => $today,
                'nomor_antrean'    => $nomor,
                'jenis_antrean'    => $jenisAntrean,
                'waktu_kedatangan' => date('Y-m-d H:i:s'),
                'status_antrean'   => 'MENUNGGU',
                'urutan_prioritas' => $prioritas,
            ]);

            $this->auditService->log('DAFTAR_ANTREAN', 'antrean', $id, null, [
                'jenis' => $jenisAntrean, 'nomor' => $nomor, 'prioritas' => $prioritas,
            ], $actorId);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal mendaftarkan antrean.');
            }
            $this->db->transCommit();
            return $id;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function panggilAntrean(int $antreanId, int $kasirPenggunaId): void
    {
        $row = $this->antreanModel->find($antreanId);
        if (! $row || $row['status_antrean'] !== 'MENUNGGU') {
            throw new \DomainException('Antrean tidak dalam status MENUNGGU.');
        }
        $this->antreanModel->update($antreanId, ['status_antrean' => 'DIPANGGIL']);
        $this->auditService->log('PANGGIL_ANTREAN', 'antrean', $antreanId, ['status_antrean' => 'MENUNGGU'], ['status_antrean' => 'DIPANGGIL'], $kasirPenggunaId);
    }
}

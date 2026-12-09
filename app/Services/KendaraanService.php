<?php

namespace App\Services;

use App\Models\KendaraanModel;
use App\Repositories\KendaraanRepository;

class KendaraanService
{
    public function __construct(
        protected KendaraanModel $model = new KendaraanModel(),
        protected KendaraanRepository $repo = new KendaraanRepository(),
        protected AuditService $auditService = new AuditService(),
    ) {
    }

    public function tambah(int $pelangganId, array $input, ?int $actorId = null): int
    {
        $nopol = strtoupper(trim($input['nomor_polisi']));
        if ($this->repo->existsNomorPolisi($nopol)) {
            throw new \DomainException('Nomor polisi ' . $nopol . ' sudah terdaftar di sistem.');
        }

        $id = (int) $this->model->insert([
            'pelanggan_id'    => $pelangganId,
            'nomor_polisi'    => $nopol,
            'merek'           => trim($input['merek']),
            'model'           => trim($input['model']),
            'tahun_produksi'  => ! empty($input['tahun_produksi']) ? (int) $input['tahun_produksi'] : null,
            'warna'           => trim($input['warna'] ?? ''),
            'jenis_transmisi' => trim($input['jenis_transmisi'] ?? 'Manual'),
        ]);

        $this->auditService->log('TAMBAH_KENDARAAN', 'kendaraan', $id, null, ['nomor_polisi' => $nopol], $actorId);
        return $id;
    }

    public function ubah(int $kendaraanId, int $pelangganId, array $input, ?int $actorId = null): void
    {
        $existing = $this->repo->findOwned($kendaraanId, $pelangganId);
        if (! $existing) {
            throw new \DomainException('Kendaraan tidak ditemukan atau bukan milik Anda.');
        }

        $nopol = strtoupper(trim($input['nomor_polisi']));
        if ($this->repo->existsNomorPolisi($nopol, $kendaraanId)) {
            throw new \DomainException('Nomor polisi ' . $nopol . ' sudah digunakan kendaraan lain.');
        }

        $this->model->update($kendaraanId, [
            'nomor_polisi'    => $nopol,
            'merek'           => trim($input['merek']),
            'model'           => trim($input['model']),
            'tahun_produksi'  => ! empty($input['tahun_produksi']) ? (int) $input['tahun_produksi'] : null,
            'warna'           => trim($input['warna'] ?? ''),
            'jenis_transmisi' => trim($input['jenis_transmisi'] ?? 'Manual'),
        ]);

        $this->auditService->log('UBAH_KENDARAAN', 'kendaraan', $kendaraanId, $existing, ['nomor_polisi' => $nopol], $actorId);
    }
}

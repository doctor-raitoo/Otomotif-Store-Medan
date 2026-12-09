<?php

namespace App\Repositories;

use App\Models\KendaraanModel;

class KendaraanRepository
{
    public function __construct(protected KendaraanModel $model = new KendaraanModel())
    {
    }

    public function getByPelanggan(int $pelangganId): array
    {
        return $this->model->where('pelanggan_id', $pelangganId)->orderBy('id', 'DESC')->findAll();
    }

    public function findOwned(int $kendaraanId, int $pelangganId): ?array
    {
        return $this->model->where('id', $kendaraanId)->where('pelanggan_id', $pelangganId)->first();
    }

    public function existsNomorPolisi(string $nopol, ?int $excludeId = null): bool
    {
        $builder = $this->model->where('nomor_polisi', strtoupper(trim($nopol)));
        if ($excludeId !== null) {
            $builder->where('id !=', $excludeId);
        }
        return $builder->countAllResults() > 0;
    }
}

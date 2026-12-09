<?php

namespace App\Repositories;

use App\Models\LogAktivitasModel;

class LogAktivitasRepository
{
    public function __construct(protected LogAktivitasModel $model = new LogAktivitasModel())
    {
    }

    public function create(array $data): int
    {
        return (int) $this->model->insert($data);
    }

    public function getRecent(int $limit = 50): array
    {
        return $this->model
            ->select('log_aktivitas.*, pengguna.nama AS nama_pengguna')
            ->join('pengguna', 'pengguna.id = log_aktivitas.pengguna_id', 'left')
            ->orderBy('log_aktivitas.waktu_aktivitas', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}

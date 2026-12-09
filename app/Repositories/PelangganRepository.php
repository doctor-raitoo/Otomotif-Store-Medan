<?php

namespace App\Repositories;

class PelangganRepository
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getAllWithUser(?string $search = null): array
    {
        $builder = $this->db->table('pelanggan pl')
            ->select('pl.*, p.nama, p.email, p.nomor_telepon, p.status_aktif, (SELECT COUNT(*) FROM kendaraan k WHERE k.pelanggan_id = pl.id) AS jumlah_kendaraan')
            ->join('pengguna p', 'p.id = pl.pengguna_id');

        if ($search) {
            $builder->groupStart()
                ->like('p.nama', $search)
                ->orLike('p.nomor_telepon', $search)
                ->orLike('pl.kode_pelanggan', $search)
                ->groupEnd();
        }

        return $builder->orderBy('pl.id', 'DESC')->get()->getResultArray();
    }

    public function findByIdWithUser(int $pelangganId): ?array
    {
        $row = $this->db->table('pelanggan pl')
            ->select('pl.*, p.nama, p.email, p.nomor_telepon, p.status_aktif')
            ->join('pengguna p', 'p.id = pl.pengguna_id')
            ->where('pl.id', $pelangganId)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }
}

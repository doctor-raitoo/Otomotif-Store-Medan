<?php

namespace App\Repositories;

class PergerakanStokRepository
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getRecent(int $limit = 100): array
    {
        return $this->db->table('pergerakan_stok ps')
            ->select('ps.*, b.kode_barang, b.nama_barang, p.nama AS nama_pengguna, pv.nama AS nama_verifikator')
            ->join('barang b', 'b.id = ps.barang_id')
            ->join('pengguna p', 'p.id = ps.pengguna_id')
            ->join('pengguna pv', 'pv.id = ps.pengguna_verifikasi_id', 'left')
            ->orderBy('ps.id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }
}

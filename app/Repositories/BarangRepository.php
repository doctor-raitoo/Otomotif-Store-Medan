<?php

namespace App\Repositories;

class BarangRepository
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function findByIdForUpdate(int $barangId): ?array
    {
        $row = $this->db->query('SELECT * FROM barang WHERE id = ? FOR UPDATE', [$barangId])->getRowArray();
        return $row ?: null;
    }

    public function getAllWithKategori(?string $jenis = null): array
    {
        $builder = $this->db->table('barang b')
            ->select('b.*, kb.nama_kategori')
            ->join('kategori_barang kb', 'kb.id = b.kategori_barang_id');

        if ($jenis && $jenis !== 'SEMUA') {
            $builder->where('b.jenis_barang', $jenis);
        }

        return $builder->orderBy('b.nama_barang', 'ASC')->get()->getResultArray();
    }
}

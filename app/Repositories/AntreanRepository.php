<?php

namespace App\Repositories;

class AntreanRepository
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getByTanggal(string $tanggal): array
    {
        return $this->db->table('antrean a')
            ->select('a.*, p.nama AS nama_pelanggan, p.nomor_telepon, k.nomor_polisi, k.merek, k.model, r.kode_reservasi, wo.id AS work_order_id, wo.kode_work_order')
            ->join('pelanggan pl', 'pl.id = a.pelanggan_id')
            ->join('pengguna p', 'p.id = pl.pengguna_id')
            ->join('kendaraan k', 'k.id = a.kendaraan_id')
            ->join('reservasi r', 'r.id = a.reservasi_id', 'left')
            ->join('work_order wo', 'wo.antrean_id = a.id', 'left')
            ->where('a.tanggal_antrean', $tanggal)
            ->orderBy('a.urutan_prioritas', 'ASC')
            ->orderBy('a.nomor_antrean', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getNextNomorAntreanForUpdate(string $tanggal): int
    {
        $row = $this->db->query(
            'SELECT COALESCE(MAX(nomor_antrean), 0) AS max_no FROM antrean WHERE tanggal_antrean = ? FOR UPDATE',
            [$tanggal]
        )->getRowArray();

        return ((int) ($row['max_no'] ?? 0)) + 1;
    }
}

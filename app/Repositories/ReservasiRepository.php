<?php

namespace App\Repositories;

class ReservasiRepository
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getByPelanggan(int $pelangganId): array
    {
        return $this->db->table('reservasi r')
            ->select('r.*, k.nomor_polisi, k.merek, k.model, s.tanggal, s.waktu_mulai, s.waktu_selesai')
            ->join('kendaraan k', 'k.id = r.kendaraan_id')
            ->join('slot_reservasi s', 's.id = r.slot_reservasi_id')
            ->where('r.pelanggan_id', $pelangganId)
            ->orderBy('s.tanggal', 'DESC')
            ->orderBy('r.id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getAllForAdmin(?string $status = null): array
    {
        $builder = $this->db->table('reservasi r')
            ->select('r.*, p.nama AS nama_pelanggan, p.nomor_telepon, k.nomor_polisi, k.merek, k.model, s.tanggal, s.waktu_mulai, s.waktu_selesai, a.id AS antrean_id, wo.id AS work_order_id')
            ->join('pelanggan pl', 'pl.id = r.pelanggan_id')
            ->join('pengguna p', 'p.id = pl.pengguna_id')
            ->join('kendaraan k', 'k.id = r.kendaraan_id')
            ->join('slot_reservasi s', 's.id = r.slot_reservasi_id')
            ->join('antrean a', 'a.reservasi_id = r.id', 'left')
            ->join('work_order wo', 'wo.reservasi_id = r.id', 'left');

        if ($status && $status !== 'SEMUA') {
            $builder->where('r.status', $status);
        }

        return $builder->orderBy('s.tanggal', 'DESC')->orderBy('s.waktu_mulai', 'ASC')->get()->getResultArray();
    }

    public function findByIdForUpdate(int $id): ?array
    {
        $row = $this->db->query('SELECT * FROM reservasi WHERE id = ? FOR UPDATE', [$id])->getRowArray();
        return $row ?: null;
    }
}

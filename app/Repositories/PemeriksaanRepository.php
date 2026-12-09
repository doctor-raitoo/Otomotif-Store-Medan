<?php

namespace App\Repositories;

class PemeriksaanRepository
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getPemeriksaanByWo(int $workOrderId): array
    {
        return $this->db->table('pemeriksaan pm')
            ->select('pm.*, p.nama AS nama_mekanik')
            ->join('karyawan kr', 'kr.id = pm.mekanik_id')
            ->join('pengguna p', 'p.id = kr.pengguna_id')
            ->where('pm.work_order_id', $workOrderId)
            ->orderBy('pm.tanggal_pemeriksaan', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getTindakanByWo(int $workOrderId): array
    {
        return $this->db->table('tindakan_servis ts')
            ->select('ts.*, p.nama AS nama_mekanik')
            ->join('karyawan kr', 'kr.id = ts.mekanik_id')
            ->join('pengguna p', 'p.id = kr.pengguna_id')
            ->where('ts.work_order_id', $workOrderId)
            ->orderBy('ts.tanggal_tindakan', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getKerusakanTambahanByWo(int $workOrderId): array
    {
        return $this->db->table('kerusakan_tambahan kt')
            ->select('kt.*, p.nama AS nama_mekanik')
            ->join('karyawan kr', 'kr.id = kt.mekanik_id')
            ->join('pengguna p', 'p.id = kr.pengguna_id')
            ->where('kt.work_order_id', $workOrderId)
            ->orderBy('kt.dicatat_pada', 'DESC')
            ->get()
            ->getResultArray();
    }
}

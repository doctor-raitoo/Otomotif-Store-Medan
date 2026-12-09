<?php

namespace App\Repositories;

class WorkOrderRepository
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getAllWithRelations(?string $status = null): array
    {
        $builder = $this->db->table('work_order wo')
            ->select('wo.*, p.nama AS nama_pelanggan, p.nomor_telepon, k.nomor_polisi, k.merek, k.model, tr.id AS transaksi_id, tr.kode_transaksi')
            ->join('pelanggan pl', 'pl.id = wo.pelanggan_id')
            ->join('pengguna p', 'p.id = pl.pengguna_id')
            ->join('kendaraan k', 'k.id = wo.kendaraan_id')
            ->join('transaksi tr', 'tr.work_order_id = wo.id', 'left');

        if ($status && $status !== 'SEMUA') {
            $builder->where('wo.status', $status);
        }

        return $builder->orderBy('wo.id', 'DESC')->get()->getResultArray();
    }

    public function getAssignedToMekanik(int $karyawanId): array
    {
        return $this->db->table('work_order wo')
            ->select('wo.*, p.nama AS nama_pelanggan, k.nomor_polisi, k.merek, k.model, pm.status_penugasan')
            ->join('penugasan_mekanik pm', 'pm.work_order_id = wo.id')
            ->join('pelanggan pl', 'pl.id = wo.pelanggan_id')
            ->join('pengguna p', 'p.id = pl.pengguna_id')
            ->join('kendaraan k', 'k.id = wo.kendaraan_id')
            ->where('pm.karyawan_id', $karyawanId)
            ->where('pm.status_penugasan !=', 'DIBATALKAN')
            ->orderBy('wo.id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getByPelanggan(int $pelangganId): array
    {
        return $this->db->table('work_order wo')
            ->select('wo.*, k.nomor_polisi, k.merek, k.model, tr.id AS transaksi_id')
            ->join('kendaraan k', 'k.id = wo.kendaraan_id')
            ->join('transaksi tr', 'tr.work_order_id = wo.id', 'left')
            ->where('wo.pelanggan_id', $pelangganId)
            ->orderBy('wo.id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function findDetail(int $workOrderId): ?array
    {
        $row = $this->db->table('work_order wo')
            ->select('wo.*, p.nama AS nama_pelanggan, p.nomor_telepon, k.nomor_polisi, k.merek, k.model, k.tahun_produksi, k.jenis_transmisi, tr.id AS transaksi_id')
            ->join('pelanggan pl', 'pl.id = wo.pelanggan_id')
            ->join('pengguna p', 'p.id = pl.pengguna_id')
            ->join('kendaraan k', 'k.id = wo.kendaraan_id')
            ->join('transaksi tr', 'tr.work_order_id = wo.id', 'left')
            ->where('wo.id', $workOrderId)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function findByIdForUpdate(int $id): ?array
    {
        $row = $this->db->query('SELECT * FROM work_order WHERE id = ? FOR UPDATE', [$id])->getRowArray();
        return $row ?: null;
    }

    public function getMekanikDitugaskan(int $workOrderId): array
    {
        return $this->db->table('penugasan_mekanik pm')
            ->select('pm.*, kr.kode_karyawan, kr.spesialisasi, p.nama')
            ->join('karyawan kr', 'kr.id = pm.karyawan_id')
            ->join('pengguna p', 'p.id = kr.pengguna_id')
            ->where('pm.work_order_id', $workOrderId)
            ->where('pm.status_penugasan !=', 'DIBATALKAN')
            ->get()
            ->getResultArray();
    }

    public function isMekanikAssigned(int $workOrderId, int $karyawanId): bool
    {
        return $this->db->table('penugasan_mekanik')
            ->where('work_order_id', $workOrderId)
            ->where('karyawan_id', $karyawanId)
            ->where('status_penugasan', 'AKTIF')
            ->countAllResults() > 0;
    }

    public function getRiwayatKendaraan(int $kendaraanId, ?int $excludeWoId = null): array
    {
        $builder = $this->db->table('work_order wo')
            ->select('wo.id, wo.kode_work_order, wo.keluhan, wo.status, wo.dibuka_pada, wo.selesai_pada')
            ->where('wo.kendaraan_id', $kendaraanId)
            ->where('wo.status', 'SELESAI');
        if ($excludeWoId) {
            $builder->where('wo.id !=', $excludeWoId);
        }
        return $builder->orderBy('wo.id', 'DESC')->get()->getResultArray();
    }
}

<?php

namespace App\Repositories;

class EstimasiRepository
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getByWorkOrder(int $workOrderId): array
    {
        $estimasiList = $this->db->table('estimasi_biaya eb')
            ->select('eb.*, p.nama AS pembuat_nama')
            ->join('pengguna p', 'p.id = eb.dibuat_oleh')
            ->where('eb.work_order_id', $workOrderId)
            ->orderBy('eb.id', 'DESC')
            ->get()
            ->getResultArray();

        foreach ($estimasiList as &$eb) {
            $eb['items'] = $this->db->table('detail_estimasi')
                ->where('estimasi_id', (int) $eb['id'])
                ->get()
                ->getResultArray();
        }

        return $estimasiList;
    }

    public function hasApprovedInitialEstimate(int $workOrderId): bool
    {
        return $this->db->table('estimasi_biaya')
            ->where('work_order_id', $workOrderId)
            ->where('jenis_estimasi', 'AWAL')
            ->where('status', 'DISETUJUI')
            ->countAllResults() > 0;
    }

    public function getNextRevisi(int $workOrderId, string $jenis): int
    {
        $row = $this->db->table('estimasi_biaya')
            ->selectMax('nomor_revisi', 'max_rev')
            ->where('work_order_id', $workOrderId)
            ->where('jenis_estimasi', $jenis)
            ->get()
            ->getRowArray();

        return ((int) ($row['max_rev'] ?? 0)) + 1;
    }
}

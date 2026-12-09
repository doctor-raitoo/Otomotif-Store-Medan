<?php

namespace App\Repositories;

class PembayaranRepository
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function findByIdForUpdate(int $id): ?array
    {
        $row = $this->db->query('SELECT * FROM pembayaran WHERE id = ? FOR UPDATE', [$id])->getRowArray();
        return $row ?: null;
    }

    public function sumVerifiedByTransaksi(int $transaksiId): float
    {
        $row = $this->db->table('pembayaran')
            ->selectSum('jumlah_bayar', 'total')
            ->where('transaksi_id', $transaksiId)
            ->where('status_pembayaran', 'TERVERIFIKASI')
            ->get()
            ->getRowArray();

        return (float) ($row['total'] ?? 0);
    }

    public function countPendingVerification(): int
    {
        return $this->db->table('pembayaran')->where('status_pembayaran', 'MENUNGGU_VERIFIKASI')->countAllResults();
    }
}

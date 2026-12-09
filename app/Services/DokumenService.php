<?php

namespace App\Services;

use App\Models\InvoiceModel;
use App\Models\KuitansiPembayaranModel;

class DokumenService
{
    protected $db;

    public function __construct(
        protected InvoiceModel $invoiceModel = new InvoiceModel(),
        protected KuitansiPembayaranModel $kuitansiModel = new KuitansiPembayaranModel(),
    ) {
        $this->db = \Config\Database::connect();
    }

    public function terbitkanInvoice(int $transaksiId, float $totalTagihan): int
    {
        $existing = $this->invoiceModel->where('transaksi_id', $transaksiId)->first();
        if ($existing) {
            return (int) $existing['id'];
        }

        $count = $this->invoiceModel->countAllResults() + 1;
        $nomor = generate_nomor_dokumen('INV', $count);

        return (int) $this->invoiceModel->insert([
            'transaksi_id'   => $transaksiId,
            'nomor_invoice'  => $nomor,
            'tanggal_terbit' => date('Y-m-d H:i:s'),
            'total_tagihan'  => $totalTagihan,
        ]);
    }

    public function terbitkanKuitansi(int $pembayaranId): int
    {
        $existing = $this->kuitansiModel->where('pembayaran_id', $pembayaranId)->first();
        if ($existing) {
            return (int) $existing['id'];
        }

        $count = $this->kuitansiModel->countAllResults() + 1;
        $nomor = generate_nomor_dokumen('KWT', $count);

        return (int) $this->kuitansiModel->insert([
            'pembayaran_id'  => $pembayaranId,
            'nomor_kuitansi' => $nomor,
            'tanggal_terbit' => date('Y-m-d H:i:s'),
        ]);
    }
}

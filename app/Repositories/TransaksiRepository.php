<?php

namespace App\Repositories;

class TransaksiRepository
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getAllWithSummary(?string $filter = null): array
    {
        $builder = $this->db->table('transaksi t')
            ->select('t.*, p.nama AS nama_pelanggan, k.nomor_polisi, wo.kode_work_order, inv.id AS invoice_id, inv.nomor_invoice')
            ->join('pelanggan pl', 'pl.id = t.pelanggan_id', 'left')
            ->join('pengguna p', 'p.id = pl.pengguna_id', 'left')
            ->join('work_order wo', 'wo.id = t.work_order_id', 'left')
            ->join('kendaraan k', 'k.id = wo.kendaraan_id', 'left')
            ->join('invoice inv', 'inv.transaksi_id = t.id', 'left');

        if ($filter === 'SERVIS') {
            $builder->where('t.jenis_transaksi', 'SERVIS');
        } elseif ($filter === 'PENJUALAN_LANGSUNG') {
            $builder->where('t.jenis_transaksi', 'PENJUALAN_LANGSUNG');
        } elseif ($filter === 'PERLU_VERIFIKASI') {
            $builder->where("EXISTS (SELECT 1 FROM pembayaran pb WHERE pb.transaksi_id = t.id AND pb.status_pembayaran = 'MENUNGGU_VERIFIKASI')", null, false);
        } elseif ($filter === 'TERVERIFIKASI') {
            $builder->where('t.status_pembayaran', 'LUNAS');
        }

        return $builder->orderBy('t.id', 'DESC')->get()->getResultArray();
    }

    public function findDetail(int $transaksiId): ?array
    {
        $row = $this->db->table('transaksi t')
            ->select('t.*, p.nama AS nama_pelanggan, p.nomor_telepon, k.nomor_polisi, k.merek, k.model, wo.kode_work_order, inv.id AS invoice_id, inv.nomor_invoice, inv.tanggal_terbit AS invoice_tanggal')
            ->join('pelanggan pl', 'pl.id = t.pelanggan_id', 'left')
            ->join('pengguna p', 'p.id = pl.pengguna_id', 'left')
            ->join('work_order wo', 'wo.id = t.work_order_id', 'left')
            ->join('kendaraan k', 'k.id = wo.kendaraan_id', 'left')
            ->join('invoice inv', 'inv.transaksi_id = t.id', 'left')
            ->where('t.id', $transaksiId)
            ->get()
            ->getRowArray();

        if (! $row) {
            return null;
        }

        $row['items'] = $this->db->table('detail_transaksi')->where('transaksi_id', $transaksiId)->get()->getResultArray();
        $row['pembayaran'] = $this->db->table('pembayaran pb')
            ->select('pb.*, kw.id AS kuitansi_id, kw.nomor_kuitansi')
            ->join('kuitansi_pembayaran kw', 'kw.pembayaran_id = pb.id', 'left')
            ->where('pb.transaksi_id', $transaksiId)
            ->orderBy('pb.id', 'DESC')
            ->get()
            ->getResultArray();

        return $row;
    }

    public function getRiwayatByPelanggan(int $pelangganId, ?int $kendaraanId = null): array
    {
        $builder = $this->db->table('transaksi t')
            ->select('t.*, wo.kode_work_order, wo.keluhan, k.nomor_polisi, k.merek, k.model, inv.id AS invoice_id, inv.nomor_invoice')
            ->join('work_order wo', 'wo.id = t.work_order_id', 'left')
            ->join('kendaraan k', 'k.id = wo.kendaraan_id', 'left')
            ->join('invoice inv', 'inv.transaksi_id = t.id', 'left')
            ->where('t.pelanggan_id', $pelangganId);

        if ($kendaraanId) {
            $builder->where('wo.kendaraan_id', $kendaraanId);
        }

        return $builder->orderBy('t.id', 'DESC')->get()->getResultArray();
    }
}

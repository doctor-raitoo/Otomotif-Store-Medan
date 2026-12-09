<?php

namespace App\Repositories;

class LaporanRepository
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getPendapatanVerified(string $startDate, string $endDate, ?string $metode = null): array
    {
        $builder = $this->db->table('pembayaran pb')
            ->select('pb.*, t.kode_transaksi, t.jenis_transaksi, inv.nomor_invoice, p.nama AS nama_pelanggan')
            ->join('transaksi t', 't.id = pb.transaksi_id')
            ->join('invoice inv', 'inv.transaksi_id = t.id', 'left')
            ->join('pelanggan pl', 'pl.id = t.pelanggan_id', 'left')
            ->join('pengguna p', 'p.id = pl.pengguna_id', 'left')
            ->where('pb.status_pembayaran', 'TERVERIFIKASI')
            ->where('DATE(pb.diverifikasi_pada) >=', $startDate)
            ->where('DATE(pb.diverifikasi_pada) <=', $endDate);

        if ($metode && $metode !== 'SEMUA') {
            $builder->where('pb.metode_pembayaran', $metode);
        }

        return $builder->orderBy('pb.diverifikasi_pada', 'DESC')->get()->getResultArray();
    }

    public function getPendapatanBulanan(int $tahun): array
    {
        $rows = $this->db->query(
            "SELECT MONTH(diverifikasi_pada) AS bulan, COALESCE(SUM(jumlah_bayar), 0) AS total
             FROM pembayaran
             WHERE status_pembayaran = 'TERVERIFIKASI' AND YEAR(diverifikasi_pada) = ?
             GROUP BY MONTH(diverifikasi_pada)
             ORDER BY bulan ASC",
            [$tahun]
        )->getResultArray();

        $map = array_fill(1, 12, 0.0);
        foreach ($rows as $r) {
            $map[(int) $r['bulan']] = (float) $r['total'];
        }
        return $map;
    }

    public function getLayananTerlaris(int $limit = 5): array
    {
        return $this->db->table('detail_transaksi dt')
            ->select('dt.deskripsi_item, COUNT(*) AS jumlah_kali, SUM(dt.subtotal) AS total_nilai')
            ->join('transaksi t', 't.id = dt.transaksi_id')
            ->where('dt.jenis_item', 'JASA')
            ->where('t.status_pembayaran !=', 'BELUM_DIBAYAR')
            ->groupBy('dt.deskripsi_item')
            ->orderBy('jumlah_kali', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function getKinerjaMekanik(): array
    {
        return $this->db->query(
            "SELECT p.nama AS nama_mekanik, kr.kode_karyawan,
                    COUNT(DISTINCT CASE WHEN wo.status = 'SELESAI' THEN wo.id END) AS total_selesai,
                    ROUND(AVG(CASE WHEN wo.dimulai_pada IS NOT NULL AND wo.selesai_pada IS NOT NULL
                                   THEN TIMESTAMPDIFF(MINUTE, wo.dimulai_pada, wo.selesai_pada) / 60.0 END), 1) AS rata_jam
             FROM karyawan kr
             JOIN pengguna p ON p.id = kr.pengguna_id
             LEFT JOIN penugasan_mekanik pm ON pm.karyawan_id = kr.id
             LEFT JOIN work_order wo ON wo.id = pm.work_order_id
             WHERE p.peran_id = 3
             GROUP BY kr.id, p.nama, kr.kode_karyawan
             ORDER BY total_selesai DESC"
        )->getResultArray();
    }

    public function getLaporanServis(string $startDate, string $endDate): array
    {
        return $this->db->table('work_order wo')
            ->select('wo.*, p.nama AS nama_pelanggan, k.nomor_polisi, k.merek, k.model')
            ->join('pelanggan pl', 'pl.id = wo.pelanggan_id')
            ->join('pengguna p', 'p.id = pl.pengguna_id')
            ->join('kendaraan k', 'k.id = wo.kendaraan_id')
            ->where('DATE(wo.dibuka_pada) >=', $startDate)
            ->where('DATE(wo.dibuka_pada) <=', $endDate)
            ->orderBy('wo.id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getLaporanPersediaan(): array
    {
        return $this->db->table('barang b')
            ->select('b.*, kb.nama_kategori')
            ->join('kategori_barang kb', 'kb.id = b.kategori_barang_id')
            ->where('b.status_aktif', 1)
            ->orderBy('b.stok_saat_ini', 'ASC')
            ->get()
            ->getResultArray();
    }
}

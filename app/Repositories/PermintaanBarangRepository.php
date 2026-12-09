<?php

namespace App\Repositories;

class PermintaanBarangRepository
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getMenungguVerifikasiPengembalian(): array
    {
        $list = $this->db->table('permintaan_barang pb')
            ->select('pb.*, wo.kode_work_order, p.nama AS nama_mekanik')
            ->join('work_order wo', 'wo.id = pb.work_order_id')
            ->join('karyawan kr', 'kr.id = pb.mekanik_id')
            ->join('pengguna p', 'p.id = kr.pengguna_id')
            ->where('pb.status', 'MENUNGGU_PENGEMBALIAN')
            ->orderBy('pb.id', 'DESC')
            ->get()
            ->getResultArray();

        foreach ($list as &$pb) {
            $pb['items'] = $this->db->table('detail_permintaan_barang dpb')
                ->select('dpb.*, b.kode_barang, b.nama_barang')
                ->join('barang b', 'b.id = dpb.barang_id')
                ->where('dpb.permintaan_barang_id', (int) $pb['id'])
                ->where('dpb.jumlah_dikembalikan >', 0)
                ->get()
                ->getResultArray();
        }
        return $list;
    }
}

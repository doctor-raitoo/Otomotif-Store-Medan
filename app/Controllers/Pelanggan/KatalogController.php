<?php

namespace App\Controllers\Pelanggan;

use App\Controllers\BaseController;
use App\Models\KategoriBarangModel;

class KatalogController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $kategoriId = $this->request->getGet('kategori');

        $builder = $db->table('barang b')
            ->select('b.*, kb.nama_kategori, gb.berkas_id AS gambar_berkas_id, bk.lokasi_berkas AS gambar_path')
            ->join('kategori_barang kb', 'kb.id = b.kategori_barang_id')
            ->join('gambar_barang gb', 'gb.barang_id = b.id AND gb.gambar_utama = 1', 'left')
            ->join('berkas bk', 'bk.id = gb.berkas_id', 'left')
            ->where('b.status_aktif', 1)
            ->where('b.tampil_di_katalog', 1);

        if ($kategoriId) {
            $builder->where('b.kategori_barang_id', (int) $kategoriId);
        }

        return view('pelanggan/katalog', [
            'title'       => 'Katalog Aksesoris',
            'pageTitle'   => 'Katalog Aksesoris & Produk',
            'pageSubtitle'=> 'Cek ketersediaan dan harga aksesoris serta pelumas resmi di Otomotif Store Medan.',
            'activeMenu'  => 'katalog',
            'kategori'    => (new KategoriBarangModel())->findAll(),
            'kategoriId'  => $kategoriId,
            'produk'      => $builder->orderBy('b.nama_barang', 'ASC')->get()->getResultArray(),
        ]);
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table         = 'barang';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'kategori_barang_id', 'kode_barang', 'nama_barang', 'jenis_barang', 'merek', 'deskripsi',
        'harga_beli', 'harga_jual', 'stok_saat_ini', 'stok_dialokasikan', 'stok_minimum',
        'status_aktif', 'tampil_di_katalog',
    ];
}

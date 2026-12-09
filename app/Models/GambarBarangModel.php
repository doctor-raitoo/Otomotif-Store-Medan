<?php

namespace App\Models;

use CodeIgniter\Model;

class GambarBarangModel extends Model
{
    protected $table         = 'gambar_barang';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    // barang_utama_id adalah GENERATED ALWAYS column sehingga tidak dimasukkan ke allowedFields
    protected $allowedFields = ['barang_id', 'berkas_id', 'keterangan', 'gambar_utama', 'urutan_tampilan', 'diunggah_pada'];
}

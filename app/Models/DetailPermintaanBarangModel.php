<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailPermintaanBarangModel extends Model
{
    protected $table         = 'detail_permintaan_barang';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['permintaan_barang_id', 'barang_id', 'jumlah_diminta', 'jumlah_diambil', 'jumlah_digunakan', 'jumlah_dikembalikan', 'catatan'];
}

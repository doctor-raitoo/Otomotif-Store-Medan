<?php

namespace App\Models;

use CodeIgniter\Model;

class KendaraanModel extends Model
{
    protected $table         = 'kendaraan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['pelanggan_id', 'nomor_polisi', 'merek', 'model', 'tahun_produksi', 'warna', 'jenis_transmisi'];
}

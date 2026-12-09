<?php

namespace App\Models;

use CodeIgniter\Model;

class AntreanModel extends Model
{
    protected $table         = 'antrean';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['reservasi_id', 'pelanggan_id', 'kendaraan_id', 'tanggal_antrean', 'nomor_antrean', 'jenis_antrean', 'waktu_kedatangan', 'status_antrean', 'urutan_prioritas'];
}

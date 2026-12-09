<?php

namespace App\Models;

use CodeIgniter\Model;

class PemeriksaanModel extends Model
{
    protected $table         = 'pemeriksaan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['work_order_id', 'mekanik_id', 'tanggal_pemeriksaan', 'hasil_pemeriksaan', 'rekomendasi', 'catatan'];
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class LayananServisModel extends Model
{
    protected $table         = 'layanan_servis';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['kode_layanan', 'nama_layanan', 'deskripsi', 'harga_standar', 'status_aktif'];
}

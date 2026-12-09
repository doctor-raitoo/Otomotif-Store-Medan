<?php

namespace App\Models;

use CodeIgniter\Model;

class PenggunaModel extends Model
{
    protected $table         = 'pengguna';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['peran_id', 'nama', 'email', 'nomor_telepon', 'kata_sandi', 'status_aktif'];
}

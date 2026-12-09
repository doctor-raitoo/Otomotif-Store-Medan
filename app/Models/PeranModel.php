<?php

namespace App\Models;

use CodeIgniter\Model;

class PeranModel extends Model
{
    protected $table         = 'peran';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama_peran', 'keterangan', 'dibuat_pada'];
}

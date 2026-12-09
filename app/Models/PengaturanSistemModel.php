<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaturanSistemModel extends Model
{
    protected $table         = 'pengaturan_sistem';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama_pengaturan', 'nilai_pengaturan', 'deskripsi', 'diperbarui_oleh'];
}

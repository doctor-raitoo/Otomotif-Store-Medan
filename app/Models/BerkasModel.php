<?php

namespace App\Models;

use CodeIgniter\Model;

class BerkasModel extends Model
{
    protected $table         = 'berkas';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama_berkas', 'lokasi_berkas', 'jenis_berkas', 'ukuran_berkas', 'ekstensi', 'diunggah_oleh', 'diunggah_pada'];
}

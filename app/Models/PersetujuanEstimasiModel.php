<?php

namespace App\Models;

use CodeIgniter\Model;

class PersetujuanEstimasiModel extends Model
{
    protected $table         = 'persetujuan_estimasi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['estimasi_id', 'pelanggan_id', 'keputusan', 'tanggal_keputusan', 'catatan'];
}

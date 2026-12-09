<?php

namespace App\Models;

use CodeIgniter\Model;

class KerusakanTambahanModel extends Model
{
    protected $table         = 'kerusakan_tambahan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['work_order_id', 'mekanik_id', 'deskripsi_kerusakan', 'rekomendasi_perbaikan', 'status_persetujuan', 'dicatat_pada'];
}

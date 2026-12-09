<?php

namespace App\Models;

use CodeIgniter\Model;

class TindakanServisModel extends Model
{
    protected $table         = 'tindakan_servis';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['work_order_id', 'mekanik_id', 'deskripsi_tindakan', 'hasil_tindakan', 'tanggal_tindakan'];
}

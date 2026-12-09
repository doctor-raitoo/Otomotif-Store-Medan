<?php

namespace App\Models;

use CodeIgniter\Model;

class PenugasanMekanikModel extends Model
{
    protected $table         = 'penugasan_mekanik';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['work_order_id', 'karyawan_id', 'status_penugasan', 'ditugaskan_pada', 'selesai_pada'];
}

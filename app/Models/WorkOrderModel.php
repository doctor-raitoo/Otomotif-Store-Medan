<?php

namespace App\Models;

use CodeIgniter\Model;

class WorkOrderModel extends Model
{
    protected $table         = 'work_order';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'kode_work_order', 'pelanggan_id', 'kendaraan_id', 'reservasi_id', 'antrean_id',
        'jenis_pekerjaan', 'keluhan', 'status', 'dibuka_pada', 'dimulai_pada', 'selesai_pada', 'catatan',
    ];
}

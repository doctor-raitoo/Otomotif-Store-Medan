<?php

namespace App\Models;

use CodeIgniter\Model;

class ReservasiModel extends Model
{
    protected $table         = 'reservasi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['kode_reservasi', 'pelanggan_id', 'kendaraan_id', 'slot_reservasi_id', 'keluhan', 'status', 'dikonfirmasi_pada', 'dibatalkan_pada'];
}

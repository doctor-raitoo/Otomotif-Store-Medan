<?php

namespace App\Models;

use CodeIgniter\Model;

class SlotReservasiModel extends Model
{
    protected $table         = 'slot_reservasi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['tanggal', 'waktu_mulai', 'waktu_selesai', 'kapasitas', 'status_aktif'];
}

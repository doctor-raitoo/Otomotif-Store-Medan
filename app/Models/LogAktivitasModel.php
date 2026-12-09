<?php

namespace App\Models;

use CodeIgniter\Model;

class LogAktivitasModel extends Model
{
    protected $table         = 'log_aktivitas';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'pengguna_id', 'jenis_aktivitas', 'nama_entitas', 'id_entitas',
        'data_sebelum', 'data_sesudah', 'alamat_ip', 'informasi_perangkat', 'waktu_aktivitas',
    ];
}

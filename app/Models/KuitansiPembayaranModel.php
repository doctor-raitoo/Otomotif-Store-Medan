<?php

namespace App\Models;

use CodeIgniter\Model;

class KuitansiPembayaranModel extends Model
{
    protected $table         = 'kuitansi_pembayaran';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['pembayaran_id', 'nomor_kuitansi', 'tanggal_terbit', 'berkas_id', 'dibuat_pada'];
}

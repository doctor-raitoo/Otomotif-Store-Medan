<?php

namespace App\Models;

use CodeIgniter\Model;

class PergerakanStokModel extends Model
{
    protected $table         = 'pergerakan_stok';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'barang_id', 'jenis_pergerakan', 'jumlah', 'stok_sebelum', 'stok_sesudah',
        'referensi_tipe', 'referensi_id', 'pengguna_id', 'pengguna_verifikasi_id',
        'diverifikasi_pada', 'alasan', 'tanggal_pergerakan',
    ];
}

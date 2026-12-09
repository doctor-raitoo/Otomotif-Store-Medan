<?php

namespace App\Models;

use CodeIgniter\Model;

class EstimasiBiayaModel extends Model
{
    protected $table         = 'estimasi_biaya';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'work_order_id', 'dibuat_oleh', 'kode_estimasi', 'jenis_estimasi', 'nomor_revisi',
        'tanggal_estimasi', 'subtotal_jasa', 'subtotal_barang', 'total_estimasi',
        'status', 'disetujui_pada', 'ditolak_pada',
    ];
}

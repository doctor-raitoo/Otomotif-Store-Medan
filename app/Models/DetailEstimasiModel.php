<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailEstimasiModel extends Model
{
    protected $table         = 'detail_estimasi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'estimasi_id', 'layanan_servis_id', 'barang_id', 'jenis_item',
        'deskripsi_item', 'jumlah', 'harga_satuan', 'subtotal',
    ];
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailTransaksiModel extends Model
{
    protected $table         = 'detail_transaksi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'transaksi_id', 'barang_id', 'layanan_servis_id', 'jenis_item',
        'deskripsi_item', 'jumlah', 'harga_satuan', 'subtotal',
    ];
}

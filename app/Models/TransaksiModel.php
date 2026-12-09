<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table         = 'transaksi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'work_order_id', 'pelanggan_id', 'dibuat_oleh', 'kode_transaksi', 'jenis_transaksi',
        'tanggal_transaksi', 'subtotal_jasa', 'subtotal_barang', 'biaya_tambahan',
        'total_tagihan', 'total_dibayar', 'sisa_tagihan', 'status_pembayaran',
    ];
}

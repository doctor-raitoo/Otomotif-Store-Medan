<?php

namespace App\Models;

use CodeIgniter\Model;

class InvoiceModel extends Model
{
    protected $table         = 'invoice';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['transaksi_id', 'nomor_invoice', 'tanggal_terbit', 'total_tagihan', 'berkas_id', 'dibuat_pada'];
}

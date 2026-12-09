<?php

namespace App\Models;

use CodeIgniter\Model;

class PermintaanBarangModel extends Model
{
    protected $table         = 'permintaan_barang';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['work_order_id', 'mekanik_id', 'kode_permintaan', 'status', 'tanggal_permintaan', 'catatan'];
}

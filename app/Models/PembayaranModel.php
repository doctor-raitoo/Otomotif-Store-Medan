<?php

namespace App\Models;

use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table         = 'pembayaran';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'transaksi_id', 'dicatat_oleh', 'diverifikasi_oleh', 'kode_pembayaran', 'jumlah_bayar',
        'metode_pembayaran', 'status_pembayaran', 'nomor_referensi', 'bukti_pembayaran_berkas_id',
        'tanggal_pembayaran', 'diverifikasi_pada', 'catatan_verifikasi',
    ];
}

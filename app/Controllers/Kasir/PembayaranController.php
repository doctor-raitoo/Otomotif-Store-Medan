<?php

namespace App\Controllers\Kasir;

use App\Controllers\BaseController;
use App\Services\PembayaranService;

class PembayaranController extends BaseController
{
    public function __construct(protected PembayaranService $service = new PembayaranService())
    {
    }

    public function catat(int $transaksiId)
    {
        $rules = [
            'metode_pembayaran' => 'required|in_list[CASH,BANK_TRANSFER,QRIS]',
            'jumlah_bayar'      => 'required|decimal|greater_than[0]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        try {
            $file = $this->request->getFile('bukti_pembayaran');
            $this->service->catatPembayaran($transaksiId, $this->request->getPost(), $file, current_user_id());
            return redirect()->to('/kasir/transaksi?selected=' . $transaksiId)->with('success', 'Pembayaran berhasil dicatat.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function verifikasi(int $pembayaranId)
    {
        $keputusan = (string) $this->request->getPost('keputusan');
        $catatan = (string) $this->request->getPost('catatan_verifikasi');
        $transaksiId = (int) $this->request->getPost('transaksi_id');

        try {
            $this->service->verifikasiPembayaran($pembayaranId, $keputusan, $catatan, current_user_id());
            return redirect()->to('/kasir/transaksi?selected=' . $transaksiId)->with('success', 'Status pembayaran diperbarui: ' . $keputusan);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

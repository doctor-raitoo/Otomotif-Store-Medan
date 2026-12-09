<?php

namespace App\Controllers\Mekanik;

use App\Controllers\BaseController;
use App\Services\StokService;

class PermintaanBarangController extends BaseController
{
    public function __construct(protected StokService $stokService = new StokService())
    {
    }

    public function store()
    {
        $woId = (int) $this->request->getPost('work_order_id');
        $barangIds = (array) $this->request->getPost('barang_id');
        $jumlahs = (array) $this->request->getPost('jumlah');

        $items = [];
        foreach ($barangIds as $idx => $bid) {
            if ((int) $bid > 0 && (int) ($jumlahs[$idx] ?? 0) > 0) {
                $items[] = ['barang_id' => (int) $bid, 'jumlah' => (int) $jumlahs[$idx]];
            }
        }

        if (empty($items)) {
            return redirect()->back()->with('error', 'Pilih minimal satu suku cadang.');
        }

        try {
            $this->stokService->ajukanPermintaan($woId, current_karyawan_id(), $items, current_user_id());
            return redirect()->to('/mekanik/work-order/' . $woId)->with('success', 'Permintaan suku cadang berhasil diajukan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function ambil(int $permintaanId)
    {
        try {
            $this->stokService->catatPengambilan(
                $permintaanId,
                (int) $this->request->getPost('detail_id'),
                (int) $this->request->getPost('jumlah'),
                current_user_id()
            );
            return redirect()->back()->with('success', 'Pengambilan sementara dicatat (stok dialokasikan).');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function pakai(int $permintaanId)
    {
        try {
            $this->stokService->konfirmasiPemakaian(
                $permintaanId,
                (int) $this->request->getPost('detail_id'),
                (int) $this->request->getPost('jumlah'),
                current_user_id()
            );
            return redirect()->back()->with('success', 'Pemakaian aktual dikonfirmasi dan stok fisik dikurangi.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function kembali(int $permintaanId)
    {
        try {
            $this->stokService->catatPengembalianMekanik(
                $permintaanId,
                (int) $this->request->getPost('detail_id'),
                (int) $this->request->getPost('jumlah')
            );
            return redirect()->back()->with('success', 'Pengembalian dicatat dan menunggu verifikasi Kasir/Admin.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

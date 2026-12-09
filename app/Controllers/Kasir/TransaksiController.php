<?php

namespace App\Controllers\Kasir;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Repositories\PelangganRepository;
use App\Repositories\PembayaranRepository;
use App\Repositories\TransaksiRepository;
use App\Services\TransaksiService;

class TransaksiController extends BaseController
{
    public function __construct(
        protected TransaksiRepository $trxRepo = new TransaksiRepository(),
        protected PembayaranRepository $pembayaranRepo = new PembayaranRepository(),
        protected PelangganRepository $pelangganRepo = new PelangganRepository(),
        protected TransaksiService $trxService = new TransaksiService(),
    ) {
    }

    public function index()
    {
        $filter = (string) ($this->request->getGet('filter') ?: 'SEMUA');
        $transaksiList = $this->trxRepo->getAllWithSummary($filter);

        $selectedId = (int) ($this->request->getGet('selected') ?: ($transaksiList[0]['id'] ?? 0));
        $selectedDetail = $selectedId > 0 ? $this->trxRepo->findDetail($selectedId) : null;

        return view('kasir/transaksi', [
            'title'           => 'Transaksi & Pembayaran',
            'pageTitle'       => 'Transaksi & Pembayaran',
            'pageSubtitle'    => 'Tunai, transfer bank, dan QRIS · transfer diverifikasi manual.',
            'activeMenu'      => 'transaksi',
            'filter'          => $filter,
            'pendingCount'    => $this->pembayaranRepo->countPendingVerification(),
            'transaksiList'   => $transaksiList,
            'selectedDetail'  => $selectedDetail,
            'barangList'      => (new BarangModel())->where('status_aktif', 1)->where('stok_saat_ini >', 0)->findAll(),
            'pelangganList'   => $this->pelangganRepo->getAllWithUser(),
        ]);
    }

    public function buatDariWo(int $workOrderId)
    {
        $biayaTambahan = (float) ($this->request->getPost('biaya_tambahan') ?? 0);
        try {
            $trxId = $this->trxService->buatTransaksiDariWorkOrder($workOrderId, $biayaTambahan, current_user_id());
            return redirect()->to('/kasir/transaksi?selected=' . $trxId)->with('success', 'Transaksi & Invoice berhasil diterbitkan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function penjualanLangsung()
    {
        $barangIds = (array) $this->request->getPost('barang_id');
        $jumlahs = (array) $this->request->getPost('jumlah');
        $pelangganId = $this->request->getPost('pelanggan_id') ? (int) $this->request->getPost('pelanggan_id') : null;

        $items = [];
        foreach ($barangIds as $idx => $bid) {
            if ((int) $bid > 0 && (int) ($jumlahs[$idx] ?? 0) > 0) {
                $items[] = ['barang_id' => (int) $bid, 'jumlah' => (int) $jumlahs[$idx]];
            }
        }

        try {
            $trxId = $this->trxService->buatTransaksiPenjualanLangsung($items, $pelangganId, current_user_id());
            return redirect()->to('/kasir/transaksi?selected=' . $trxId)->with('success', 'Transaksi penjualan langsung berhasil dibuat.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

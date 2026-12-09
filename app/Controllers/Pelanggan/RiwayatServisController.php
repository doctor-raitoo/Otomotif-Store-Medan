<?php

namespace App\Controllers\Pelanggan;

use App\Controllers\BaseController;
use App\Repositories\KendaraanRepository;
use App\Repositories\TransaksiRepository;

class RiwayatServisController extends BaseController
{
    public function __construct(
        protected TransaksiRepository $trxRepo = new TransaksiRepository(),
        protected KendaraanRepository $kendaraanRepo = new KendaraanRepository(),
    ) {
    }

    public function index()
    {
        $pelangganId = current_pelanggan_id();
        $kendaraanId = $this->request->getGet('kendaraan_id') ? (int) $this->request->getGet('kendaraan_id') : null;
        $riwayat = $this->trxRepo->getRiwayatByPelanggan($pelangganId, $kendaraanId);

        $totalPengeluaran = 0.0;
        foreach ($riwayat as $r) {
            $totalPengeluaran += (float) $r['total_dibayar'];
        }

        return view('pelanggan/riwayat_servis', [
            'title'            => 'Riwayat Servis & Invoice',
            'pageTitle'        => 'Riwayat Servis & Pengeluaran',
            'pageSubtitle'     => 'Daftar servis selesai, rincian biaya, dan unduh invoice PDF.',
            'activeMenu'       => 'riwayat',
            'kendaraan'        => $this->kendaraanRepo->getByPelanggan($pelangganId),
            'kendaraanId'      => $kendaraanId,
            'riwayat'          => $riwayat,
            'totalPengeluaran' => $totalPengeluaran,
        ]);
    }
}

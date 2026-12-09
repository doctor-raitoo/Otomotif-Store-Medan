<?php

namespace App\Controllers;

use App\Repositories\AntreanRepository;
use App\Repositories\KendaraanRepository;
use App\Repositories\PembayaranRepository;
use App\Repositories\ReservasiRepository;
use App\Repositories\TransaksiRepository;
use App\Repositories\WorkOrderRepository;
use App\Services\LaporanService;

class DashboardController extends BaseController
{
    public function pelanggan()
    {
        $pelangganId = current_pelanggan_id();
        $woRepo = new WorkOrderRepository();
        $trxRepo = new TransaksiRepository();
        $rsvRepo = new ReservasiRepository();
        $kndRepo = new KendaraanRepository();

        $workOrders = $woRepo->getByPelanggan($pelangganId);
        $activeWo = null;
        foreach ($workOrders as $w) {
            if (! in_array($w['status'], ['SELESAI', 'DIBATALKAN'], true)) {
                $activeWo = $w;
                break;
            }
        }

        $riwayat = $trxRepo->getRiwayatByPelanggan($pelangganId);
        $totalPengeluaran = array_sum(array_column($riwayat, 'total_dibayar'));

        return view('pelanggan/dashboard', [
            'title'            => 'Dasbor Pelanggan',
            'pageTitle'        => 'Halo, ' . (current_user()['nama'] ?? 'Pelanggan'),
            'pageSubtitle'     => 'Ringkasan kendaraan, jadwal reservasi, dan status servis Anda.',
            'activeMenu'       => 'dashboard',
            'activeWo'         => $activeWo,
            'kendaraan'        => $kndRepo->getByPelanggan($pelangganId),
            'reservasi'        => $rsvRepo->getByPelanggan($pelangganId),
            'riwayat'          => array_slice($riwayat, 0, 5),
            'totalPengeluaran' => $totalPengeluaran,
            'totalSelesai'     => count(array_filter($workOrders, fn($w) => $w['status'] === 'SELESAI')),
        ]);
    }

    public function kasir()
    {
        $db = \Config\Database::connect();
        $rsvPending = $db->table('reservasi')->where('status', 'MENUNGGU_KONFIRMASI')->countAllResults();
        $antreanHariIni = count((new AntreanRepository())->getByTanggal(date('Y-m-d')));
        $woAktif = $db->table('work_order')->whereNotIn('status', ['SELESAI', 'DIBATALKAN'])->countAllResults();
        $pendingPay = (new PembayaranRepository())->countPendingVerification();
        $stokMenipis = $db->table('barang')->where('status_aktif', 1)->where('stok_saat_ini <= stok_minimum', null, false)->countAllResults();

        return view('kasir/dashboard', [
            'title'          => 'Dasbor Kasir/Admin',
            'pageTitle'      => 'Dasbor Operasional Bengkel',
            'pageSubtitle'   => 'Ringkasan aktivitas harian Otomotif Store Medan.',
            'activeMenu'     => 'dashboard',
            'rsvPending'     => $rsvPending,
            'antreanHariIni' => $antreanHariIni,
            'woAktif'        => $woAktif,
            'pendingPay'     => $pendingPay,
            'stokMenipis'    => $stokMenipis,
            'antreanList'    => (new AntreanRepository())->getByTanggal(date('Y-m-d')),
        ]);
    }

    public function pemilik()
    {
        $data = (new LaporanService())->getOwnerDashboardData();
        return view('pemilik/dashboard', array_merge($data, [
            'title'        => 'Dasbor Pemilik',
            'pageTitle'    => 'Dasbor Pemilik',
            'pageSubtitle' => 'Ringkasan operasional Otomotif Store Medan (Akses Hanya Baca)',
            'activeMenu'   => 'dashboard',
        ]));
    }
}

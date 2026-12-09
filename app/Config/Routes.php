<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'AuthController::redirectHome');

// Auth & Public
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->get('lupa-kata-sandi', 'AuthController::forgotPassword');
$routes->post('lupa-kata-sandi', 'AuthController::sendReset');
$routes->get('reset-kata-sandi/(:segment)', 'AuthController::resetPassword/$1');
$routes->post('reset-kata-sandi', 'AuthController::processReset');

// Authenticated (All Roles: 1,2,3,4)
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->post('logout', 'AuthController::logout');
    $routes->get('profil', 'AuthController::profil');
    $routes->post('profil', 'AuthController::updateProfil');

    // Dokumen Bersama
    $routes->get('dokumen/invoice/(:num)/pdf', 'DokumenController::invoicePdf/$1', ['filter' => 'role:1,2,4']);
    $routes->get('dokumen/kuitansi/(:num)/pdf', 'DokumenController::kuitansiPdf/$1', ['filter' => 'role:1,2,4']);
    $routes->get('dokumen/berkas/(:num)', 'DokumenController::viewBerkas/$1', ['filter' => 'role:1,2,3,4']);
});

// Pelanggan (role:1)
$routes->group('pelanggan', ['filter' => ['auth', 'role:1']], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'DashboardController::pelanggan');
    $routes->get('kendaraan', 'Pelanggan\KendaraanController::index');
    $routes->post('kendaraan', 'Pelanggan\KendaraanController::store');
    $routes->post('kendaraan/(:num)/update', 'Pelanggan\KendaraanController::update/$1');

    $routes->get('reservasi', 'Pelanggan\ReservasiController::index');
    $routes->get('reservasi/slots', 'Pelanggan\ReservasiController::availableSlots');
    $routes->post('reservasi', 'Pelanggan\ReservasiController::store');
    $routes->post('reservasi/(:num)/reschedule', 'Pelanggan\ReservasiController::reschedule/$1');
    $routes->post('reservasi/(:num)/batal', 'Pelanggan\ReservasiController::cancel/$1');

    $routes->get('status-servis', 'Pelanggan\StatusServisController::index');
    $routes->post('estimasi/(:num)/keputusan', 'Pelanggan\StatusServisController::keputusanEstimasi/$1');

    $routes->get('riwayat-servis', 'Pelanggan\RiwayatServisController::index');
    $routes->get('katalog', 'Pelanggan\KatalogController::index');
});

// Pemilik (role:2 - STRICT READ-ONLY GET)
$routes->group('pemilik', ['filter' => ['auth', 'role:2']], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'DashboardController::pemilik');
    $routes->get('laporan-pendapatan', 'Pemilik\LaporanController::pendapatan');
    $routes->get('laporan-servis', 'Pemilik\LaporanController::servis');
    $routes->get('laporan-persediaan', 'Pemilik\LaporanController::persediaan');
    $routes->get('ekspor-pdf/(pendapatan|servis|persediaan)', 'Pemilik\LaporanController::eksporPdf/$1');
});

// Mekanik (role:3)
$routes->group('mekanik', ['filter' => ['auth', 'role:3']], static function (RouteCollection $routes) {
    $routes->get('work-order', 'Mekanik\TugasController::index');
    $routes->get('work-order/(:num)', 'Mekanik\TugasController::detail/$1');
    $routes->post('work-order/(:num)/pemeriksaan', 'Mekanik\PemeriksaanController::store/$1');
    $routes->post('work-order/(:num)/tindakan', 'Mekanik\TindakanController::store/$1');
    $routes->post('work-order/(:num)/kerusakan-tambahan', 'Mekanik\KerusakanTambahanController::store/$1');
    $routes->post('work-order/(:num)/selesai-pengerjaan', 'Mekanik\TugasController::tandaiSiapPeriksaAkhir/$1');

    $routes->post('permintaan-barang', 'Mekanik\PermintaanBarangController::store');
    $routes->post('permintaan-barang/(:num)/ambil', 'Mekanik\PermintaanBarangController::ambil/$1');
    $routes->post('permintaan-barang/(:num)/pakai', 'Mekanik\PermintaanBarangController::pakai/$1');
    $routes->post('permintaan-barang/(:num)/kembali', 'Mekanik\PermintaanBarangController::kembali/$1');
});

// Kasir / Admin (role:4)
$routes->group('kasir', ['filter' => ['auth', 'role:4']], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'DashboardController::kasir');

    $routes->get('pelanggan', 'Kasir\PelangganAdminController::index');
    $routes->post('pelanggan', 'Kasir\PelangganAdminController::store');
    $routes->post('pelanggan/(:num)/kendaraan', 'Kasir\PelangganAdminController::storeKendaraan/$1');

    $routes->get('akun-internal', 'Kasir\AkunInternalController::index');
    $routes->post('akun-internal', 'Kasir\AkunInternalController::store');
    $routes->post('akun-internal/(:num)/toggle', 'Kasir\AkunInternalController::toggleStatus/$1');

    $routes->get('slot-reservasi', 'Kasir\SlotReservasiController::index');
    $routes->post('slot-reservasi', 'Kasir\SlotReservasiController::store');
    $routes->post('slot-reservasi/(:num)/kapasitas', 'Kasir\SlotReservasiController::updateKapasitas/$1');

    $routes->get('reservasi', 'Kasir\ReservasiAdminController::index');
    $routes->post('reservasi/(:num)/konfirmasi', 'Kasir\ReservasiAdminController::konfirmasi/$1');
    $routes->post('reservasi/(:num)/tolak', 'Kasir\ReservasiAdminController::tolak/$1');
    $routes->post('reservasi/(:num)/antrean', 'Kasir\ReservasiAdminController::masukAntrean/$1');

    $routes->get('antrean', 'Kasir\AntreanController::index');
    $routes->post('antrean', 'Kasir\AntreanController::storeWalkIn');
    $routes->post('antrean/(:num)/panggil', 'Kasir\AntreanController::panggil/$1');

    $routes->get('work-order', 'Kasir\WorkOrderController::index');
    $routes->post('work-order', 'Kasir\WorkOrderController::store');
    $routes->get('work-order/(:num)', 'Kasir\WorkOrderController::detail/$1');
    $routes->post('work-order/(:num)/tugaskan', 'Kasir\WorkOrderController::tugaskanMekanik/$1');
    $routes->post('work-order/(:num)/selesai', 'Kasir\WorkOrderController::selesai/$1');

    $routes->get('estimasi/(:num)', 'Kasir\EstimasiController::form/$1');
    $routes->post('estimasi/(:num)', 'Kasir\EstimasiController::store/$1');

    $routes->get('inventaris', 'Kasir\InventarisController::index');
    $routes->post('inventaris', 'Kasir\InventarisController::store');
    $routes->post('inventaris/(:num)/update', 'Kasir\InventarisController::update/$1');

    $routes->get('stok/riwayat', 'Kasir\StokController::riwayat');
    $routes->post('stok/penyesuaian', 'Kasir\StokController::penyesuaian');
    $routes->post('stok/verifikasi-kembali/(:num)', 'Kasir\StokController::verifikasiPengembalian/$1');

    $routes->get('transaksi', 'Kasir\TransaksiController::index');
    $routes->post('transaksi/wo/(:num)', 'Kasir\TransaksiController::buatDariWo/$1');
    $routes->post('transaksi/penjualan-langsung', 'Kasir\TransaksiController::penjualanLangsung');

    $routes->post('pembayaran/(:num)', 'Kasir\PembayaranController::catat/$1');
    $routes->post('pembayaran/(:num)/verifikasi', 'Kasir\PembayaranController::verifikasi/$1');
});

<?php

namespace App\Controllers\Kasir;

use App\Controllers\BaseController;
use App\Repositories\AntreanRepository;
use App\Repositories\PelangganRepository;
use App\Services\AntreanService;

class AntreanController extends BaseController
{
    public function __construct(
        protected AntreanRepository $repo = new AntreanRepository(),
        protected PelangganRepository $pelangganRepo = new PelangganRepository(),
        protected AntreanService $service = new AntreanService(),
    ) {
    }

    public function index()
    {
        $tanggal = (string) ($this->request->getGet('tanggal') ?: date('Y-m-d'));
        $db = \Config\Database::connect();
        $kendaraan = $db->table('kendaraan k')
            ->select('k.*, p.nama AS nama_pelanggan')
            ->join('pelanggan pl', 'pl.id = k.pelanggan_id')
            ->join('pengguna p', 'p.id = pl.pengguna_id')
            ->orderBy('p.nama', 'ASC')
            ->get()
            ->getResultArray();

        return view('kasir/antrean', [
            'title'       => 'Antrean Bengkel',
            'pageTitle'   => 'Antrean Layanan (Prioritas Reservasi)',
            'pageSubtitle'=> 'Pelanggan dengan reservasi terkonfirmasi diprioritaskan di atas pelanggan walk-in (BR-02).',
            'activeMenu'  => 'antrean',
            'tanggal'     => $tanggal,
            'antrean'     => $this->repo->getByTanggal($tanggal),
            'kendaraan'   => $kendaraan,
        ]);
    }

    public function storeWalkIn()
    {
        $kendaraanId = (int) $this->request->getPost('kendaraan_id');
        $db = \Config\Database::connect();
        $k = $db->table('kendaraan')->where('id', $kendaraanId)->get()->getRowArray();
        if (! $k) {
            return redirect()->back()->with('error', 'Kendaraan tidak ditemukan.');
        }

        try {
            $this->service->daftarkanAntrean('WALK_IN', (int) $k['pelanggan_id'], $kendaraanId, null, current_user_id());
            return redirect()->to('/kasir/antrean')->with('success', 'Antrean walk-in berhasil didaftarkan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function panggil(int $id)
    {
        try {
            $this->service->panggilAntrean($id, current_user_id());
            return redirect()->back()->with('success', 'Pelanggan dipanggil.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

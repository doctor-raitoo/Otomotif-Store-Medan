<?php

namespace App\Controllers\Kasir;

use App\Controllers\BaseController;
use App\Repositories\ReservasiRepository;
use App\Services\AntreanService;
use App\Services\ReservasiService;

class ReservasiAdminController extends BaseController
{
    public function __construct(
        protected ReservasiRepository $repo = new ReservasiRepository(),
        protected ReservasiService $service = new ReservasiService(),
        protected AntreanService $antreanService = new AntreanService(),
    ) {
    }

    public function index()
    {
        $status = (string) ($this->request->getGet('status') ?: 'SEMUA');
        return view('kasir/reservasi', [
            'title'      => 'Kelola Reservasi',
            'pageTitle'  => 'Daftar Reservasi Pelanggan',
            'pageSubtitle'=> 'Tinjau, konfirmasi, tolak, atau masukkan reservasi terkonfirmasi ke antrean.',
            'activeMenu' => 'reservasi',
            'status'     => $status,
            'reservasi'  => $this->repo->getAllForAdmin($status),
        ]);
    }

    public function konfirmasi(int $id)
    {
        try {
            $this->service->konfirmasiAtauTolak($id, 'DIKONFIRMASI', current_user_id());
            return redirect()->back()->with('success', 'Reservasi dikonfirmasi.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function tolak(int $id)
    {
        try {
            $this->service->konfirmasiAtauTolak($id, 'DITOLAK', current_user_id());
            return redirect()->back()->with('success', 'Reservasi ditolak.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function masukAntrean(int $id)
    {
        try {
            $this->antreanService->daftarkanDariReservasi($id, current_user_id());
            return redirect()->to('/kasir/antrean')->with('success', 'Pelanggan reservasi berhasil masuk ke antrean prioritas.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

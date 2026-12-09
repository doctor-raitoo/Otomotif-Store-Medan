<?php

namespace App\Controllers\Kasir;

use App\Controllers\BaseController;
use App\Repositories\PelangganRepository;
use App\Services\KendaraanService;
use App\Services\PelangganService;

class PelangganAdminController extends BaseController
{
    public function __construct(
        protected PelangganRepository $repo = new PelangganRepository(),
        protected PelangganService $pelangganService = new PelangganService(),
        protected KendaraanService $kendaraanService = new KendaraanService(),
    ) {
    }

    public function index()
    {
        $search = $this->request->getGet('q');
        $db = \Config\Database::connect();
        $kendaraanAll = $db->table('kendaraan')->get()->getResultArray();
        $kendaraanByPelanggan = [];
        foreach ($kendaraanAll as $k) {
            $kendaraanByPelanggan[$k['pelanggan_id']][] = $k;
        }

        return view('kasir/pelanggan', [
            'title'                => 'Data Pelanggan',
            'pageTitle'            => 'Manajemen Pelanggan & Kendaraan',
            'pageSubtitle'         => 'Kelola data pelanggan terdaftar dan kendaraan walk-in.',
            'activeMenu'           => 'pelanggan',
            'search'               => $search,
            'pelanggan'            => $this->repo->getAllWithUser($search),
            'kendaraanByPelanggan' => $kendaraanByPelanggan,
        ]);
    }

    public function store()
    {
        $rules = [
            'nama'          => 'required|min_length[3]',
            'email'         => 'required|valid_email',
            'nomor_telepon' => 'required|min_length[8]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->pelangganService->createWalkInPelanggan($this->request->getPost(), current_user_id());
            return redirect()->to('/kasir/pelanggan')->with('success', 'Pelanggan baru berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function storeKendaraan(int $pelangganId)
    {
        $rules = [
            'nomor_polisi' => 'required|min_length[4]',
            'merek'        => 'required',
            'model'        => 'required',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->kendaraanService->tambah($pelangganId, $this->request->getPost(), current_user_id());
            return redirect()->to('/kasir/pelanggan')->with('success', 'Kendaraan pelanggan berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

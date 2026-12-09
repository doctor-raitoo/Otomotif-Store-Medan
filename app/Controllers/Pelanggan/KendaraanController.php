<?php

namespace App\Controllers\Pelanggan;

use App\Controllers\BaseController;
use App\Repositories\KendaraanRepository;
use App\Services\KendaraanService;

class KendaraanController extends BaseController
{
    public function __construct(
        protected KendaraanRepository $repo = new KendaraanRepository(),
        protected KendaraanService $service = new KendaraanService(),
    ) {
    }

    public function index()
    {
        $pelangganId = current_pelanggan_id();
        return view('pelanggan/kendaraan', [
            'title'      => 'Kendaraan Saya',
            'pageTitle'  => 'Kendaraan Saya',
            'pageSubtitle' => 'Kelola daftar kendaraan yang terhubung dengan akun Anda.',
            'activeMenu' => 'kendaraan',
            'kendaraan'  => $this->repo->getByPelanggan($pelangganId),
        ]);
    }

    public function store()
    {
        $rules = [
            'nomor_polisi' => 'required|min_length[4]|max_length[20]',
            'merek'        => 'required|max_length[100]',
            'model'        => 'required|max_length[100]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->service->tambah(current_pelanggan_id(), $this->request->getPost(), current_user_id());
            return redirect()->to('/pelanggan/kendaraan')->with('success', 'Kendaraan berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function update(int $id)
    {
        $rules = [
            'nomor_polisi' => 'required|min_length[4]|max_length[20]',
            'merek'        => 'required|max_length[100]',
            'model'        => 'required|max_length[100]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->service->ubah($id, current_pelanggan_id(), $this->request->getPost(), current_user_id());
            return redirect()->to('/pelanggan/kendaraan')->with('success', 'Data kendaraan berhasil diperbarui.');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
}

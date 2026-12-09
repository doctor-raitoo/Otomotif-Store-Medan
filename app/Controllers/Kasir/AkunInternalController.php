<?php

namespace App\Controllers\Kasir;

use App\Controllers\BaseController;
use App\Repositories\PenggunaRepository;
use App\Services\AuthService;

class AkunInternalController extends BaseController
{
    public function __construct(
        protected PenggunaRepository $repo = new PenggunaRepository(),
        protected AuthService $authService = new AuthService(),
    ) {
    }

    public function index()
    {
        return view('kasir/akun_internal', [
            'title'      => 'Akun Internal',
            'pageTitle'  => 'Manajemen Akun Internal',
            'pageSubtitle'=> 'Kelola akun Pemilik, Mekanik, dan Kasir/Admin.',
            'activeMenu' => 'akun',
            'users'      => $this->repo->getInternalUsers(),
        ]);
    }

    public function store()
    {
        $rules = [
            'peran_id'      => 'required|in_list[2,3,4]',
            'nama'          => 'required|min_length[3]',
            'email'         => 'required|valid_email',
            'nomor_telepon' => 'required|min_length[8]',
            'kata_sandi'    => 'required|min_length[6]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->authService->createAkunInternal($this->request->getPost(), current_user_id());
            return redirect()->to('/kasir/akun-internal')->with('success', 'Akun internal berhasil dibuat.');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function toggleStatus(int $id)
    {
        $aktif = (bool) $this->request->getPost('status_aktif');
        try {
            $this->authService->toggleStatusAkunInternal($id, $aktif, current_user_id());
            return redirect()->to('/kasir/akun-internal')->with('success', 'Status akun berhasil diperbarui.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

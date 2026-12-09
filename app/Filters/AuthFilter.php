<?php

namespace App\Filters;

use App\Models\PenggunaModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session()->get('user');
        if (! is_array($user) || empty($user['id'])) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu untuk mengakses halaman ini.');
        }

        // Pastikan status_aktif masih 1 di database
        $pengguna = (new PenggunaModel())->find((int) $user['id']);
        if (! $pengguna || (int) $pengguna['status_aktif'] !== 1) {
            session()->remove('user');
            session()->destroy();
            return redirect()->to('/login')->with('error', 'Akun Anda tidak aktif. Silakan hubungi Kasir/Admin.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}

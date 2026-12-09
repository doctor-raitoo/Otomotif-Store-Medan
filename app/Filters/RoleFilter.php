<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session()->get('user');
        if (! is_array($user) || empty($user['peran_id'])) {
            return redirect()->to('/login');
        }

        $peranId = (int) $user['peran_id'];

        // Penguncian ketat read-only (GET saja) untuk PEMILIK (peran_id = 2)
        // Kecuali POST /logout dan POST /profil
        if ($peranId === 2 && strtoupper($request->getMethod()) !== 'GET') {
            $path = trim($request->getUri()->getPath(), '/');
            if (! in_array($path, ['logout', 'profil'], true)) {
                return service('response')
                    ->setStatusCode(403)
                    ->setBody('Akses ditolak: Peran Pemilik bersifat hanya-baca (read-only).');
            }
        }

        if (! empty($arguments)) {
            $allowedRoles = array_map('intval', $arguments);
            if (! in_array($peranId, $allowedRoles, true)) {
                return service('response')
                    ->setStatusCode(403)
                    ->setBody('Akses ditolak: Anda tidak memiliki izin untuk mengakses halaman ini.');
            }
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}

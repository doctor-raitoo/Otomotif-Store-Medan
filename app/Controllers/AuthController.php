<?php

namespace App\Controllers;

use App\Services\AuthService;

class AuthController extends BaseController
{
    public function __construct(protected AuthService $authService = new AuthService())
    {
    }

    public function redirectHome()
    {
        if (current_user()) {
            return redirect()->to(role_home_url());
        }
        return redirect()->to('/login');
    }

    public function login()
    {
        if (current_user()) {
            return redirect()->to(role_home_url());
        }
        return view('auth/login', ['title' => 'Masuk']);
    }

    public function attemptLogin()
    {
        $rules = [
            'email'      => 'required|valid_email',
            'kata_sandi' => 'required',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $user = $this->authService->attemptLogin(
                (string) $this->request->getPost('email'),
                (string) $this->request->getPost('kata_sandi')
            );
            session()->regenerate();
            session()->set('user', $user);

            return redirect()->to(role_home_url((int) $user['peran_id']))
                ->with('success', 'Selamat datang kembali, ' . $user['nama'] . '.');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function register()
    {
        if (current_user()) {
            return redirect()->to(role_home_url());
        }
        return view('auth/register', [
            'title'     => 'Daftar Pelanggan',
            'heroTitle' => 'Daftar sekali. <span class="text-red">Servis lebih mudah.</span>',
        ]);
    }

    public function attemptRegister()
    {
        $rules = [
            'nama'            => 'required|min_length[3]|max_length[150]',
            'email'           => 'required|valid_email|max_length[150]',
            'nomor_telepon'   => 'required|min_length[8]|max_length[20]',
            'kata_sandi'      => 'required|min_length[6]',
            'konfirmasi_sandi'=> 'required|matches[kata_sandi]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $user = $this->authService->registerPelanggan($this->request->getPost());
            unset($user['kata_sandi']);
            session()->regenerate();
            session()->set('user', $user);

            return redirect()->to(role_home_url(1))
                ->with('success', 'Registrasi berhasil. Selamat datang di Otomotif Store Medan!');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function forgotPassword()
    {
        return view('auth/forgot_password', [
            'title'     => 'Lupa Kata Sandi',
            'heroTitle' => 'Lupa kata sandi? <span class="text-red">Kami bantu pulihkan.</span>',
        ]);
    }

    public function sendReset()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->with('error', 'Masukkan alamat email yang valid.');
        }

        $token = bin2hex(random_bytes(16));
        session()->set('reset_token_' . $token, $email);

        return redirect()->to('/reset-kata-sandi/' . $token)
            ->with('success', 'Tautan pemulihan kata sandi siap. Silakan atur kata sandi baru Anda.');
    }

    public function resetPassword(string $token)
    {
        $email = session()->get('reset_token_' . $token);
        if (! $email) {
            return redirect()->to('/lupa-kata-sandi')->with('error', 'Tautan reset tidak valid atau telah kedaluwarsa.');
        }

        return view('auth/reset_password', [
            'title' => 'Atur Ulang Kata Sandi',
            'token' => $token,
            'email' => $email,
        ]);
    }

    public function processReset()
    {
        $token = (string) $this->request->getPost('token');
        $email = session()->get('reset_token_' . $token);
        if (! $email) {
            return redirect()->to('/lupa-kata-sandi')->with('error', 'Tautan reset tidak valid.');
        }

        $rules = [
            'kata_sandi'       => 'required|min_length[6]',
            'konfirmasi_sandi' => 'required|matches[kata_sandi]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $penggunaModel = new \App\Models\PenggunaModel();
        $user = $penggunaModel->where('email', $email)->first();
        if ($user) {
            $penggunaModel->update((int) $user['id'], [
                'kata_sandi' => password_hash((string) $this->request->getPost('kata_sandi'), PASSWORD_ARGON2ID),
            ]);
        }
        session()->remove('reset_token_' . $token);

        return redirect()->to('/login')->with('success', 'Kata sandi berhasil diperbarui. Silakan masuk.');
    }

    public function logout()
    {
        session()->remove('user');
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah keluar dari sistem.');
    }

    public function profil()
    {
        $user = current_user();
        return view('auth/profil', [
            'title'      => 'Profil Saya',
            'pageTitle'  => 'Profil Pengguna',
            'activeMenu' => 'profil',
            'user'       => $user,
        ]);
    }

    public function updateProfil()
    {
        $rules = [
            'nama'          => 'required|min_length[3]|max_length[150]',
            'email'         => 'required|valid_email|max_length[150]',
            'nomor_telepon' => 'required|min_length[8]|max_length[20]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $updated = $this->authService->updateProfil((int) current_user_id(), $this->request->getPost());
            session()->set('user', $updated);
            return redirect()->to('/profil')->with('success', 'Profil berhasil diperbarui.');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
}

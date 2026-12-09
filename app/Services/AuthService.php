<?php

namespace App\Services;

use App\Models\KaryawanModel;
use App\Models\PelangganModel;
use App\Models\PenggunaModel;
use App\Repositories\PenggunaRepository;

class AuthService
{
    protected $db;

    public function __construct(
        protected PenggunaRepository $penggunaRepo = new PenggunaRepository(),
        protected PenggunaModel $penggunaModel = new PenggunaModel(),
        protected PelangganModel $pelangganModel = new PelangganModel(),
        protected KaryawanModel $karyawanModel = new KaryawanModel(),
        protected AuditService $auditService = new AuditService(),
    ) {
        $this->db = \Config\Database::connect();
    }

    public function registerPelanggan(array $input): array
    {
        $email = strtolower(trim($input['email']));
        $telepon = trim($input['nomor_telepon']);

        if ($this->penggunaRepo->existsEmailOrPhone($email, $telepon)) {
            throw new \DomainException('Email atau nomor telepon sudah terdaftar.');
        }

        $this->db->transBegin();
        try {
            $penggunaId = (int) $this->penggunaModel->insert([
                'peran_id'      => 1,
                'nama'          => trim($input['nama']),
                'email'         => $email,
                'nomor_telepon' => $telepon,
                'kata_sandi'    => password_hash($input['kata_sandi'], PASSWORD_ARGON2ID),
                'status_aktif'  => 1,
            ]);

            $kodePelanggan = $this->penggunaRepo->getNextKodePelanggan();
            $pelangganId = (int) $this->pelangganModel->insert([
                'pengguna_id'    => $penggunaId,
                'kode_pelanggan' => $kodePelanggan,
                'alamat'         => trim($input['alamat'] ?? ''),
            ]);

            $this->auditService->log(
                'REGISTRASI_PELANGGAN',
                'pengguna',
                $penggunaId,
                null,
                ['email' => $email, 'kode_pelanggan' => $kodePelanggan],
                $penggunaId
            );

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyimpan pendaftaran pelanggan.');
            }
            $this->db->transCommit();

            return $this->penggunaRepo->findByIdWithProfile($penggunaId);
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function attemptLogin(string $email, string $password): array
    {
        $user = $this->penggunaRepo->findByEmail(strtolower(trim($email)));
        if (! $user || ! password_verify($password, $user['kata_sandi'])) {
            throw new \DomainException('Email atau kata sandi tidak sesuai.');
        }

        if ((int) $user['status_aktif'] !== 1) {
            throw new \DomainException('Akun Anda dinonaktifkan. Silakan hubungi Kasir/Admin.');
        }

        $fullUser = $this->penggunaRepo->findByIdWithProfile((int) $user['id']);
        unset($fullUser['kata_sandi']);

        $this->auditService->log('LOGIN', 'pengguna', (int) $user['id'], null, ['peran_id' => $user['peran_id']], (int) $user['id']);

        return $fullUser;
    }

    public function updateProfil(int $penggunaId, array $input): array
    {
        $existing = $this->penggunaRepo->findByIdWithProfile($penggunaId);
        if (! $existing) {
            throw new \DomainException('Pengguna tidak ditemukan.');
        }

        $email = strtolower(trim($input['email']));
        $telepon = trim($input['nomor_telepon']);
        if ($this->penggunaRepo->existsEmailOrPhone($email, $telepon, $penggunaId)) {
            throw new \DomainException('Email atau nomor telepon sudah digunakan akun lain.');
        }

        $this->db->transBegin();
        try {
            $updateData = [
                'nama'          => trim($input['nama']),
                'email'         => $email,
                'nomor_telepon' => $telepon,
            ];
            if (! empty($input['kata_sandi'])) {
                $updateData['kata_sandi'] = password_hash($input['kata_sandi'], PASSWORD_ARGON2ID);
            }
            $this->penggunaModel->update($penggunaId, $updateData);

            if ((int) $existing['peran_id'] === 1 && ! empty($existing['pelanggan_id'])) {
                $this->pelangganModel->update((int) $existing['pelanggan_id'], [
                    'alamat' => trim($input['alamat'] ?? ''),
                ]);
            }

            $this->auditService->log(
                'UPDATE_PROFIL',
                'pengguna',
                $penggunaId,
                ['nama' => $existing['nama'], 'email' => $existing['email']],
                ['nama' => $updateData['nama'], 'email' => $email],
                $penggunaId
            );

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal memperbarui profil.');
            }
            $this->db->transCommit();

            $updated = $this->penggunaRepo->findByIdWithProfile($penggunaId);
            unset($updated['kata_sandi']);
            return $updated;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function createAkunInternal(array $input, int $actorId): array
    {
        $peranId = (int) $input['peran_id'];
        if (! in_array($peranId, [2, 3, 4], true)) {
            throw new \InvalidArgumentException('Peran internal tidak valid.');
        }

        $email = strtolower(trim($input['email']));
        $telepon = trim($input['nomor_telepon']);
        if ($this->penggunaRepo->existsEmailOrPhone($email, $telepon)) {
            throw new \DomainException('Email atau nomor telepon sudah terdaftar.');
        }

        $this->db->transBegin();
        try {
            $penggunaId = (int) $this->penggunaModel->insert([
                'peran_id'      => $peranId,
                'nama'          => trim($input['nama']),
                'email'         => $email,
                'nomor_telepon' => $telepon,
                'kata_sandi'    => password_hash($input['kata_sandi'], PASSWORD_ARGON2ID),
                'status_aktif'  => 1,
            ]);

            $kodeKaryawan = $this->penggunaRepo->getNextKodeKaryawan();
            $this->karyawanModel->insert([
                'pengguna_id'   => $penggunaId,
                'kode_karyawan' => $kodeKaryawan,
                'spesialisasi'  => trim($input['spesialisasi'] ?? ''),
            ]);

            $this->auditService->log(
                'CREATE_AKUN_INTERNAL',
                'pengguna',
                $penggunaId,
                null,
                ['peran_id' => $peranId, 'email' => $email, 'kode_karyawan' => $kodeKaryawan],
                $actorId
            );

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal membuat akun internal.');
            }
            $this->db->transCommit();

            return $this->penggunaRepo->findByIdWithProfile($penggunaId);
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function toggleStatusAkunInternal(int $targetPenggunaId, bool $aktif, int $actorId): void
    {
        $target = $this->penggunaModel->find($targetPenggunaId);
        if (! $target || ! in_array((int) $target['peran_id'], [2, 3, 4], true)) {
            throw new \DomainException('Akun internal tidak ditemukan.');
        }
        if ($targetPenggunaId === $actorId && ! $aktif) {
            throw new \DomainException('Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $newStatus = $aktif ? 1 : 0;
        $this->penggunaModel->update($targetPenggunaId, ['status_aktif' => $newStatus]);

        $this->auditService->log(
            'TOGGLE_STATUS_AKUN',
            'pengguna',
            $targetPenggunaId,
            ['status_aktif' => (int) $target['status_aktif']],
            ['status_aktif' => $newStatus],
            $actorId
        );
    }
}

<?php

namespace App\Services;

use App\Models\PelangganModel;
use App\Models\PenggunaModel;
use App\Repositories\PenggunaRepository;

class PelangganService
{
    protected $db;

    public function __construct(
        protected PenggunaRepository $penggunaRepo = new PenggunaRepository(),
        protected PenggunaModel $penggunaModel = new PenggunaModel(),
        protected PelangganModel $pelangganModel = new PelangganModel(),
        protected AuditService $auditService = new AuditService(),
    ) {
        $this->db = \Config\Database::connect();
    }

    public function createWalkInPelanggan(array $input, int $actorId): array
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
                'kata_sandi'    => password_hash($input['kata_sandi'] ?? 'password123', PASSWORD_ARGON2ID),
                'status_aktif'  => 1,
            ]);

            $kode = $this->penggunaRepo->getNextKodePelanggan();
            $pelangganId = (int) $this->pelangganModel->insert([
                'pengguna_id'    => $penggunaId,
                'kode_pelanggan' => $kode,
                'alamat'         => trim($input['alamat'] ?? ''),
            ]);

            $this->auditService->log('CREATE_PELANGGAN_ADMIN', 'pelanggan', $pelangganId, null, ['kode_pelanggan' => $kode], $actorId);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyimpan pelanggan.');
            }
            $this->db->transCommit();
            return ['pelanggan_id' => $pelangganId, 'pengguna_id' => $penggunaId, 'kode_pelanggan' => $kode];
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }
}

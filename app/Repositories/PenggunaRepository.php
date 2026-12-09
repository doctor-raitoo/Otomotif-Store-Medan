<?php

namespace App\Repositories;

use App\Models\KaryawanModel;
use App\Models\PelangganModel;
use App\Models\PenggunaModel;

class PenggunaRepository
{
    protected $db;

    public function __construct(
        protected PenggunaModel $penggunaModel = new PenggunaModel(),
        protected PelangganModel $pelangganModel = new PelangganModel(),
        protected KaryawanModel $karyawanModel = new KaryawanModel(),
    ) {
        $this->db = \Config\Database::connect();
    }

    public function findByEmail(string $email): ?array
    {
        $row = $this->db->table('pengguna p')
            ->select('p.*, r.nama_peran')
            ->join('peran r', 'r.id = p.peran_id')
            ->where('p.email', $email)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function findByIdWithProfile(int $id): ?array
    {
        $row = $this->db->table('pengguna p')
            ->select('p.*, r.nama_peran, pl.id AS pelanggan_id, pl.kode_pelanggan, pl.alamat, k.id AS karyawan_id, k.kode_karyawan, k.spesialisasi')
            ->join('peran r', 'r.id = p.peran_id')
            ->join('pelanggan pl', 'pl.pengguna_id = p.id', 'left')
            ->join('karyawan k', 'k.pengguna_id = p.id', 'left')
            ->where('p.id', $id)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function existsEmailOrPhone(string $email, string $nomorTelepon, ?int $excludeId = null): bool
    {
        $builder = $this->db->table('pengguna')
            ->groupStart()
                ->where('email', $email)
                ->orWhere('nomor_telepon', $nomorTelepon)
            ->groupEnd();

        if ($excludeId !== null) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults() > 0;
    }

    public function getNextKodePelanggan(): string
    {
        $row = $this->db->query('SELECT kode_pelanggan FROM pelanggan ORDER BY id DESC LIMIT 1 FOR UPDATE')
            ->getRowArray();

        $next = 1;
        if ($row && preg_match('/PLG-(\d+)/', $row['kode_pelanggan'], $m)) {
            $next = (int) $m[1] + 1;
        }

        return generate_kode('PLG', $next, 4);
    }

    public function getNextKodeKaryawan(): string
    {
        $row = $this->db->query('SELECT kode_karyawan FROM karyawan ORDER BY id DESC LIMIT 1 FOR UPDATE')
            ->getRowArray();

        $next = 1;
        if ($row && preg_match('/KRY-(\d+)/', $row['kode_karyawan'], $m)) {
            $next = (int) $m[1] + 1;
        }

        return generate_kode('KRY', $next, 4);
    }

    public function getInternalUsers(): array
    {
        return $this->db->table('pengguna p')
            ->select('p.*, r.nama_peran, k.id AS karyawan_id, k.kode_karyawan, k.spesialisasi')
            ->join('peran r', 'r.id = p.peran_id')
            ->join('karyawan k', 'k.pengguna_id = p.id', 'left')
            ->whereIn('p.peran_id', [2, 3, 4])
            ->orderBy('p.peran_id', 'ASC')
            ->orderBy('p.nama', 'ASC')
            ->get()
            ->getResultArray();
    }
}

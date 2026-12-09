<?php

namespace App\Services;

use App\Models\BarangModel;
use App\Models\DetailPermintaanBarangModel;
use App\Models\PergerakanStokModel;
use App\Models\PermintaanBarangModel;
use App\Repositories\BarangRepository;

class StokService
{
    protected $db;

    public function __construct(
        protected BarangModel $barangModel = new BarangModel(),
        protected PermintaanBarangModel $permintaanModel = new PermintaanBarangModel(),
        protected DetailPermintaanBarangModel $detailModel = new DetailPermintaanBarangModel(),
        protected PergerakanStokModel $pergerakanModel = new PergerakanStokModel(),
        protected BarangRepository $barangRepo = new BarangRepository(),
        protected AuditService $auditService = new AuditService(),
    ) {
        $this->db = \Config\Database::connect();
    }

    public function ajukanPermintaan(int $workOrderId, int $mekanikKaryawanId, array $items, int $actorPenggunaId): int
    {
        $this->db->transBegin();
        try {
            $kode = 'REQ-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
            $permintaanId = (int) $this->permintaanModel->insert([
                'work_order_id'      => $workOrderId,
                'mekanik_id'         => $mekanikKaryawanId,
                'kode_permintaan'    => $kode,
                'status'             => 'DISETUJUI', // Siap diambil mekanik jika stok tersedia
                'tanggal_permintaan' => date('Y-m-d H:i:s'),
            ]);

            foreach ($items as $it) {
                $qty = (int) $it['jumlah'];
                if ($qty <= 0) {
                    continue;
                }
                $this->detailModel->insert([
                    'permintaan_barang_id' => $permintaanId,
                    'barang_id'            => (int) $it['barang_id'],
                    'jumlah_diminta'       => $qty,
                ]);
            }

            $this->auditService->log('AJUKAN_PERMINTAAN_BARANG', 'permintaan_barang', $permintaanId, null, ['kode' => $kode], $actorPenggunaId);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal mengajukan permintaan barang.');
            }
            $this->db->transCommit();
            return $permintaanId;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Tahap 1 BR-05: PENGAMBILAN hanya menambah stok_dialokasikan (tidak memotong stok_saat_ini).
     */
    public function catatPengambilan(int $permintaanId, int $detailId, int $qtyAmbil, int $penggunaId): void
    {
        if ($qtyAmbil <= 0) {
            throw new \InvalidArgumentException('Jumlah pengambilan harus > 0.');
        }

        $this->db->transBegin();
        try {
            $detail = $this->db->query('SELECT * FROM detail_permintaan_barang WHERE id = ? AND permintaan_barang_id = ? FOR UPDATE', [$detailId, $permintaanId])->getRowArray();
            if (! $detail) {
                throw new \DomainException('Detail permintaan barang tidak ditemukan.');
            }
            if (((int) $detail['jumlah_diambil'] + $qtyAmbil) > (int) $detail['jumlah_diminta']) {
                throw new \DomainException('Jumlah diambil melebihi jumlah yang diminta.');
            }

            $barang = $this->barangRepo->findByIdForUpdate((int) $detail['barang_id']);
            $bebas = (int) $barang['stok_saat_ini'] - (int) $barang['stok_dialokasikan'];
            if ($bebas < $qtyAmbil) {
                throw new \DomainException("Stok bebas tidak mencukupi (tersedia: {$bebas}).");
            }

            // Hanya tambah stok_dialokasikan, stok_saat_ini TETAP
            $this->barangModel->update((int) $barang['id'], [
                'stok_dialokasikan' => (int) $barang['stok_dialokasikan'] + $qtyAmbil,
            ]);

            $this->detailModel->update($detailId, [
                'jumlah_diambil' => (int) $detail['jumlah_diambil'] + $qtyAmbil,
            ]);

            $pb = $this->permintaanModel->find($permintaanId);
            $this->pergerakanModel->insert([
                'barang_id'          => (int) $barang['id'],
                'jenis_pergerakan'   => 'PENGAMBILAN',
                'jumlah'             => $qtyAmbil,
                'stok_sebelum'       => (int) $barang['stok_saat_ini'],
                'stok_sesudah'       => (int) $barang['stok_saat_ini'],
                'referensi_tipe'     => 'WORK_ORDER',
                'referensi_id'       => (int) $pb['work_order_id'],
                'pengguna_id'        => $penggunaId,
                'alasan'             => 'Pengambilan sementara oleh mekanik (' . $pb['kode_permintaan'] . ')',
                'tanggal_pergerakan' => date('Y-m-d H:i:s'),
            ]);

            $this->permintaanModel->update($permintaanId, ['status' => 'DIAMBIL']);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal mencatat pengambilan barang.');
            }
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Tahap 2 BR-05: PEMAKAIAN memotong stok_saat_ini dan stok_dialokasikan dalam satu transaksi.
     */
    public function konfirmasiPemakaian(int $permintaanId, int $detailId, int $qtyPakai, int $penggunaId): void
    {
        if ($qtyPakai <= 0) {
            throw new \InvalidArgumentException('Jumlah pemakaian harus > 0.');
        }

        $this->db->transBegin();
        try {
            $detail = $this->db->query('SELECT * FROM detail_permintaan_barang WHERE id = ? AND permintaan_barang_id = ? FOR UPDATE', [$detailId, $permintaanId])->getRowArray();
            if (! $detail) {
                throw new \DomainException('Detail permintaan barang tidak ditemukan.');
            }
            if (((int) $detail['jumlah_digunakan'] + (int) $detail['jumlah_dikembalikan'] + $qtyPakai) > (int) $detail['jumlah_diambil']) {
                throw new \DomainException('Jumlah digunakan + dikembalikan tidak boleh melebihi jumlah diambil (BR-05).');
            }

            $barang = $this->barangRepo->findByIdForUpdate((int) $detail['barang_id']);
            $stokSebelum = (int) $barang['stok_saat_ini'];
            $stokSesudah = $stokSebelum - $qtyPakai;
            $alokasiBaru = max(0, (int) $barang['stok_dialokasikan'] - $qtyPakai);

            if ($stokSesudah < 0) {
                throw new \DomainException('Stok fisik barang tidak mencukupi.');
            }

            $this->barangModel->update((int) $barang['id'], [
                'stok_saat_ini'     => $stokSesudah,
                'stok_dialokasikan' => $alokasiBaru,
            ]);

            $baruPakai = (int) $detail['jumlah_digunakan'] + $qtyPakai;
            $this->detailModel->update($detailId, ['jumlah_digunakan' => $baruPakai]);

            $pb = $this->permintaanModel->find($permintaanId);
            $this->pergerakanModel->insert([
                'barang_id'          => (int) $barang['id'],
                'jenis_pergerakan'   => 'PEMAKAIAN',
                'jumlah'             => $qtyPakai,
                'stok_sebelum'       => $stokSebelum,
                'stok_sesudah'       => $stokSesudah,
                'referensi_tipe'     => 'WORK_ORDER',
                'referensi_id'       => (int) $pb['work_order_id'],
                'pengguna_id'        => $penggunaId,
                'alasan'             => 'Pemakaian aktual servis (' . $pb['kode_permintaan'] . ')',
                'tanggal_pergerakan' => date('Y-m-d H:i:s'),
            ]);

            $sisa = (int) $detail['jumlah_diambil'] - $baruPakai - (int) $detail['jumlah_dikembalikan'];
            $this->permintaanModel->update($permintaanId, ['status' => ($sisa === 0 ? 'DIGUNAKAN' : 'DIGUNAKAN_SEBAGIAN')]);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal mengonfirmasi pemakaian.');
            }
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function catatPengembalianMekanik(int $permintaanId, int $detailId, int $qtyKembali): void
    {
        if ($qtyKembali <= 0) {
            throw new \InvalidArgumentException('Jumlah pengembalian harus > 0.');
        }

        $this->db->transBegin();
        try {
            $detail = $this->db->query('SELECT * FROM detail_permintaan_barang WHERE id = ? AND permintaan_barang_id = ? FOR UPDATE', [$detailId, $permintaanId])->getRowArray();
            if (! $detail) {
                throw new \DomainException('Detail permintaan barang tidak ditemukan.');
            }
            if (((int) $detail['jumlah_digunakan'] + (int) $detail['jumlah_dikembalikan'] + $qtyKembali) > (int) $detail['jumlah_diambil']) {
                throw new \DomainException('Jumlah dikembalikan + digunakan melebihi jumlah diambil (BR-05).');
            }

            $this->detailModel->update($detailId, [
                'jumlah_dikembalikan' => (int) $detail['jumlah_dikembalikan'] + $qtyKembali,
            ]);
            $this->permintaanModel->update($permintaanId, ['status' => 'MENUNGGU_PENGEMBALIAN']);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal mencatat pengembalian.');
            }
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function verifikasiPengembalianKasir(int $permintaanId, int $kasirPenggunaId): void
    {
        $this->db->transBegin();
        try {
            $pb = $this->db->query('SELECT * FROM permintaan_barang WHERE id = ? FOR UPDATE', [$permintaanId])->getRowArray();
            if (! $pb || $pb['status'] !== 'MENUNGGU_PENGEMBALIAN') {
                throw new \DomainException('Permintaan tidak dalam status menunggu verifikasi pengembalian.');
            }

            $details = $this->detailModel->where('permintaan_barang_id', $permintaanId)->findAll();
            foreach ($details as $d) {
                $qtyKembali = (int) $d['jumlah_dikembalikan'];
                if ($qtyKembali <= 0) {
                    continue;
                }
                $barang = $this->barangRepo->findByIdForUpdate((int) $d['barang_id']);
                $this->barangModel->update((int) $barang['id'], [
                    'stok_dialokasikan' => max(0, (int) $barang['stok_dialokasikan'] - $qtyKembali),
                ]);

                $this->pergerakanModel->insert([
                    'barang_id'              => (int) $barang['id'],
                    'jenis_pergerakan'       => 'PENGEMBALIAN',
                    'jumlah'                 => $qtyKembali,
                    'stok_sebelum'           => (int) $barang['stok_saat_ini'],
                    'stok_sesudah'           => (int) $barang['stok_saat_ini'],
                    'referensi_tipe'         => 'WORK_ORDER',
                    'referensi_id'           => (int) $pb['work_order_id'],
                    'pengguna_id'            => $kasirPenggunaId,
                    'pengguna_verifikasi_id' => $kasirPenggunaId,
                    'diverifikasi_pada'      => date('Y-m-d H:i:s'),
                    'alasan'                 => 'Verifikasi pengembalian sisa suku cadang (' . $pb['kode_permintaan'] . ')',
                    'tanggal_pergerakan'     => date('Y-m-d H:i:s'),
                ]);
            }

            $this->permintaanModel->update($permintaanId, ['status' => 'SELESAI']);
            $this->auditService->log('VERIFIKASI_PENGEMBALIAN_BARANG', 'permintaan_barang', $permintaanId, ['status' => 'MENUNGGU_PENGEMBALIAN'], ['status' => 'SELESAI'], $kasirPenggunaId);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal memverifikasi pengembalian.');
            }
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function catatPergerakanManual(
        int $barangId,
        string $jenis,
        int $jumlah,
        string $alasan,
        int $penggunaId,
        ?string $refTipe = null,
        ?int $refId = null
    ): void {
        if ($jumlah <= 0) {
            throw new \InvalidArgumentException('Jumlah pergerakan stok harus > 0.');
        }

        $barang = $this->barangRepo->findByIdForUpdate($barangId);
        if (! $barang) {
            throw new \DomainException('Barang tidak ditemukan.');
        }

        $stokSebelum = (int) $barang['stok_saat_ini'];
        $isTambah = in_array($jenis, ['STOK_AWAL', 'PENYESUAIAN_MASUK'], true);
        $stokSesudah = $isTambah ? ($stokSebelum + $jumlah) : ($stokSebelum - $jumlah);

        if ($stokSesudah < 0) {
            throw new \DomainException("Stok {$barang['nama_barang']} tidak mencukupi (tersedia: {$stokSebelum}).");
        }

        $this->barangModel->update($barangId, ['stok_saat_ini' => $stokSesudah]);

        $this->pergerakanModel->insert([
            'barang_id'          => $barangId,
            'jenis_pergerakan'   => $jenis,
            'jumlah'             => $jumlah,
            'stok_sebelum'       => $stokSebelum,
            'stok_sesudah'       => $stokSesudah,
            'referensi_tipe'     => $refTipe,
            'referensi_id'       => $refId,
            'pengguna_id'        => $penggunaId,
            'alasan'             => $alasan,
            'tanggal_pergerakan' => date('Y-m-d H:i:s'),
        ]);

        $this->auditService->log('PERGERAKAN_STOK_' . $jenis, 'barang', $barangId, ['stok' => $stokSebelum], ['stok' => $stokSesudah, 'alasan' => $alasan], $penggunaId);
    }
}

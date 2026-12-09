<?php

namespace App\Services;

use App\Libraries\UploadHandler;
use App\Models\PembayaranModel;
use App\Models\TransaksiModel;
use App\Repositories\PembayaranRepository;
use CodeIgniter\HTTP\Files\UploadedFile;

class PembayaranService
{
    protected $db;

    public function __construct(
        protected PembayaranModel $pembayaranModel = new PembayaranModel(),
        protected TransaksiModel $transaksiModel = new TransaksiModel(),
        protected PembayaranRepository $pembayaranRepo = new PembayaranRepository(),
        protected DokumenService $dokumenService = new DokumenService(),
        protected AuditService $auditService = new AuditService(),
    ) {
        $this->db = \Config\Database::connect();
    }

    public function catatPembayaran(int $transaksiId, array $input, ?UploadedFile $buktiFile, int $kasirPenggunaId): int
    {
        $metode = (string) $input['metode_pembayaran'];
        if (! in_array($metode, ['CASH', 'BANK_TRANSFER', 'QRIS'], true)) {
            throw new \InvalidArgumentException('Metode pembayaran tidak valid.');
        }

        $jumlah = (float) $input['jumlah_bayar'];
        if ($jumlah <= 0) {
            throw new \InvalidArgumentException('Jumlah bayar harus lebih dari 0.');
        }

        $this->db->transBegin();
        try {
            $trx = $this->db->query('SELECT * FROM transaksi WHERE id = ? FOR UPDATE', [$transaksiId])->getRowArray();
            if (! $trx) {
                throw new \DomainException('Transaksi tidak ditemukan.');
            }
            if ($jumlah > (float) $trx['sisa_tagihan']) {
                throw new \DomainException('Jumlah bayar melebihi sisa tagihan.');
            }

            $berkasId = null;
            if (in_array($metode, ['BANK_TRANSFER', 'QRIS'], true)) {
                if (! $buktiFile || ! $buktiFile->isValid()) {
                    throw new \DomainException('Pembayaran non-tunai wajib melampirkan bukti pembayaran.');
                }
                $uploaded = (new UploadHandler())->upload($buktiFile, 'bukti_bayar', 'BUKTI_PEMBAYARAN', $kasirPenggunaId);
                $berkasId = $uploaded['id'];
            }

            $isCash = ($metode === 'CASH');
            $kodeBayar = 'PAY-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
            $now = date('Y-m-d H:i:s');

            $pembayaranId = (int) $this->pembayaranModel->insert([
                'transaksi_id'               => $transaksiId,
                'dicatat_oleh'               => $kasirPenggunaId,
                'diverifikasi_oleh'          => $isCash ? $kasirPenggunaId : null,
                'kode_pembayaran'            => $kodeBayar,
                'jumlah_bayar'               => $jumlah,
                'metode_pembayaran'          => $metode,
                'status_pembayaran'          => $isCash ? 'TERVERIFIKASI' : 'MENUNGGU_VERIFIKASI',
                'nomor_referensi'            => trim((string) ($input['nomor_referensi'] ?? '')),
                'bukti_pembayaran_berkas_id' => $berkasId,
                'tanggal_pembayaran'         => $now,
                'diverifikasi_pada'          => $isCash ? $now : null,
                'catatan_verifikasi'         => $isCash ? 'Auto-verifikasi tunai' : null,
            ]);

            if ($isCash) {
                $this->recalculateTransaksi($transaksiId, (float) $trx['total_tagihan']);
                $this->dokumenService->terbitkanKuitansi($pembayaranId);
            }

            $this->auditService->log('CATAT_PEMBAYARAN', 'pembayaran', $pembayaranId, null, [
                'kode' => $kodeBayar, 'metode' => $metode, 'jumlah' => $jumlah,
            ], $kasirPenggunaId);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal mencatat pembayaran.');
            }
            $this->db->transCommit();
            return $pembayaranId;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function verifikasiPembayaran(int $pembayaranId, string $keputusan, ?string $catatan, int $kasirPenggunaId): void
    {
        if (! in_array($keputusan, ['TERVERIFIKASI', 'DITOLAK'], true)) {
            throw new \InvalidArgumentException('Keputusan verifikasi tidak valid.');
        }

        $this->db->transBegin();
        try {
            $pb = $this->pembayaranRepo->findByIdForUpdate($pembayaranId);
            if (! $pb || $pb['status_pembayaran'] !== 'MENUNGGU_VERIFIKASI') {
                throw new \DomainException('Pembayaran tidak ditemukan atau sudah diverifikasi.');
            }

            $this->pembayaranModel->update($pembayaranId, [
                'status_pembayaran'  => $keputusan,
                'diverifikasi_oleh'  => $kasirPenggunaId,
                'diverifikasi_pada'  => date('Y-m-d H:i:s'),
                'catatan_verifikasi' => trim((string) $catatan),
            ]);

            if ($keputusan === 'TERVERIFIKASI') {
                $trx = $this->transaksiModel->find((int) $pb['transaksi_id']);
                $this->recalculateTransaksi((int) $pb['transaksi_id'], (float) $trx['total_tagihan']);
                $this->dokumenService->terbitkanKuitansi($pembayaranId);
            }

            $this->auditService->log('VERIFIKASI_PEMBAYARAN', 'pembayaran', $pembayaranId, ['status' => 'MENUNGGU_VERIFIKASI'], ['status' => $keputusan], $kasirPenggunaId);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal memverifikasi pembayaran.');
            }
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    private function recalculateTransaksi(int $transaksiId, float $totalTagihan): void
    {
        $totalDibayar = $this->pembayaranRepo->sumVerifiedByTransaksi($transaksiId);
        $sisa = max(0.0, $totalTagihan - $totalDibayar);
        $status = $totalDibayar <= 0 ? 'BELUM_DIBAYAR' : ($sisa <= 0 ? 'LUNAS' : 'DIBAYAR_SEBAGIAN');

        $this->transaksiModel->update($transaksiId, [
            'total_dibayar'     => $totalDibayar,
            'sisa_tagihan'      => $sisa,
            'status_pembayaran' => $status,
        ]);
    }
}

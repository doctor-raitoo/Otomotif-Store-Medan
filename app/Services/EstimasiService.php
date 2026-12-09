<?php

namespace App\Services;

use App\Models\BarangModel;
use App\Models\DetailEstimasiModel;
use App\Models\EstimasiBiayaModel;
use App\Models\LayananServisModel;
use App\Models\PersetujuanEstimasiModel;
use App\Models\WorkOrderModel;
use App\Repositories\EstimasiRepository;
use App\Repositories\WorkOrderRepository;

class EstimasiService
{
    protected $db;

    public function __construct(
        protected EstimasiBiayaModel $estimasiModel = new EstimasiBiayaModel(),
        protected DetailEstimasiModel $detailModel = new DetailEstimasiModel(),
        protected PersetujuanEstimasiModel $persetujuanModel = new PersetujuanEstimasiModel(),
        protected WorkOrderModel $woModel = new WorkOrderModel(),
        protected LayananServisModel $layananModel = new LayananServisModel(),
        protected BarangModel $barangModel = new BarangModel(),
        protected EstimasiRepository $estimasiRepo = new EstimasiRepository(),
        protected WorkOrderRepository $woRepo = new WorkOrderRepository(),
        protected AuditService $auditService = new AuditService(),
    ) {
        $this->db = \Config\Database::connect();
    }

    public function buatEstimasi(int $workOrderId, string $jenisEstimasi, array $items, int $kasirPenggunaId): int
    {
        if (! in_array($jenisEstimasi, ['AWAL', 'TAMBAHAN'], true)) {
            throw new \InvalidArgumentException('Jenis estimasi tidak valid.');
        }
        if (empty($items)) {
            throw new \InvalidArgumentException('Minimal harus ada 1 item jasa atau suku cadang pada estimasi.');
        }

        $this->db->transBegin();
        try {
            $wo = $this->woRepo->findByIdForUpdate($workOrderId);
            if (! $wo) {
                throw new \DomainException('Work Order tidak ditemukan.');
            }

            if ($jenisEstimasi === 'AWAL') {
                $adaPeriksa = $this->db->table('pemeriksaan')->where('work_order_id', $workOrderId)->countAllResults();
                if ($adaPeriksa === 0) {
                    throw new \DomainException('Hasil pemeriksaan mekanik harus dicatat terlebih dahulu sebelum membuat estimasi awal.');
                }
            }

            // Tandai estimasi lama yang masih DRAF/MENUNGGU_PERSETUJUAN menjadi DIGANTIKAN
            $this->db->table('estimasi_biaya')
                ->where('work_order_id', $workOrderId)
                ->where('jenis_estimasi', $jenisEstimasi)
                ->whereIn('status', ['DRAF', 'MENUNGGU_PERSETUJUAN'])
                ->update(['status' => 'DIGANTIKAN']);

            $revisi = $this->estimasiRepo->getNextRevisi($workOrderId, $jenisEstimasi);
            $kodeEstimasi = 'EST-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));

            $subtotalJasa = 0.0;
            $subtotalBarang = 0.0;
            $preparedItems = [];

            foreach ($items as $item) {
                $qty = (float) ($item['jumlah'] ?? 1);
                if ($qty <= 0) {
                    continue;
                }
                if ($item['jenis_item'] === 'JASA') {
                    $layanan = $this->layananModel->find((int) $item['ref_id']);
                    if (! $layanan) {
                        throw new \DomainException('Layanan servis tidak ditemukan.');
                    }
                    $harga = (float) $layanan['harga_standar'];
                    $sub = $qty * $harga;
                    $subtotalJasa += $sub;
                    $preparedItems[] = [
                        'layanan_servis_id' => (int) $layanan['id'],
                        'barang_id'         => null,
                        'jenis_item'        => 'JASA',
                        'deskripsi_item'    => $layanan['nama_layanan'], // SNAPSHOT
                        'jumlah'            => $qty,
                        'harga_satuan'      => $harga,                   // SNAPSHOT
                        'subtotal'          => $sub,
                    ];
                } else {
                    $barang = $this->barangModel->find((int) $item['ref_id']);
                    if (! $barang) {
                        throw new \DomainException('Barang tidak ditemukan.');
                    }
                    $harga = (float) $barang['harga_jual'];
                    $sub = $qty * $harga;
                    $subtotalBarang += $sub;
                    $preparedItems[] = [
                        'layanan_servis_id' => null,
                        'barang_id'         => (int) $barang['id'],
                        'jenis_item'        => 'BARANG',
                        'deskripsi_item'    => $barang['nama_barang'],   // SNAPSHOT
                        'jumlah'            => $qty,
                        'harga_satuan'      => $harga,                   // SNAPSHOT
                        'subtotal'          => $sub,
                    ];
                }
            }

            if (empty($preparedItems)) {
                throw new \DomainException('Tidak ada item valid untuk disimpan.');
            }

            $estimasiId = (int) $this->estimasiModel->insert([
                'work_order_id'    => $workOrderId,
                'dibuat_oleh'      => $kasirPenggunaId,
                'kode_estimasi'    => $kodeEstimasi,
                'jenis_estimasi'   => $jenisEstimasi,
                'nomor_revisi'     => $revisi,
                'tanggal_estimasi' => date('Y-m-d H:i:s'),
                'subtotal_jasa'    => $subtotalJasa,
                'subtotal_barang'  => $subtotalBarang,
                'total_estimasi'   => $subtotalJasa + $subtotalBarang,
                'status'           => 'MENUNGGU_PERSETUJUAN',
            ]);

            foreach ($preparedItems as &$pi) {
                $pi['estimasi_id'] = $estimasiId;
            }
            $this->detailModel->insertBatch($preparedItems);

            $statusWo = ($jenisEstimasi === 'AWAL') ? 'MENUNGGU_PERSETUJUAN' : 'MENUNGGU_PERSETUJUAN_TAMBAHAN';
            $this->woModel->update($workOrderId, ['status' => $statusWo]);

            $this->auditService->log('BUAT_ESTIMASI', 'estimasi_biaya', $estimasiId, null, [
                'kode_estimasi' => $kodeEstimasi, 'jenis' => $jenisEstimasi, 'total' => $subtotalJasa + $subtotalBarang,
            ], $kasirPenggunaId);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyimpan estimasi biaya.');
            }
            $this->db->transCommit();
            return $estimasiId;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function prosesPersetujuanPelanggan(int $estimasiId, int $pelangganId, string $keputusan, ?string $catatan, int $actorPenggunaId): void
    {
        if (! in_array($keputusan, ['DISETUJUI', 'DITOLAK'], true)) {
            throw new \InvalidArgumentException('Keputusan persetujuan tidak valid.');
        }

        $this->db->transBegin();
        try {
            $estimasi = $this->db->query('SELECT * FROM estimasi_biaya WHERE id = ? FOR UPDATE', [$estimasiId])->getRowArray();
            if (! $estimasi || $estimasi['status'] !== 'MENUNGGU_PERSETUJUAN') {
                throw new \DomainException('Estimasi tidak ditemukan atau sudah diproses.');
            }

            $wo = $this->woRepo->findByIdForUpdate((int) $estimasi['work_order_id']);
            if (! $wo || (int) $wo['pelanggan_id'] !== $pelangganId) {
                throw new \DomainException('Anda tidak berhak memproses estimasi ini.');
            }

            $now = date('Y-m-d H:i:s');
            $this->persetujuanModel->insert([
                'estimasi_id'       => $estimasiId,
                'pelanggan_id'      => $pelangganId,
                'keputusan'         => $keputusan,
                'tanggal_keputusan' => $now,
                'catatan'           => trim((string) $catatan),
            ]);

            $updateEst = ['status' => $keputusan];
            if ($keputusan === 'DISETUJUI') {
                $updateEst['disetujui_pada'] = $now;
            } else {
                $updateEst['ditolak_pada'] = $now;
            }
            $this->estimasiModel->update($estimasiId, $updateEst);

            if ($estimasi['jenis_estimasi'] === 'TAMBAHAN') {
                $this->db->table('kerusakan_tambahan')
                    ->where('work_order_id', (int) $wo['id'])
                    ->where('status_persetujuan', 'MENUNGGU')
                    ->update(['status_persetujuan' => $keputusan]);
            }

            if ($keputusan === 'DISETUJUI') {
                $nextStatus = empty($wo['dimulai_pada']) ? 'SIAP_DIKERJAKAN' : 'DALAM_PENGERJAAN';
                $this->woModel->update((int) $wo['id'], ['status' => $nextStatus]);
            } else {
                $nextStatus = ($estimasi['jenis_estimasi'] === 'AWAL') ? 'DIBATALKAN' : 'DALAM_PENGERJAAN';
                $this->woModel->update((int) $wo['id'], ['status' => $nextStatus]);
            }

            $this->auditService->log('PERSETUJUAN_ESTIMASI', 'estimasi_biaya', $estimasiId, ['status' => 'MENUNGGU_PERSETUJUAN'], ['status' => $keputusan], $actorPenggunaId);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyimpan persetujuan estimasi.');
            }
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }
}

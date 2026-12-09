<?php

namespace App\Services;

use App\Models\BarangModel;
use App\Models\DetailTransaksiModel;
use App\Models\TransaksiModel;
use App\Repositories\WorkOrderRepository;

class TransaksiService
{
    protected $db;

    public function __construct(
        protected TransaksiModel $transaksiModel = new TransaksiModel(),
        protected DetailTransaksiModel $detailModel = new DetailTransaksiModel(),
        protected BarangModel $barangModel = new BarangModel(),
        protected WorkOrderRepository $woRepo = new WorkOrderRepository(),
        protected StokService $stokService = new StokService(),
        protected DokumenService $dokumenService = new DokumenService(),
        protected AuditService $auditService = new AuditService(),
    ) {
        $this->db = \Config\Database::connect();
    }

    public function buatTransaksiDariWorkOrder(int $workOrderId, float $biayaTambahan, int $kasirPenggunaId): int
    {
        $this->db->transBegin();
        try {
            $wo = $this->woRepo->findByIdForUpdate($workOrderId);
            if (! $wo || $wo['status'] !== 'SELESAI') {
                throw new \DomainException('Work Order harus berstatus SELESAI sebelum dibuat transaksi.');
            }

            $existing = $this->transaksiModel->where('work_order_id', $workOrderId)->first();
            if ($existing) {
                throw new \DomainException('Work Order ini sudah memiliki transaksi (' . $existing['kode_transaksi'] . ').');
            }

            $items = [];
            $subtotalJasa = 0.0;
            $subtotalBarang = 0.0;

            // 1. Ambil jasa dari seluruh estimasi yang DISETUJUI
            $jasaRows = $this->db->table('detail_estimasi de')
                ->select('de.*')
                ->join('estimasi_biaya eb', 'eb.id = de.estimasi_id')
                ->where('eb.work_order_id', $workOrderId)
                ->where('eb.status', 'DISETUJUI')
                ->where('de.jenis_item', 'JASA')
                ->get()
                ->getResultArray();

            foreach ($jasaRows as $j) {
                $sub = (float) $j['subtotal'];
                $subtotalJasa += $sub;
                $items[] = [
                    'barang_id'         => null,
                    'layanan_servis_id' => $j['layanan_servis_id'],
                    'jenis_item'        => 'JASA',
                    'deskripsi_item'    => $j['deskripsi_item'],
                    'jumlah'            => (float) $j['jumlah'],
                    'harga_satuan'      => (float) $j['harga_satuan'],
                    'subtotal'          => $sub,
                ];
            }

            // 2. Ambil barang berdasarkan PEMAKAIAN AKTUAL (jumlah_digunakan > 0)
            $pakaiRows = $this->db->table('detail_permintaan_barang dpb')
                ->select('dpb.barang_id, SUM(dpb.jumlah_digunakan) AS total_pakai, b.nama_barang, b.harga_jual')
                ->join('permintaan_barang pb', 'pb.id = dpb.permintaan_barang_id')
                ->join('barang b', 'b.id = dpb.barang_id')
                ->where('pb.work_order_id', $workOrderId)
                ->where('dpb.jumlah_digunakan >', 0)
                ->groupBy('dpb.barang_id')
                ->get()
                ->getResultArray();

            foreach ($pakaiRows as $pr) {
                $qty = (float) $pr['total_pakai'];
                $harga = (float) $pr['harga_jual'];
                $sub = $qty * $harga;
                $subtotalBarang += $sub;
                $items[] = [
                    'barang_id'         => (int) $pr['barang_id'],
                    'layanan_servis_id' => null,
                    'jenis_item'        => 'BARANG',
                    'deskripsi_item'    => $pr['nama_barang'],
                    'jumlah'            => $qty,
                    'harga_satuan'      => $harga,
                    'subtotal'          => $sub,
                ];
            }

            if ($biayaTambahan > 0) {
                $items[] = [
                    'barang_id'         => null,
                    'layanan_servis_id' => null,
                    'jenis_item'        => 'BIAYA_TAMBAHAN',
                    'deskripsi_item'    => 'Biaya Tambahan Operasional',
                    'jumlah'            => 1,
                    'harga_satuan'      => $biayaTambahan,
                    'subtotal'          => $biayaTambahan,
                ];
            }

            $totalTagihan = $subtotalJasa + $subtotalBarang + $biayaTambahan;
            $kodeTrx = 'TRX-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));

            $trxId = (int) $this->transaksiModel->insert([
                'work_order_id'     => $workOrderId,
                'pelanggan_id'      => (int) $wo['pelanggan_id'],
                'dibuat_oleh'       => $kasirPenggunaId,
                'kode_transaksi'    => $kodeTrx,
                'jenis_transaksi'   => 'SERVIS',
                'tanggal_transaksi' => date('Y-m-d H:i:s'),
                'subtotal_jasa'     => $subtotalJasa,
                'subtotal_barang'   => $subtotalBarang,
                'biaya_tambahan'    => $biayaTambahan,
                'total_tagihan'     => $totalTagihan,
                'total_dibayar'     => 0,
                'sisa_tagihan'      => $totalTagihan,
                'status_pembayaran' => 'BELUM_DIBAYAR',
            ]);

            if (! empty($items)) {
                foreach ($items as &$it) {
                    $it['transaksi_id'] = $trxId;
                }
                $this->detailModel->insertBatch($items);
            }

            $this->dokumenService->terbitkanInvoice($trxId, $totalTagihan);
            $this->auditService->log('BUAT_TRANSAKSI_WO', 'transaksi', $trxId, null, ['kode' => $kodeTrx, 'total' => $totalTagihan], $kasirPenggunaId);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal membuat transaksi.');
            }
            $this->db->transCommit();
            return $trxId;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function buatTransaksiPenjualanLangsung(array $items, ?int $pelangganId, int $kasirPenggunaId): int
    {
        if (empty($items)) {
            throw new \InvalidArgumentException('Pilih minimal satu barang.');
        }

        $this->db->transBegin();
        try {
            $kodeTrx = 'TRX-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
            $subtotalBarang = 0.0;
            $prepared = [];

            foreach ($items as $it) {
                $bid = (int) $it['barang_id'];
                $qty = (int) $it['jumlah'];
                if ($qty <= 0) {
                    continue;
                }
                $barang = $this->barangModel->find($bid);
                if (! $barang) {
                    throw new \DomainException('Barang tidak ditemukan.');
                }
                $harga = (float) $barang['harga_jual'];
                $sub = $qty * $harga;
                $subtotalBarang += $sub;
                $prepared[] = [
                    'barang_id'         => $bid,
                    'layanan_servis_id' => null,
                    'jenis_item'        => 'BARANG',
                    'deskripsi_item'    => $barang['nama_barang'],
                    'jumlah'            => $qty,
                    'harga_satuan'      => $harga,
                    'subtotal'          => $sub,
                ];
            }

            $trxId = (int) $this->transaksiModel->insert([
                'work_order_id'     => null,
                'pelanggan_id'      => $pelangganId ?: null,
                'dibuat_oleh'       => $kasirPenggunaId,
                'kode_transaksi'    => $kodeTrx,
                'jenis_transaksi'   => 'PENJUALAN_LANGSUNG',
                'tanggal_transaksi' => date('Y-m-d H:i:s'),
                'subtotal_jasa'     => 0,
                'subtotal_barang'   => $subtotalBarang,
                'biaya_tambahan'    => 0,
                'total_tagihan'     => $subtotalBarang,
                'total_dibayar'     => 0,
                'sisa_tagihan'      => $subtotalBarang,
                'status_pembayaran' => 'BELUM_DIBAYAR',
            ]);

            foreach ($prepared as &$p) {
                $p['transaksi_id'] = $trxId;
                $this->stokService->catatPergerakanManual(
                    (int) $p['barang_id'],
                    'PENJUALAN_LANGSUNG',
                    (int) $p['jumlah'],
                    'Penjualan langsung ' . $kodeTrx,
                    $kasirPenggunaId,
                    'TRANSAKSI',
                    $trxId
                );
            }
            $this->detailModel->insertBatch($prepared);
            $this->dokumenService->terbitkanInvoice($trxId, $subtotalBarang);
            $this->auditService->log('BUAT_PENJUALAN_LANGSUNG', 'transaksi', $trxId, null, ['kode' => $kodeTrx, 'total' => $subtotalBarang], $kasirPenggunaId);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyimpan penjualan langsung.');
            }
            $this->db->transCommit();
            return $trxId;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }
}

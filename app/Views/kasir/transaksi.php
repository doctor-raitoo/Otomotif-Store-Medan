<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('topbar_actions') ?>
  <button type="button" class="btn btn-primary" data-modal-open="modalPenjualanLangsung">+ Penjualan Langsung</button>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="filter-pills">
  <a href="<?= site_url('kasir/transaksi?filter=SEMUA') ?>" class="pill <?= $filter === 'SEMUA' ? 'active' : '' ?>">Semua</a>
  <a href="<?= site_url('kasir/transaksi?filter=PERLU_VERIFIKASI') ?>" class="pill <?= $filter === 'PERLU_VERIFIKASI' ? 'active' : '' ?>">Perlu verifikasi · <?= (int) $pendingCount ?></a>
  <a href="<?= site_url('kasir/transaksi?filter=TERVERIFIKASI') ?>" class="pill <?= $filter === 'TERVERIFIKASI' ? 'active' : '' ?>">Lunas</a>
  <a href="<?= site_url('kasir/transaksi?filter=SERVIS') ?>" class="pill <?= $filter === 'SERVIS' ? 'active' : '' ?>">Servis</a>
  <a href="<?= site_url('kasir/transaksi?filter=PENJUALAN_LANGSUNG') ?>" class="pill <?= $filter === 'PENJUALAN_LANGSUNG' ? 'active' : '' ?>">Penjualan langsung</a>
</div>

<div class="bento-grid">
  <!-- Tabel Kiri/Tengah -->
  <div class="card col-span-7">
    <h3 class="h3 mb-3">Daftar Transaksi</h3>
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>Invoice</th>
            <th>Pelanggan</th>
            <th>Jenis</th>
            <th class="text-right">Total</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($transaksiList)): ?>
            <tr><td colspan="5" class="text-center text-muted">Belum ada transaksi.</td></tr>
          <?php else: ?>
            <?php foreach ($transaksiList as $t):
              $isSelected = $selectedDetail && (int) $selectedDetail['id'] === (int) $t['id'];
            ?>
              <tr class="<?= $isSelected ? 'row-selected' : '' ?>" style="cursor:pointer;" onclick="window.location='<?= site_url('kasir/transaksi?filter=' . urlencode($filter) . '&selected=' . (int) $t['id']) ?>'">
                <td class="fw-700"><?= esc($t['nomor_invoice'] ?: $t['kode_transaksi']) ?></td>
                <td><?= esc($t['nama_pelanggan'] ?: 'Umum (Walk-In)') ?><br><span class="text-muted" style="font-size:11px;"><?= esc($t['nomor_polisi'] ?: '') ?></span></td>
                <td><span class="badge badge-outline"><?= esc($t['jenis_transaksi']) ?></span></td>
                <td class="text-right fw-600"><?= format_rupiah($t['total_tagihan']) ?></td>
                <td><?= badge_status($t['status_pembayaran']) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Panel Detail Kanan -->
  <div class="card col-span-5">
    <?php if (! $selectedDetail): ?>
      <p class="text-muted text-center">Pilih transaksi di sebelah kiri untuk melihat detail & verifikasi pembayaran.</p>
    <?php else: ?>
      <div class="flex justify-between items-center mb-2">
        <h3 class="h3"><?= esc($selectedDetail['nomor_invoice'] ?: $selectedDetail['kode_transaksi']) ?></h3>
        <?= badge_status($selectedDetail['status_pembayaran']) ?>
      </div>
      <p class="text-muted mb-3" style="font-size:13px;">
        <?= esc($selectedDetail['nama_pelanggan'] ?: 'Umum') ?>
        <?= $selectedDetail['nomor_polisi'] ? ' · ' . esc($selectedDetail['nomor_polisi']) : '' ?>
      </p>

      <div class="mb-3" style="background: var(--color-gray-50); padding: 12px; border-radius: 8px; font-size:13px;">
        <?php foreach ($selectedDetail['items'] as $it): ?>
          <div class="flex justify-between mb-1">
            <span><?= esc($it['deskripsi_item']) ?> × <?= (float) $it['jumlah'] ?></span>
            <span class="fw-600"><?= format_rupiah($it['subtotal']) ?></span>
          </div>
        <?php endforeach; ?>
        <hr style="border:none;border-top:1px solid var(--color-gray-200);margin:8px 0;">
        <div class="flex justify-between fw-700"><span>Total Tagihan</span><span><?= format_rupiah($selectedDetail['total_tagihan']) ?></span></div>
        <div class="flex justify-between text-muted"><span>Terverifikasi</span><span><?= format_rupiah($selectedDetail['total_dibayar']) ?></span></div>
        <div class="flex justify-between text-red fw-700"><span>Sisa Tagihan</span><span><?= format_rupiah($selectedDetail['sisa_tagihan']) ?></span></div>
      </div>

      <?php if (! empty($selectedDetail['invoice_id'])): ?>
        <a href="<?= site_url('dokumen/invoice/' . (int) $selectedDetail['invoice_id'] . '/pdf') ?>" target="_blank" class="btn btn-outline btn-sm w-full mb-4">Unduh Invoice (PDF)</a>
      <?php endif; ?>

      <!-- Catat Pembayaran Baru -->
      <?php if ((float) $selectedDetail['sisa_tagihan'] > 0): ?>
        <form action="<?= site_url('kasir/pembayaran/' . (int) $selectedDetail['id']) ?>" method="post" enctype="multipart/form-data" class="mb-4">
          <?= csrf_field() ?>
          <h4 class="fw-700 mb-2">Catat Pembayaran</h4>
          <div class="form-group">
            <label class="form-label">Metode</label>
            <select name="metode_pembayaran" class="form-control">
              <option value="CASH">CASH (Tunai - Auto Verifikasi)</option>
              <option value="BANK_TRANSFER">BANK_TRANSFER (Wajib Bukti)</option>
              <option value="QRIS">QRIS (Wajib Bukti)</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Jumlah Bayar</label>
            <input type="number" name="jumlah_bayar" class="form-control" value="<?= (float) $selectedDetail['sisa_tagihan'] ?>" max="<?= (float) $selectedDetail['sisa_tagihan'] ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Nomor Referensi (opsional)</label>
            <input type="text" name="nomor_referensi" class="form-control" placeholder="No. Ref Transfer/QRIS">
          </div>
          <div class="form-group">
            <label class="form-label">Bukti Pembayaran (Wajib untuk Transfer/QRIS)</label>
            <input type="file" name="bukti_pembayaran" class="form-control">
          </div>
          <button type="submit" class="btn btn-primary w-full">Simpan Pembayaran</button>
        </form>
      <?php endif; ?>

      <!-- Riwayat & Verifikasi Pembayaran -->
      <h4 class="fw-700 mb-2">Riwayat Pembayaran</h4>
      <?php foreach ($selectedDetail['pembayaran'] as $pb): ?>
        <div class="card mb-2" style="padding: 12px; background: var(--color-gray-50);">
          <div class="flex justify-between items-center">
            <strong><?= esc($pb['kode_pembayaran']) ?> (<?= esc($pb['metode_pembayaran']) ?>)</strong>
            <?= badge_status($pb['status_pembayaran']) ?>
          </div>
          <div class="fw-700 mt-1"><?= format_rupiah($pb['jumlah_bayar']) ?></div>

          <?php if (! empty($pb['bukti_pembayaran_berkas_id'])): ?>
            <a href="<?= site_url('dokumen/berkas/' . (int) $pb['bukti_pembayaran_berkas_id']) ?>" target="_blank" class="text-red" style="font-size:12px;">Lihat Bukti Bayar</a>
          <?php endif; ?>

          <?php if ($pb['status_pembayaran'] === 'MENUNGGU_VERIFIKASI'): ?>
            <div class="flex gap-2 mt-2">
              <form action="<?= site_url('kasir/pembayaran/' . (int) $pb['id'] . '/verifikasi') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="transaksi_id" value="<?= (int) $selectedDetail['id'] ?>">
                <input type="hidden" name="keputusan" value="TERVERIFIKASI">
                <button type="submit" class="btn btn-primary btn-sm">Verifikasi</button>
              </form>
              <form action="<?= site_url('kasir/pembayaran/' . (int) $pb['id'] . '/verifikasi') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="transaksi_id" value="<?= (int) $selectedDetail['id'] ?>">
                <input type="hidden" name="keputusan" value="DITOLAK">
                <button type="submit" class="btn btn-outline btn-sm">Tolak</button>
              </form>
            </div>
          <?php elseif (! empty($pb['kuitansi_id'])): ?>
            <div class="mt-2">
              <a href="<?= site_url('dokumen/kuitansi/' . (int) $pb['kuitansi_id'] . '/pdf') ?>" target="_blank" class="btn btn-dark btn-sm">Cetak Kuitansi (PDF)</a>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
      <p class="text-muted mt-3" style="font-size:11px;">Pendapatan hanya dihitung dari pembayaran yang sudah terverifikasi.</p>
    <?php endif; ?>
  </div>
</div>

<!-- Modal Penjualan Langsung -->
<div id="modalPenjualanLangsung" class="modal-backdrop">
  <div class="modal-box">
    <div class="flex justify-between items-center mb-4">
      <h3 class="h3">Penjualan Langsung (Walk-In)</h3>
      <button type="button" class="btn btn-ghost btn-sm" data-modal-close>✕</button>
    </div>
    <form action="<?= site_url('kasir/transaksi/penjualan-langsung') ?>" method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Pelanggan (Opsional / Umum)</label>
        <select name="pelanggan_id" class="form-control">
          <option value="">Umum (Walk-In)</option>
          <?php foreach ($pelangganList as $pl): ?>
            <option value="<?= (int) $pl['id'] ?>"><?= esc($pl['nama'] . ' (' . $pl['kode_pelanggan'] . ')') ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Pilih Barang</label>
        <select name="barang_id[]" class="form-control" required>
          <?php foreach ($barangList as $b): ?>
            <option value="<?= (int) $b['id'] ?>"><?= esc($b['nama_barang'] . ' — ' . format_rupiah($b['harga_jual']) . ' (Stok: ' . $b['stok_saat_ini'] . ')') ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Jumlah</label>
        <input type="number" name="jumlah[]" class="form-control" value="1" min="1" required>
      </div>
      <button type="submit" class="btn btn-primary w-full">Buat Transaksi Penjualan</button>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

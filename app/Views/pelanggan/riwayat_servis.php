<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('content') ?>

<div class="filter-pills">
  <a href="<?= site_url('pelanggan/riwayat-servis') ?>" class="pill <?= empty($kendaraanId) ? 'active' : '' ?>">Semua Kendaraan</a>
  <?php foreach ($kendaraan as $k): ?>
    <a href="<?= site_url('pelanggan/riwayat-servis?kendaraan_id=' . (int) $k['id']) ?>" class="pill <?= (int) $kendaraanId === (int) $k['id'] ? 'active' : '' ?>">
      <?= esc($k['nomor_polisi']) ?>
    </a>
  <?php endforeach; ?>
</div>

<div class="bento-grid mb-4">
  <div class="card card-red col-span-6">
    <div class="label-xs" style="color: var(--color-red-tint);">TOTAL PENGELUARAN TERVERIFIKASI</div>
    <div class="kpi-value"><?= format_rupiah($totalPengeluaran) ?></div>
    <div class="kpi-sub"><?= count($riwayat) ?> transaksi tercatat</div>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Invoice</th>
          <th>Kendaraan</th>
          <th class="text-right">Total Tagihan</th>
          <th>Status</th>
          <th>Dokumen</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($riwayat)): ?>
          <tr><td colspan="6" class="text-center text-muted">Belum ada riwayat transaksi servis.</td></tr>
        <?php else: ?>
          <?php foreach ($riwayat as $r): ?>
            <tr>
              <td><?= esc(format_tanggal_id($r['tanggal_transaksi'])) ?></td>
              <td class="fw-600"><?= esc($r['nomor_invoice'] ?: $r['kode_transaksi']) ?></td>
              <td><?= esc($r['nomor_polisi'] ? ($r['nomor_polisi'] . ' · ' . $r['merek'] . ' ' . $r['model']) : 'Pembelian Langsung') ?></td>
              <td class="text-right fw-700"><?= format_rupiah($r['total_tagihan']) ?></td>
              <td><?= badge_status($r['status_pembayaran']) ?></td>
              <td>
                <?php if (! empty($r['invoice_id'])): ?>
                  <a href="<?= site_url('dokumen/invoice/' . (int) $r['invoice_id'] . '/pdf') ?>" target="_blank" class="btn btn-primary btn-sm">Unduh Invoice (PDF)</a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>

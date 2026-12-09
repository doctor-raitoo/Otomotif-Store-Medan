<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('topbar_actions') ?>
  <a href="<?= site_url('pemilik/ekspor-pdf/pendapatan?start=' . urlencode($start) . '&end=' . urlencode($end)) ?>" target="_blank" class="btn btn-primary">Ekspor PDF</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card mb-4">
  <form method="get" class="flex gap-3 items-center flex-wrap">
    <div><label class="form-label">Dari</label><input type="date" name="start" class="form-control" value="<?= esc($start) ?>"></div>
    <div><label class="form-label">Sampai</label><input type="date" name="end" class="form-control" value="<?= esc($end) ?>"></div>
    <div>
      <label class="form-label">Metode</label>
      <select name="metode" class="form-control">
        <?php foreach (['SEMUA', 'CASH', 'BANK_TRANSFER', 'QRIS'] as $m): ?>
          <option value="<?= $m ?>" <?= $metode === $m ? 'selected' : '' ?>><?= $m ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div style="padding-top:22px;"><button type="submit" class="btn btn-dark">Filter</button></div>
  </form>
</div>

<div class="bento-grid mb-4">
  <div class="card card-red col-span-4">
    <div class="label-xs" style="color:var(--color-red-tint);">TOTAL PENDAPATAN TERVERIFIKASI</div>
    <div class="kpi-value"><?= format_rupiah($total) ?></div>
  </div>
  <div class="card card-dark col-span-4">
    <div class="label-xs" style="color:var(--color-gray-400);">PENDAPATAN SERVIS</div>
    <div class="kpi-value"><?= format_rupiah($totalServis) ?></div>
  </div>
  <div class="card card-dark col-span-4">
    <div class="label-xs" style="color:var(--color-gray-400);">PENJUALAN LANGSUNG</div>
    <div class="kpi-value"><?= format_rupiah($totalPenjualan) ?></div>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Invoice</th><th>Tanggal Verifikasi</th><th>Pelanggan</th><th>Jenis</th><th>Metode</th><th class="text-right">Total</th></tr></thead>
      <tbody>
        <?php if (empty($rows)): ?>
          <tr><td colspan="6" class="text-center text-muted">Tidak ada pembayaran terverifikasi pada periode ini.</td></tr>
        <?php else: ?>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td class="fw-600"><?= esc($r['nomor_invoice'] ?: $r['kode_transaksi']) ?></td>
              <td><?= esc(format_tanggal_id($r['diverifikasi_pada'], true)) ?></td>
              <td><?= esc($r['nama_pelanggan'] ?: 'Umum') ?></td>
              <td><?= esc($r['jenis_transaksi']) ?></td>
              <td><span class="badge badge-outline"><?= esc($r['metode_pembayaran']) ?></span></td>
              <td class="text-right fw-700"><?= format_rupiah($r['jumlah_bayar']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>

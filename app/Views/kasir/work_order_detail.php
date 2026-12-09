<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('topbar_actions') ?>
  <?php if (! empty($pemeriksaan) && in_array($wo['status'], ['DALAM_PEMERIKSAAN', 'MENUNGGU_PERSETUJUAN'], true)): ?>
    <a href="<?= site_url('kasir/estimasi/' . (int) $wo['id'] . '?jenis=AWAL') ?>" class="btn btn-primary">+ Susun Estimasi Awal</a>
  <?php endif; ?>
  <?php if ($wo['status'] === 'MENUNGGU_PERSETUJUAN_TAMBAHAN'): ?>
    <a href="<?= site_url('kasir/estimasi/' . (int) $wo['id'] . '?jenis=TAMBAHAN') ?>" class="btn btn-primary">+ Susun Estimasi Tambahan</a>
  <?php endif; ?>
  <?php if (in_array($wo['status'], ['MENUNGGU_PEMERIKSAAN_AKHIR', 'DALAM_PENGERJAAN'], true)): ?>
    <form action="<?= site_url('kasir/work-order/' . (int) $wo['id'] . '/selesai') ?>" method="post">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-dark">Selesaikan Work Order</button>
    </form>
  <?php endif; ?>
  <?php if ($wo['status'] === 'SELESAI' && empty($wo['transaksi_id'])): ?>
    <form action="<?= site_url('kasir/transaksi/wo/' . (int) $wo['id']) ?>" method="post">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-primary">Buat Transaksi & Invoice</button>
    </form>
  <?php elseif (! empty($wo['transaksi_id'])): ?>
    <a href="<?= site_url('kasir/transaksi?selected=' . (int) $wo['transaksi_id']) ?>" class="btn btn-dark">Lihat Transaksi</a>
  <?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bento-grid">
  <div class="card col-span-4">
    <div class="flex justify-between items-center mb-3">
      <span class="label-xs">STATUS WORK ORDER</span>
      <?= badge_status($wo['status']) ?>
    </div>
    <p class="fw-600">Keluhan:</p>
    <p class="text-muted mb-4"><?= esc($wo['keluhan']) ?></p>

    <hr style="border:none;border-top:1px solid var(--color-gray-200);margin:14px 0;">
    <p class="fw-600 mb-2">Mekanik Ditugaskan</p>
    <?php foreach ($mekanikDitugaskan as $md): ?>
      <div class="badge badge-dark mb-2"><?= esc($md['nama']) ?></div>
    <?php endforeach; ?>

    <?php if ($wo['status'] !== 'SELESAI' && $wo['status'] !== 'DIBATALKAN'): ?>
      <form action="<?= site_url('kasir/work-order/' . (int) $wo['id'] . '/tugaskan') ?>" method="post" class="mt-3">
        <?= csrf_field() ?>
        <label class="form-label">Tambah / Tugaskan Mekanik</label>
        <?php foreach ($mekanikAll as $m): ?>
          <label class="flex items-center gap-2 mb-1" style="font-size:13px;">
            <input type="checkbox" name="mekanik_ids[]" value="<?= (int) $m['id'] ?>">
            <span><?= esc($m['nama']) ?></span>
          </label>
        <?php endforeach; ?>
        <button type="submit" class="btn btn-outline btn-sm mt-2">Simpan Penugasan</button>
      </form>
    <?php endif; ?>
  </div>

  <div class="card col-span-8">
    <h3 class="h3 mb-3">Hasil Pemeriksaan & Tindakan Mekanik</h3>
    <?php if (empty($pemeriksaan)): ?>
      <p class="text-muted mb-4">Belum ada hasil pemeriksaan mekanik.</p>
    <?php else: ?>
      <?php foreach ($pemeriksaan as $p): ?>
        <div class="alert alert-warning mb-2">
          <strong><?= esc($p['nama_mekanik']) ?></strong> (<?= esc(format_tanggal_id($p['tanggal_pemeriksaan'], true)) ?>)<br>
          Hasil: <?= esc($p['hasil_pemeriksaan']) ?><br>
          <?php if ($p['rekomendasi']): ?>Rekomendasi: <?= esc($p['rekomendasi']) ?><?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

    <?php if (! empty($kerusakan)): ?>
      <h4 class="fw-700 mt-4 mb-2 text-red">Laporan Kerusakan Tambahan</h4>
      <?php foreach ($kerusakan as $kt): ?>
        <div class="alert alert-error mb-2">
          <?= esc($kt['deskripsi_kerusakan']) ?> — Saran: <?= esc($kt['rekomendasi_perbaikan']) ?> (<?= badge_status($kt['status_persetujuan']) ?>)
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

    <h4 class="fw-700 mt-4 mb-2">Riwayat Estimasi Biaya</h4>
    <?php if (empty($estimasi)): ?>
      <p class="text-muted">Belum ada estimasi biaya.</p>
    <?php else: ?>
      <?php foreach ($estimasi as $est): ?>
        <div class="card mb-3" style="background: var(--color-gray-50);">
          <div class="flex justify-between items-center mb-2">
            <strong><?= esc($est['kode_estimasi']) ?> (<?= esc($est['jenis_estimasi']) ?> Rev.<?= (int) $est['nomor_revisi'] ?>)</strong>
            <?= badge_status($est['status']) ?>
          </div>
          <table class="table">
            <thead><tr><th>Item</th><th>Jenis</th><th>Qty</th><th class="text-right">Harga</th><th class="text-right">Subtotal</th></tr></thead>
            <tbody>
              <?php foreach ($est['items'] as $it): ?>
                <tr>
                  <td><?= esc($it['deskripsi_item']) ?></td>
                  <td><?= esc($it['jenis_item']) ?></td>
                  <td><?= (float) $it['jumlah'] ?></td>
                  <td class="text-right"><?= format_rupiah($it['harga_satuan']) ?></td>
                  <td class="text-right fw-600"><?= format_rupiah($it['subtotal']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <div class="text-right fw-700 mt-2">Total: <?= format_rupiah($est['total_estimasi']) ?></div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>
<?= $this->endSection() ?>

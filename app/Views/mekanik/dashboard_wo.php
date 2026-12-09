<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('content') ?>

<div class="bento-grid">
  <?php if (empty($workOrders)): ?>
    <div class="card col-span-12 text-center text-muted">Belum ada Work Order yang ditugaskan kepada Anda.</div>
  <?php else: ?>
    <?php foreach ($workOrders as $wo): ?>
      <div class="card <?= in_array($wo['status'], ['DALAM_PENGERJAAN', 'MENUNGGU_PEMERIKSAAN', 'DALAM_PEMERIKSAAN'], true) ? 'card-dark' : '' ?> col-span-6">
        <div class="flex justify-between items-center mb-2">
          <span class="fw-700"><?= esc($wo['kode_work_order']) ?></span>
          <?= badge_status($wo['status']) ?>
        </div>
        <h3 class="h3"><?= esc($wo['merek'] . ' ' . $wo['model'] . ' · ' . $wo['nomor_polisi']) ?></h3>
        <p class="mt-2" style="font-size:13px; opacity:0.85;">Pelanggan: <?= esc($wo['nama_pelanggan']) ?></p>
        <p class="mt-1" style="font-size:13px; opacity:0.85;">Keluhan: <?= esc($wo['keluhan']) ?></p>
        <div class="mt-4">
          <a href="<?= site_url('mekanik/work-order/' . (int) $wo['id']) ?>" class="btn btn-primary btn-sm">Buka Detail Pekerjaan</a>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>

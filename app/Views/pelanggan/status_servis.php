<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('content') ?>

<?php if (empty($workOrders)): ?>
  <div class="card text-center text-muted">Belum ada pekerjaan servis aktif maupun riwayat Work Order.</div>
<?php else: ?>
  <?php foreach ($workOrders as $wo):
    $steps = [
      ['key' => 'Diterima', 'done' => true],
      ['key' => 'Pemeriksaan', 'done' => ! in_array($wo['status'], ['MENUNGGU_PENUGASAN', 'MENUNGGU_PEMERIKSAAN'], true)],
      ['key' => 'Estimasi', 'done' => ! in_array($wo['status'], ['MENUNGGU_PENUGASAN', 'MENUNGGU_PEMERIKSAAN', 'DALAM_PEMERIKSAAN'], true)],
      ['key' => 'Pengerjaan', 'done' => in_array($wo['status'], ['MENUNGGU_PEMERIKSAAN_AKHIR', 'SELESAI'], true)],
      ['key' => 'Selesai', 'done' => $wo['status'] === 'SELESAI'],
    ];
  ?>
    <div class="card mb-4">
      <div class="flex justify-between items-center mb-3">
        <div>
          <h3 class="h3"><?= esc($wo['kode_work_order']) ?> · <?= esc($wo['merek'] . ' ' . $wo['model'] . ' (' . $wo['nomor_polisi'] . ')') ?></h3>
          <p class="text-muted">Keluhan: <?= esc($wo['keluhan']) ?></p>
        </div>
        <?= badge_status($wo['status']) ?>
      </div>

      <div class="stepper mb-4">
        <?php foreach ($steps as $idx => $st): ?>
          <div class="step-item <?= $st['done'] ? 'done' : '' ?>">
            <span class="step-dot"><?= $st['done'] ? '✓' : ($idx + 1) ?></span>
            <span><?= esc($st['key']) ?></span>
          </div>
        <?php endforeach; ?>
      </div>

      <?php foreach ($wo['estimasi'] as $est): ?>
        <?php if ($est['status'] === 'MENUNGGU_PERSETUJUAN'): ?>
          <div class="alert alert-warning">
            <strong>Perlu Persetujuan Anda — <?= esc($est['kode_estimasi']) ?> (<?= esc($est['jenis_estimasi']) ?>)</strong>
            <table class="table mt-2">
              <thead><tr><th>Item</th><th>Jenis</th><th>Qty</th><th class="text-right">Harga</th><th class="text-right">Subtotal</th></tr></thead>
              <tbody>
                <?php foreach ($est['items'] as $it): ?>
                  <tr>
                    <td><?= esc($it['deskripsi_item']) ?></td>
                    <td><?= esc($it['jenis_item']) ?></td>
                    <td><?= (float) $it['jumlah'] ?></td>
                    <td class="text-right"><?= format_rupiah($it['harga_satuan']) ?></td>
                    <td class="text-right"><?= format_rupiah($it['subtotal']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <div class="flex justify-between items-center mt-3">
              <strong style="font-size:16px;">Total Estimasi: <?= format_rupiah($est['total_estimasi']) ?></strong>
              <div class="flex gap-2">
                <form action="<?= site_url('pelanggan/estimasi/' . (int) $est['id'] . '/keputusan') ?>" method="post">
                  <?= csrf_field() ?>
                  <input type="hidden" name="keputusan" value="DISETUJUI">
                  <button type="submit" class="btn btn-primary">Setujui Estimasi</button>
                </form>
                <form action="<?= site_url('pelanggan/estimasi/' . (int) $est['id'] . '/keputusan') ?>" method="post" onsubmit="return confirm('Tolak estimasi biaya ini?');">
                  <?= csrf_field() ?>
                  <input type="hidden" name="keputusan" value="DITOLAK">
                  <button type="submit" class="btn btn-outline">Tolak</button>
                </form>
              </div>
            </div>
          </div>
        <?php else: ?>
          <div class="mb-2" style="font-size:13px;">
            <strong><?= esc($est['kode_estimasi']) ?></strong> (<?= esc($est['jenis_estimasi']) ?>) — Total: <?= format_rupiah($est['total_estimasi']) ?> <?= badge_status($est['status']) ?>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<?= $this->endSection() ?>

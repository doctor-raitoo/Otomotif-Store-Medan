<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('topbar_actions') ?>
  <a href="<?= site_url('kasir/work-order') ?>" class="btn btn-primary">+ Work Order Baru</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bento-grid">
  <div class="card card-red col-span-3">
    <div class="label-xs" style="color: var(--color-red-tint);">RESERVASI MENUNGGU</div>
    <div class="kpi-value"><?= (int) $rsvPending ?></div>
    <div class="kpi-sub"><a href="<?= site_url('kasir/reservasi?status=MENUNGGU_KONFIRMASI') ?>" style="text-decoration:underline;">Tinjau sekarang</a></div>
  </div>
  <div class="card card-dark col-span-3">
    <div class="label-xs" style="color: var(--color-gray-400);">ANTREAN HARI INI</div>
    <div class="kpi-value"><?= (int) $antreanHariIni ?></div>
    <div class="kpi-sub">Prioritas reservasi aktif</div>
  </div>
  <div class="card card-dark col-span-3">
    <div class="label-xs" style="color: var(--color-gray-400);">WORK ORDER AKTIF</div>
    <div class="kpi-value"><?= (int) $woAktif ?></div>
    <div class="kpi-sub">Sedang ditangani mekanik</div>
  </div>
  <div class="card col-span-3">
    <div class="label-xs">VERIFIKASI BAYAR / STOK MIN</div>
    <div class="kpi-value text-red"><?= (int) $pendingPay ?> / <?= (int) $stokMenipis ?></div>
    <div class="kpi-sub text-muted">Pembayaran pending / Stok menipis</div>
  </div>

  <div class="card col-span-12">
    <div class="card-header">
      <h3 class="h3">Antrean Hari Ini (Urutan Prioritas)</h3>
      <a href="<?= site_url('kasir/antrean') ?>" class="btn btn-outline btn-sm">Kelola Antrean</a>
    </div>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>No</th><th>Jenis</th><th>Pelanggan</th><th>Kendaraan</th><th>Status</th></tr></thead>
        <tbody>
          <?php if (empty($antreanList)): ?>
            <tr><td colspan="5" class="text-center text-muted">Belum ada antrean hari ini.</td></tr>
          <?php else: ?>
            <?php foreach ($antreanList as $a): ?>
              <tr>
                <td class="fw-700">#<?= (int) $a['nomor_antrean'] ?></td>
                <td><span class="badge <?= $a['jenis_antrean'] === 'RESERVASI' ? 'badge-red' : 'badge-outline' ?>"><?= esc($a['jenis_antrean']) ?></span></td>
                <td><?= esc($a['nama_pelanggan']) ?></td>
                <td><?= esc($a['nomor_polisi'] . ' · ' . $a['merek'] . ' ' . $a['model']) ?></td>
                <td><?= badge_status($a['status_antrean']) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

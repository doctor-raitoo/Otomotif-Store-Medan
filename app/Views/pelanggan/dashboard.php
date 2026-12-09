<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('topbar_actions') ?>
  <a href="<?= site_url('pelanggan/reservasi') ?>" class="btn btn-primary">+ Buat Reservasi</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bento-grid">
  <?php if ($activeWo): ?>
    <div class="card card-dark col-span-8">
      <div class="flex justify-between items-center mb-2">
        <span class="label-xs" style="color: var(--color-red);">SERVIS SEDANG BERJALAN</span>
        <?= badge_status($activeWo['status']) ?>
      </div>
      <h2 class="h2"><?= esc($activeWo['merek'] . ' ' . $activeWo['model'] . ' · ' . $activeWo['nomor_polisi']) ?></h2>
      <p class="mt-2" style="color: var(--color-gray-300);"><?= esc($activeWo['kode_work_order']) ?> — <?= esc($activeWo['keluhan']) ?></p>
      <div class="mt-4">
        <a href="<?= site_url('pelanggan/status-servis') ?>" class="btn btn-primary btn-sm">Lihat Status & Estimasi</a>
      </div>
    </div>
  <?php else: ?>
    <div class="card card-dark col-span-8">
      <div class="label-xs" style="color: var(--color-gray-400);">STATUS SERVIS</div>
      <h2 class="h2 mt-2">Tidak ada servis aktif saat ini</h2>
      <p class="mt-2" style="color: var(--color-gray-300);">Butuh perawatan berkala atau perbaikan? Jadwalkan reservasi online tanpa antre.</p>
      <div class="mt-4">
        <a href="<?= site_url('pelanggan/reservasi') ?>" class="btn btn-primary btn-sm">Ajukan Reservasi</a>
      </div>
    </div>
  <?php endif; ?>

  <div class="card col-span-4">
    <div class="label-xs">TOTAL PENGELUARAN</div>
    <div class="kpi-value text-red"><?= format_rupiah($totalPengeluaran) ?></div>
    <div class="kpi-sub text-muted"><?= (int) $totalSelesai ?> servis selesai · <?= count($kendaraan) ?> kendaraan terdaftar</div>
  </div>

  <div class="card col-span-12">
    <div class="card-header">
      <h3 class="h3">Riwayat Servis Terakhir</h3>
      <a href="<?= site_url('pelanggan/riwayat-servis') ?>" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr><th>Tanggal</th><th>Invoice</th><th>Kendaraan</th><th class="text-right">Total</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php if (empty($riwayat)): ?>
            <tr><td colspan="5" class="text-center text-muted">Belum ada riwayat servis.</td></tr>
          <?php else: ?>
            <?php foreach ($riwayat as $r): ?>
              <tr>
                <td><?= esc(format_tanggal_id($r['tanggal_transaksi'])) ?></td>
                <td class="fw-600"><?= esc($r['nomor_invoice'] ?: $r['kode_transaksi']) ?></td>
                <td><?= esc($r['nomor_polisi'] ?: '-') ?></td>
                <td class="text-right fw-600"><?= format_rupiah($r['total_tagihan']) ?></td>
                <td><?= badge_status($r['status_pembayaran']) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

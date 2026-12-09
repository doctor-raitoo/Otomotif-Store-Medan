<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('content') ?>

<div class="filter-pills">
  <?php foreach (['SEMUA', 'MENUNGGU_KONFIRMASI', 'DIKONFIRMASI', 'SELESAI', 'DIBATALKAN', 'DITOLAK'] as $st): ?>
    <a href="<?= site_url('kasir/reservasi?status=' . $st) ?>" class="pill <?= $status === $st ? 'active' : '' ?>"><?= esc($st) ?></a>
  <?php endforeach; ?>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Pelanggan</th>
          <th>Kendaraan</th>
          <th>Jadwal</th>
          <th>Keluhan</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($reservasi as $r): ?>
          <tr>
            <td class="fw-600"><?= esc($r['kode_reservasi']) ?></td>
            <td><?= esc($r['nama_pelanggan']) ?><br><span class="text-muted" style="font-size:12px;"><?= esc($r['nomor_telepon']) ?></span></td>
            <td><?= esc($r['nomor_polisi'] . ' · ' . $r['merek'] . ' ' . $r['model']) ?></td>
            <td><?= esc(format_tanggal_id($r['tanggal'])) ?> · <?= esc(substr($r['waktu_mulai'], 0, 5)) ?></td>
            <td><?= esc($r['keluhan']) ?></td>
            <td><?= badge_status($r['status']) ?></td>
            <td>
              <div class="flex gap-2">
                <?php if ($r['status'] === 'MENUNGGU_KONFIRMASI'): ?>
                  <form action="<?= site_url('kasir/reservasi/' . (int) $r['id'] . '/konfirmasi') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-primary btn-sm">Konfirmasi</button>
                  </form>
                  <form action="<?= site_url('kasir/reservasi/' . (int) $r['id'] . '/tolak') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline btn-sm">Tolak</button>
                  </form>
                <?php elseif ($r['status'] === 'DIKONFIRMASI' && empty($r['antrean_id'])): ?>
                  <form action="<?= site_url('kasir/reservasi/' . (int) $r['id'] . '/antrean') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-dark btn-sm">Masukkan Antrean</button>
                  </form>
                <?php elseif (! empty($r['antrean_id'])): ?>
                  <span class="badge badge-success">Sudah di Antrean</span>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>

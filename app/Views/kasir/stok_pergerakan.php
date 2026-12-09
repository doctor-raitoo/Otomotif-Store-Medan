<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('topbar_actions') ?>
  <a href="<?= site_url('kasir/inventaris') ?>" class="btn btn-outline">Kembali ke Inventaris</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card">
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Waktu</th>
          <th>Barang</th>
          <th>Jenis</th>
          <th class="text-right">Jumlah</th>
          <th class="text-right">Sebelum</th>
          <th class="text-right">Sesudah</th>
          <th>Oleh</th>
          <th>Alasan</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($pergerakan as $ps): ?>
          <tr>
            <td><?= esc(format_tanggal_id($ps['tanggal_pergerakan'], true)) ?></td>
            <td><?= esc($ps['kode_barang'] . ' · ' . $ps['nama_barang']) ?></td>
            <td><?= badge_status($ps['jenis_pergerakan']) ?></td>
            <td class="text-right fw-700"><?= (int) $ps['jumlah'] ?></td>
            <td class="text-right"><?= (int) $ps['stok_sebelum'] ?></td>
            <td class="text-right fw-600"><?= (int) $ps['stok_sesudah'] ?></td>
            <td><?= esc($ps['nama_pengguna']) ?></td>
            <td><?= esc($ps['alasan'] ?: '-') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>

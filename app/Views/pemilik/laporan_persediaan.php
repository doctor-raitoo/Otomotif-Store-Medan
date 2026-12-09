<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('topbar_actions') ?>
  <a href="<?= site_url('pemilik/ekspor-pdf/persediaan') ?>" target="_blank" class="btn btn-primary">Ekspor PDF</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bento-grid mb-4">
  <div class="card card-red col-span-4">
    <div class="label-xs" style="color:var(--color-red-tint);">NILAI PERSEDIAAN (HARGA BELI)</div>
    <div class="kpi-value"><?= format_rupiah($nilaiPersediaan) ?></div>
  </div>
  <div class="card card-dark col-span-4">
    <div class="label-xs" style="color:var(--color-gray-400);">JENIS BARANG AKTIF</div>
    <div class="kpi-value"><?= count($rows) ?></div>
  </div>
  <div class="card col-span-4">
    <div class="label-xs">STOK MENIPIS / HABIS</div>
    <div class="kpi-value text-red"><?= (int) $menipis ?> / <?= (int) $habis ?></div>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th class="text-right">Stok</th><th class="text-right">Dialokasikan</th><th class="text-right">Minimum</th><th>Status</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $r):
          $st = (int) $r['stok_saat_ini'] <= 0 ? 'HABIS' : ((int) $r['stok_saat_ini'] <= (int) $r['stok_minimum'] ? 'MENIPIS' : 'AMAN');
        ?>
          <tr>
            <td class="fw-600"><?= esc($r['kode_barang']) ?></td>
            <td><?= esc($r['nama_barang']) ?></td>
            <td><?= esc($r['nama_kategori']) ?></td>
            <td class="text-right fw-700"><?= (int) $r['stok_saat_ini'] ?></td>
            <td class="text-right"><?= (int) $r['stok_dialokasikan'] ?></td>
            <td class="text-right"><?= (int) $r['stok_minimum'] ?></td>
            <td><?= badge_status($st) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>

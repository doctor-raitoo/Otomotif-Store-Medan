<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('topbar_actions') ?>
  <a href="<?= site_url('pemilik/ekspor-pdf/servis?start=' . urlencode($start) . '&end=' . urlencode($end)) ?>" target="_blank" class="btn btn-primary">Ekspor PDF</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card mb-4">
  <form method="get" class="flex gap-3 items-center flex-wrap">
    <div><label class="form-label">Dari</label><input type="date" name="start" class="form-control" value="<?= esc($start) ?>"></div>
    <div><label class="form-label">Sampai</label><input type="date" name="end" class="form-control" value="<?= esc($end) ?>"></div>
    <div style="padding-top:22px;"><button type="submit" class="btn btn-dark">Filter</button></div>
  </form>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Kode WO</th><th>Tanggal</th><th>Pelanggan</th><th>Kendaraan</th><th>Jenis</th><th>Status</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td class="fw-600"><?= esc($r['kode_work_order']) ?></td>
            <td><?= esc(format_tanggal_id($r['dibuka_pada'], true)) ?></td>
            <td><?= esc($r['nama_pelanggan']) ?></td>
            <td><?= esc($r['nomor_polisi'] . ' · ' . $r['merek'] . ' ' . $r['model']) ?></td>
            <td><?= esc($r['jenis_pekerjaan']) ?></td>
            <td><?= badge_status($r['status']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('topbar_actions') ?>
  <button type="button" class="btn btn-primary" data-modal-open="modalWalkIn">+ Daftar Walk-In</button>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card">
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>No. Antrean</th>
          <th>Jenis</th>
          <th>Prioritas</th>
          <th>Pelanggan</th>
          <th>Kendaraan</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($antrean)): ?>
          <tr><td colspan="7" class="text-center text-muted">Belum ada antrean untuk tanggal ini.</td></tr>
        <?php else: ?>
          <?php foreach ($antrean as $a): ?>
            <tr>
              <td class="fw-700">#<?= (int) $a['nomor_antrean'] ?></td>
              <td>
                <span class="badge <?= $a['jenis_antrean'] === 'RESERVASI' ? 'badge-red' : 'badge-outline' ?>">
                  <?= esc($a['jenis_antrean']) ?>
                </span>
              </td>
              <td><?= (int) $a['urutan_prioritas'] ?></td>
              <td><?= esc($a['nama_pelanggan']) ?></td>
              <td><?= esc($a['nomor_polisi'] . ' · ' . $a['merek'] . ' ' . $a['model']) ?></td>
              <td><?= badge_status($a['status_antrean']) ?></td>
              <td>
                <div class="flex gap-2">
                  <?php if ($a['status_antrean'] === 'MENUNGGU'): ?>
                    <form action="<?= site_url('kasir/antrean/' . (int) $a['id'] . '/panggil') ?>" method="post">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-outline btn-sm">Panggil</button>
                    </form>
                  <?php endif; ?>
                  <?php if (empty($a['work_order_id']) && in_array($a['status_antrean'], ['MENUNGGU', 'DIPANGGIL'], true)): ?>
                    <a href="<?= site_url('kasir/work-order?antrean_id=' . (int) $a['id']) ?>" class="btn btn-primary btn-sm">Buat WO</a>
                  <?php elseif (! empty($a['work_order_id'])): ?>
                    <a href="<?= site_url('kasir/work-order/' . (int) $a['work_order_id']) ?>" class="btn btn-dark btn-sm"><?= esc($a['kode_work_order']) ?></a>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div id="modalWalkIn" class="modal-backdrop">
  <div class="modal-box">
    <div class="flex justify-between items-center mb-4">
      <h3 class="h3">Daftarkan Antrean Walk-In</h3>
      <button type="button" class="btn btn-ghost btn-sm" data-modal-close>✕</button>
    </div>
    <form action="<?= site_url('kasir/antrean') ?>" method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Pilih Kendaraan Pelanggan</label>
        <select name="kendaraan_id" class="form-control" required>
          <?php foreach ($kendaraan as $k): ?>
            <option value="<?= (int) $k['id'] ?>"><?= esc($k['nomor_polisi'] . ' — ' . $k['nama_pelanggan'] . ' (' . $k['merek'] . ' ' . $k['model'] . ')') ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn btn-primary w-full">Masukkan ke Antrean Walk-In</button>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

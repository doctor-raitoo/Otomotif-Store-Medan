<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('topbar_actions') ?>
  <button type="button" class="btn btn-primary" data-modal-open="modalBuatWo">+ Buat Work Order</button>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="filter-pills">
  <?php foreach (['SEMUA', 'MENUNGGU_PENUGASAN', 'MENUNGGU_PEMERIKSAAN', 'MENUNGGU_PERSETUJUAN', 'DALAM_PENGERJAAN', 'MENUNGGU_PEMERIKSAAN_AKHIR', 'SELESAI'] as $st): ?>
    <a href="<?= site_url('kasir/work-order?status=' . $st) ?>" class="pill <?= $status === $st ? 'active' : '' ?>"><?= esc($st) ?></a>
  <?php endforeach; ?>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Kode WO</th>
          <th>Jenis</th>
          <th>Pelanggan & Kendaraan</th>
          <th>Keluhan</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($workOrders as $wo): ?>
          <tr>
            <td class="fw-700"><?= esc($wo['kode_work_order']) ?></td>
            <td><span class="badge badge-outline"><?= esc($wo['jenis_pekerjaan']) ?></span></td>
            <td><?= esc($wo['nama_pelanggan']) ?><br><span class="text-muted" style="font-size:12px;"><?= esc($wo['nomor_polisi'] . ' · ' . $wo['merek'] . ' ' . $wo['model']) ?></span></td>
            <td><?= esc($wo['keluhan']) ?></td>
            <td><?= badge_status($wo['status']) ?></td>
            <td>
              <a href="<?= site_url('kasir/work-order/' . (int) $wo['id']) ?>" class="btn btn-dark btn-sm">Detail</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div id="modalBuatWo" class="modal-backdrop <?= ! empty($prefillAntrean) ? 'open' : '' ?>">
  <div class="modal-box">
    <div class="flex justify-between items-center mb-4">
      <h3 class="h3">Buat Work Order Baru</h3>
      <button type="button" class="btn btn-ghost btn-sm" data-modal-close>✕</button>
    </div>
    <form action="<?= site_url('kasir/work-order') ?>" method="post">
      <?= csrf_field() ?>
      <?php if (! empty($prefillAntrean)): ?>
        <input type="hidden" name="antrean_id" value="<?= (int) $prefillAntrean['id'] ?>">
        <input type="hidden" name="reservasi_id" value="<?= esc($prefillAntrean['reservasi_id'] ?? '') ?>">
        <input type="hidden" name="pelanggan_id" value="<?= (int) $prefillAntrean['pelanggan_id'] ?>">
        <input type="hidden" name="kendaraan_id" value="<?= (int) $prefillAntrean['kendaraan_id'] ?>">
        <input type="hidden" name="jenis_pekerjaan" value="<?= esc($prefillAntrean['jenis_antrean']) ?>">
        <div class="alert alert-success">
          Dari Antrean #<?= (int) $prefillAntrean['nomor_antrean'] ?> (<?= esc($prefillAntrean['nama_pelanggan'] . ' · ' . $prefillAntrean['nomor_polisi']) ?>)
        </div>
      <?php else: ?>
        <div class="form-group">
          <label class="form-label">Pilih Kendaraan Pelanggan</label>
          <select name="kendaraan_id" class="form-control" required>
            <?php foreach ($kendaraan as $k): ?>
              <option value="<?= (int) $k['id'] ?>"><?= esc($k['nomor_polisi'] . ' — ' . $k['nama_pelanggan'] . ' (' . $k['merek'] . ' ' . $k['model'] . ')') ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      <?php endif; ?>

      <div class="form-group">
        <label class="form-label">Keluhan Kendaraan</label>
        <textarea name="keluhan" class="form-control" required><?= esc($prefillAntrean['keluhan'] ?? '') ?></textarea>
      </div>

      <div class="form-group">
        <label class="form-label">Tugaskan Mekanik (Multi-select)</label>
        <?php foreach ($mekanik as $m): ?>
          <label class="flex items-center gap-2 mb-2" style="font-size:13px;">
            <input type="checkbox" name="mekanik_ids[]" value="<?= (int) $m['id'] ?>">
            <span><?= esc($m['nama'] . ' (' . ($m['spesialisasi'] ?: 'Umum') . ')') ?></span>
          </label>
        <?php endforeach; ?>
      </div>

      <button type="submit" class="btn btn-primary w-full">Simpan Work Order</button>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

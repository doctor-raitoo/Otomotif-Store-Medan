<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('topbar_actions') ?>
  <button type="button" class="btn btn-primary" data-modal-open="modalTambahKendaraan">+ Tambah Kendaraan</button>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bento-grid">
  <?php if (empty($kendaraan)): ?>
    <div class="card col-span-12 text-center">
      <p class="text-muted">Belum ada kendaraan terdaftar. Tambahkan kendaraan Anda untuk mulai membuat reservasi.</p>
    </div>
  <?php else: ?>
    <?php foreach ($kendaraan as $k): ?>
      <div class="card col-span-6">
        <div class="flex justify-between items-center mb-2">
          <span class="badge badge-dark"><?= esc($k['nomor_polisi']) ?></span>
          <span class="badge badge-outline"><?= esc($k['jenis_transmisi'] ?: 'Manual') ?></span>
        </div>
        <h3 class="h3"><?= esc($k['merek'] . ' ' . $k['model']) ?></h3>
        <p class="text-muted mt-1">Tahun <?= esc($k['tahun_produksi'] ?: '-') ?> · Warna <?= esc($k['warna'] ?: '-') ?></p>
        <div class="flex gap-2 mt-4">
          <button type="button" class="btn btn-outline btn-sm" data-modal-open="modalEdit<?= (int) $k['id'] ?>">Ubah</button>
          <a href="<?= site_url('pelanggan/riwayat-servis?kendaraan_id=' . (int) $k['id']) ?>" class="btn btn-ghost btn-sm">Riwayat Servis</a>
        </div>
      </div>

      <div id="modalEdit<?= (int) $k['id'] ?>" class="modal-backdrop">
        <div class="modal-box">
          <div class="flex justify-between items-center mb-4">
            <h3 class="h3">Ubah Kendaraan</h3>
            <button type="button" class="btn btn-ghost btn-sm" data-modal-close>✕</button>
          </div>
          <form action="<?= site_url('pelanggan/kendaraan/' . (int) $k['id'] . '/update') ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-group">
              <label class="form-label">Nomor Polisi</label>
              <input type="text" name="nomor_polisi" class="form-control" value="<?= esc($k['nomor_polisi']) ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label">Merek</label>
              <input type="text" name="merek" class="form-control" value="<?= esc($k['merek']) ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label">Model / Tipe</label>
              <input type="text" name="model" class="form-control" value="<?= esc($k['model']) ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label">Tahun Produksi</label>
              <input type="number" name="tahun_produksi" class="form-control" value="<?= esc($k['tahun_produksi']) ?>">
            </div>
            <div class="form-group">
              <label class="form-label">Warna</label>
              <input type="text" name="warna" class="form-control" value="<?= esc($k['warna']) ?>">
            </div>
            <div class="form-group">
              <label class="form-label">Jenis Transmisi</label>
              <select name="jenis_transmisi" class="form-control">
                <option value="Matic" <?= $k['jenis_transmisi'] === 'Matic' ? 'selected' : '' ?>>Matic</option>
                <option value="Manual" <?= $k['jenis_transmisi'] === 'Manual' ? 'selected' : '' ?>>Manual</option>
              </select>
            </div>
            <div class="flex gap-2 mt-4">
              <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
              <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
            </div>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<div id="modalTambahKendaraan" class="modal-backdrop">
  <div class="modal-box">
    <div class="flex justify-between items-center mb-4">
      <h3 class="h3">Tambah Kendaraan</h3>
      <button type="button" class="btn btn-ghost btn-sm" data-modal-close>✕</button>
    </div>
    <form action="<?= site_url('pelanggan/kendaraan') ?>" method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Nomor Polisi</label>
        <input type="text" name="nomor_polisi" class="form-control" placeholder="BK 1234 XY" required>
      </div>
      <div class="form-group">
        <label class="form-label">Merek</label>
        <input type="text" name="merek" class="form-control" placeholder="Honda / Toyota" required>
      </div>
      <div class="form-group">
        <label class="form-label">Model / Tipe</label>
        <input type="text" name="model" class="form-control" placeholder="Vario 150 / Avanza" required>
      </div>
      <div class="form-group">
        <label class="form-label">Tahun Produksi</label>
        <input type="number" name="tahun_produksi" class="form-control" placeholder="2022">
      </div>
      <div class="form-group">
        <label class="form-label">Warna</label>
        <input type="text" name="warna" class="form-control" placeholder="Hitam">
      </div>
      <div class="form-group">
        <label class="form-label">Jenis Transmisi</label>
        <select name="jenis_transmisi" class="form-control">
          <option value="Matic">Matic</option>
          <option value="Manual">Manual</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary w-full">Simpan Kendaraan</button>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

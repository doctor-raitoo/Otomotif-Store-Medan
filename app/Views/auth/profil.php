<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('content') ?>

<div class="bento-grid">
  <div class="card col-span-6">
    <h3 class="h3 mb-4">Informasi Akun</h3>
    <form action="<?= site_url('profil') ?>" method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" value="<?= esc(old('nama', $user['nama'] ?? '')) ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= esc(old('email', $user['email'] ?? '')) ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Nomor Telepon</label>
        <input type="text" name="nomor_telepon" class="form-control" value="<?= esc(old('nomor_telepon', $user['nomor_telepon'] ?? '')) ?>" required>
      </div>
      <?php if ((int) ($user['peran_id'] ?? 0) === 1): ?>
        <div class="form-group">
          <label class="form-label">Alamat</label>
          <textarea name="alamat" class="form-control"><?= esc(old('alamat', $user['alamat'] ?? '')) ?></textarea>
        </div>
      <?php endif; ?>
      <div class="form-group">
        <label class="form-label">Kata Sandi Baru (opsional)</label>
        <input type="password" name="kata_sandi" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
      </div>
      <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
  </div>

  <div class="card card-dark col-span-6">
    <div class="label-xs" style="color: var(--color-gray-400);">IDENTITAS SISTEM</div>
    <h3 class="h3 mt-2 mb-4"><?= esc($user['nama'] ?? '') ?></h3>
    <p style="color: var(--color-gray-300);">Peran: <strong><?= esc(role_label((int) ($user['peran_id'] ?? 0))) ?></strong></p>
    <?php if (! empty($user['kode_pelanggan'])): ?>
      <p class="mt-2" style="color: var(--color-gray-300);">Kode Pelanggan: <strong><?= esc($user['kode_pelanggan']) ?></strong></p>
    <?php endif; ?>
    <?php if (! empty($user['kode_karyawan'])): ?>
      <p class="mt-2" style="color: var(--color-gray-300);">Kode Karyawan: <strong><?= esc($user['kode_karyawan']) ?></strong></p>
      <p class="mt-2" style="color: var(--color-gray-300);">Spesialisasi: <strong><?= esc($user['spesialisasi'] ?: '-') ?></strong></p>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>

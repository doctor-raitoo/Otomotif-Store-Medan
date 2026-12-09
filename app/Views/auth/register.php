<?= $this->extend('layouts/auth_layout') ?>
<?= $this->section('content') ?>

<h2 class="h2 mb-2">Buat Akun Pelanggan</h2>
<p class="text-muted mb-6">Daftar untuk reservasi online dan memantau servis kendaraan Anda.</p>

<form action="<?= site_url('register') ?>" method="post">
  <?= csrf_field() ?>
  <div class="form-group">
    <label class="form-label" for="nama">Nama Lengkap</label>
    <input type="text" id="nama" name="nama" class="form-control" value="<?= old('nama') ?>" placeholder="Budi Santoso" required>
  </div>
  <div class="form-group">
    <label class="form-label" for="email">Email</label>
    <input type="email" id="email" name="email" class="form-control" value="<?= old('email') ?>" placeholder="nama@email.com" required>
  </div>
  <div class="form-group">
    <label class="form-label" for="nomor_telepon">Nomor Telepon</label>
    <input type="text" id="nomor_telepon" name="nomor_telepon" class="form-control" value="<?= old('nomor_telepon') ?>" placeholder="0812xxxxxxxx" required>
  </div>
  <div class="form-group">
    <label class="form-label" for="alamat">Alamat</label>
    <input type="text" id="alamat" name="alamat" class="form-control" value="<?= old('alamat') ?>" placeholder="Jl. Setia Budi, Medan">
  </div>
  <div class="form-group">
    <label class="form-label" for="kata_sandi">Kata Sandi</label>
    <input type="password" id="kata_sandi" name="kata_sandi" class="form-control" placeholder="Minimal 6 karakter" required>
  </div>
  <div class="form-group">
    <label class="form-label" for="konfirmasi_sandi">Konfirmasi Kata Sandi</label>
    <input type="password" id="konfirmasi_sandi" name="konfirmasi_sandi" class="form-control" placeholder="Ulangi kata sandi" required>
  </div>
  <button type="submit" class="btn btn-primary btn-lg w-full mt-2">Buat Akun</button>
</form>

<p class="text-center text-muted mt-4" style="font-size: 13px;">
  Sudah punya akun? <a href="<?= site_url('login') ?>" class="text-red fw-600">Masuk</a>
</p>

<?= $this->endSection() ?>

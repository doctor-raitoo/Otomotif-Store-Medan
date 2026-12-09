<?= $this->extend('layouts/auth_layout') ?>
<?= $this->section('content') ?>

<h2 class="h2 mb-2">Masuk</h2>
<p class="text-muted mb-6">Gunakan akun yang telah terdaftar untuk melanjutkan.</p>

<form action="<?= site_url('login') ?>" method="post">
  <?= csrf_field() ?>
  <div class="form-group">
    <label class="form-label" for="email">Email</label>
    <input type="email" id="email" name="email" class="form-control" value="<?= old('email') ?>" placeholder="nama@email.com" required>
  </div>

  <div class="form-group">
    <div class="flex justify-between items-center mb-2">
      <label class="form-label" style="margin-bottom:0;" for="kata_sandi">Kata Sandi</label>
      <a href="<?= site_url('lupa-kata-sandi') ?>" class="text-red" style="font-size: 12px; font-weight: 600;">Lupa kata sandi?</a>
    </div>
    <input type="password" id="kata_sandi" name="kata_sandi" class="form-control" placeholder="Masukkan kata sandi" required>
  </div>

  <button type="submit" class="btn btn-primary btn-lg w-full mt-2">Masuk</button>
</form>

<div style="border-top: 1px solid var(--color-gray-200); margin: 20px 0;"></div>

<a href="<?= site_url('register') ?>" class="btn btn-outline btn-lg w-full">Daftar sebagai pelanggan baru</a>

<div class="mt-4 text-muted" style="font-size: 12px;">
  Akun Pemilik, Mekanik, dan Kasir/Admin dibuat oleh Kasir/Admin melalui panel internal.
</div>

<?= $this->endSection() ?>

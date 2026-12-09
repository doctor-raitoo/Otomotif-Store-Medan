<?= $this->extend('layouts/auth_layout') ?>
<?= $this->section('content') ?>

<h2 class="h2 mb-2">Lupa Kata Sandi</h2>
<p class="text-muted mb-6">Masukkan email akun Anda untuk membuat tautan pemulihan kata sandi.</p>

<form action="<?= site_url('lupa-kata-sandi') ?>" method="post">
  <?= csrf_field() ?>
  <div class="form-group">
    <label class="form-label" for="email">Email Terdaftar</label>
    <input type="email" id="email" name="email" class="form-control" placeholder="nama@email.com" required>
  </div>
  <button type="submit" class="btn btn-primary btn-lg w-full mt-2">Kirim Tautan Reset</button>
</form>

<p class="text-center mt-4" style="font-size: 13px;">
  <a href="<?= site_url('login') ?>" class="text-muted fw-600">Kembali ke halaman masuk</a>
</p>

<?= $this->endSection() ?>

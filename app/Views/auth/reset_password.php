<?= $this->extend('layouts/auth_layout') ?>
<?= $this->section('content') ?>

<h2 class="h2 mb-2">Atur Ulang Kata Sandi</h2>
<p class="text-muted mb-6">Buat kata sandi baru untuk akun <strong><?= esc($email) ?></strong>.</p>

<form action="<?= site_url('reset-kata-sandi') ?>" method="post">
  <?= csrf_field() ?>
  <input type="hidden" name="token" value="<?= esc($token) ?>">
  <div class="form-group">
    <label class="form-label" for="kata_sandi">Kata Sandi Baru</label>
    <input type="password" id="kata_sandi" name="kata_sandi" class="form-control" required>
  </div>
  <div class="form-group">
    <label class="form-label" for="konfirmasi_sandi">Konfirmasi Kata Sandi</label>
    <input type="password" id="konfirmasi_sandi" name="konfirmasi_sandi" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-primary btn-lg w-full mt-2">Simpan Kata Sandi</button>
</form>

<?= $this->endSection() ?>

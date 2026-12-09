<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('topbar_actions') ?>
  <button type="button" class="btn btn-primary" data-modal-open="modalAkunInternal">+ Buat Akun Internal</button>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card">
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Nama</th>
          <th>Peran</th>
          <th>Email / Telepon</th>
          <th>Spesialisasi</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td class="fw-600"><?= esc($u['kode_karyawan'] ?: '-') ?></td>
            <td><?= esc($u['nama']) ?></td>
            <td><span class="badge badge-dark"><?= esc($u['nama_peran']) ?></span></td>
            <td><?= esc($u['email']) ?><br><span class="text-muted" style="font-size:12px;"><?= esc($u['nomor_telepon']) ?></span></td>
            <td><?= esc($u['spesialisasi'] ?: '-') ?></td>
            <td><?= (int) $u['status_aktif'] === 1 ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-red">Nonaktif</span>' ?></td>
            <td>
              <form action="<?= site_url('kasir/akun-internal/' . (int) $u['id'] . '/toggle') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="status_aktif" value="<?= (int) $u['status_aktif'] === 1 ? '0' : '1' ?>">
                <button type="submit" class="btn btn-outline btn-sm">
                  <?= (int) $u['status_aktif'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div id="modalAkunInternal" class="modal-backdrop">
  <div class="modal-box">
    <div class="flex justify-between items-center mb-4">
      <h3 class="h3">Buat Akun Internal</h3>
      <button type="button" class="btn btn-ghost btn-sm" data-modal-close>✕</button>
    </div>
    <form action="<?= site_url('kasir/akun-internal') ?>" method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Peran</label>
        <select name="peran_id" class="form-control" required>
          <option value="3">Mekanik</option>
          <option value="4">Kasir/Admin</option>
          <option value="2">Pemilik</option>
        </select>
      </div>
      <div class="form-group"><label class="form-label">Nama Lengkap</label><input type="text" name="nama" class="form-control" required></div>
      <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
      <div class="form-group"><label class="form-label">Nomor Telepon</label><input type="text" name="nomor_telepon" class="form-control" required></div>
      <div class="form-group"><label class="form-label">Spesialisasi</label><input type="text" name="spesialisasi" class="form-control" placeholder="Contoh: Mesin & CVT"></div>
      <div class="form-group"><label class="form-label">Kata Sandi</label><input type="password" name="kata_sandi" class="form-control" required></div>
      <button type="submit" class="btn btn-primary w-full">Simpan Akun</button>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('topbar_actions') ?>
  <button type="button" class="btn btn-primary" data-modal-open="modalPelangganBaru">+ Tambah Pelanggan</button>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card mb-4">
  <form method="get" action="<?= site_url('kasir/pelanggan') ?>" class="flex gap-2">
    <input type="text" name="q" class="form-control" placeholder="Cari nama, telepon, atau kode pelanggan..." value="<?= esc($search) ?>">
    <button type="submit" class="btn btn-dark">Cari</button>
  </form>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Nama</th>
          <th>Telepon / Email</th>
          <th>Kendaraan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($pelanggan as $pl): ?>
          <tr>
            <td class="fw-600"><?= esc($pl['kode_pelanggan']) ?></td>
            <td><?= esc($pl['nama']) ?></td>
            <td><?= esc($pl['nomor_telepon']) ?><br><span class="text-muted" style="font-size:12px;"><?= esc($pl['email']) ?></span></td>
            <td>
              <?php foreach ($kendaraanByPelanggan[$pl['id']] ?? [] as $k): ?>
                <span class="badge badge-outline"><?= esc($k['nomor_polisi'] . ' · ' . $k['merek'] . ' ' . $k['model']) ?></span>
              <?php endforeach; ?>
            </td>
            <td>
              <button type="button" class="btn btn-outline btn-sm" data-modal-open="modalKendaraan<?= (int) $pl['id'] ?>">+ Kendaraan</button>
            </td>
          </tr>

          <div id="modalKendaraan<?= (int) $pl['id'] ?>" class="modal-backdrop">
            <div class="modal-box">
              <div class="flex justify-between items-center mb-4">
                <h3 class="h3">Tambah Kendaraan: <?= esc($pl['nama']) ?></h3>
                <button type="button" class="btn btn-ghost btn-sm" data-modal-close>✕</button>
              </div>
              <form action="<?= site_url('kasir/pelanggan/' . (int) $pl['id'] . '/kendaraan') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group"><label class="form-label">Nomor Polisi</label><input type="text" name="nomor_polisi" class="form-control" required></div>
                <div class="form-group"><label class="form-label">Merek</label><input type="text" name="merek" class="form-control" required></div>
                <div class="form-group"><label class="form-label">Model</label><input type="text" name="model" class="form-control" required></div>
                <div class="form-group"><label class="form-label">Transmisi</label>
                  <select name="jenis_transmisi" class="form-control"><option value="Matic">Matic</option><option value="Manual">Manual</option></select>
                </div>
                <button type="submit" class="btn btn-primary w-full">Simpan</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div id="modalPelangganBaru" class="modal-backdrop">
  <div class="modal-box">
    <div class="flex justify-between items-center mb-4">
      <h3 class="h3">Tambah Pelanggan Baru</h3>
      <button type="button" class="btn btn-ghost btn-sm" data-modal-close>✕</button>
    </div>
    <form action="<?= site_url('kasir/pelanggan') ?>" method="post">
      <?= csrf_field() ?>
      <div class="form-group"><label class="form-label">Nama Lengkap</label><input type="text" name="nama" class="form-control" required></div>
      <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
      <div class="form-group"><label class="form-label">Nomor Telepon</label><input type="text" name="nomor_telepon" class="form-control" required></div>
      <div class="form-group"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control"></textarea></div>
      <button type="submit" class="btn btn-primary w-full">Simpan Pelanggan</button>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

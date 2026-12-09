<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('topbar_actions') ?>
  <button type="button" class="btn btn-primary" data-modal-open="modalSlotBaru">+ Tambah Slot</button>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card">
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Jam Slot</th>
          <th>Terisi</th>
          <th>Kapasitas</th>
          <th>Ubah Kapasitas</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($slots as $s): ?>
          <tr>
            <td class="fw-600"><?= esc(format_tanggal_id($s['tanggal'])) ?></td>
            <td><?= esc(substr($s['waktu_mulai'], 0, 5) . ' - ' . substr($s['waktu_selesai'], 0, 5)) ?></td>
            <td><span class="badge badge-dark"><?= (int) $s['terisi'] ?> aktif</span></td>
            <td><?= (int) $s['kapasitas'] ?> kendaraan</td>
            <td>
              <form action="<?= site_url('kasir/slot-reservasi/' . (int) $s['id'] . '/kapasitas') ?>" method="post" class="flex gap-2 items-center">
                <?= csrf_field() ?>
                <input type="number" name="kapasitas" class="form-control" style="max-width: 90px;" value="<?= (int) $s['kapasitas'] ?>" min="0" required>
                <button type="submit" class="btn btn-outline btn-sm">Simpan</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div id="modalSlotBaru" class="modal-backdrop">
  <div class="modal-box">
    <div class="flex justify-between items-center mb-4">
      <h3 class="h3">Tambah Slot Waktu</h3>
      <button type="button" class="btn btn-ghost btn-sm" data-modal-close>✕</button>
    </div>
    <form action="<?= site_url('kasir/slot-reservasi') ?>" method="post">
      <?= csrf_field() ?>
      <div class="form-group"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
      <div class="form-group"><label class="form-label">Waktu Mulai</label><input type="time" name="waktu_mulai" class="form-control" required></div>
      <div class="form-group"><label class="form-label">Waktu Selesai</label><input type="time" name="waktu_selesai" class="form-control" required></div>
      <div class="form-group"><label class="form-label">Kapasitas</label><input type="number" name="kapasitas" class="form-control" value="4" min="1" required></div>
      <button type="submit" class="btn btn-primary w-full">Simpan Slot</button>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

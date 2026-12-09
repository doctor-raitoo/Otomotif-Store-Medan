<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('content') ?>

<div class="bento-grid">
  <div class="card col-span-7">
    <h3 class="h3 mb-4">Ajukan Reservasi Baru</h3>
    <form method="get" action="<?= site_url('pelanggan/reservasi') ?>" class="flex gap-2 items-center mb-4">
      <label class="form-label" style="margin-bottom:0;">Tanggal:</label>
      <input type="date" name="tanggal" class="form-control" style="max-width: 200px;" value="<?= esc($tanggal) ?>" min="<?= date('Y-m-d') ?>">
      <button type="submit" class="btn btn-outline btn-sm">Cek Slot</button>
    </form>

    <form action="<?= site_url('pelanggan/reservasi') ?>" method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">1. Pilih Kendaraan</label>
        <?php if (empty($kendaraan)): ?>
          <p class="text-red">Anda belum memiliki kendaraan. <a href="<?= site_url('pelanggan/kendaraan') ?>" class="fw-700">Tambah kendaraan dulu</a>.</p>
        <?php else: ?>
          <select name="kendaraan_id" class="form-control" required>
            <?php foreach ($kendaraan as $k): ?>
              <option value="<?= (int) $k['id'] ?>"><?= esc($k['nomor_polisi'] . ' — ' . $k['merek'] . ' ' . $k['model']) ?></option>
            <?php endforeach; ?>
          </select>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label class="form-label">2. Pilih Slot Waktu (<?= esc(format_tanggal_id($tanggal)) ?>)</label>
        <div class="bento-grid">
          <?php if (empty($slots)): ?>
            <div class="col-span-12 text-muted">Tidak ada slot aktif pada tanggal ini.</div>
          <?php else: ?>
            <?php foreach ($slots as $s):
              $sisa = max(0, (int) $s['kapasitas'] - (int) $s['terisi']);
              $penuh = $sisa <= 0;
            ?>
              <label class="col-span-4 card" style="padding: 12px; cursor: <?= $penuh ? 'not-allowed' : 'pointer' ?>; opacity: <?= $penuh ? '0.5' : '1' ?>;">
                <input type="radio" name="slot_reservasi_id" value="<?= (int) $s['id'] ?>" <?= $penuh ? 'disabled' : 'required' ?>>
                <span class="fw-700"><?= esc(substr($s['waktu_mulai'], 0, 5) . ' - ' . substr($s['waktu_selesai'], 0, 5)) ?></span>
                <div class="mt-1" style="font-size: 11px; color: <?= $penuh ? 'var(--color-red)' : 'var(--color-success-text)' ?>;">
                  <?= $penuh ? 'Penuh' : "Sisa {$sisa} dari {$s['kapasitas']}" ?>
                </div>
              </label>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">3. Keluhan / Kebutuhan Servis</label>
        <textarea name="keluhan" class="form-control" placeholder="Contoh: Ganti oli, rem depan berdecit, servis berkala..." required><?= old('keluhan') ?></textarea>
      </div>

      <button type="submit" class="btn btn-primary" <?= empty($kendaraan) ? 'disabled' : '' ?>>Ajukan Reservasi</button>
    </form>
  </div>

  <div class="card card-dark col-span-5">
    <div class="label-xs" style="color: var(--color-gray-400);">KETENTUAN RESERVASI</div>
    <h3 class="h3 mt-2 mb-3">Prioritas Antrean Bengkel</h3>
    <p style="color: var(--color-gray-300); font-size: 13px;">
      Pelanggan dengan reservasi terkonfirmasi mendapat prioritas antrean di atas pelanggan walk-in. Anda dapat menjadwalkan ulang atau membatalkan reservasi sebelum diproses.
    </p>
  </div>

  <div class="card col-span-12">
    <h3 class="h3 mb-4">Daftar Reservasi Saya</h3>
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Tanggal & Jam</th>
            <th>Kendaraan</th>
            <th>Keluhan</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($reservasi)): ?>
            <tr><td colspan="6" class="text-center text-muted">Belum ada riwayat reservasi.</td></tr>
          <?php else: ?>
            <?php foreach ($reservasi as $r): ?>
              <tr>
                <td class="fw-600"><?= esc($r['kode_reservasi']) ?></td>
                <td><?= esc(format_tanggal_id($r['tanggal'])) ?> · <?= esc(substr($r['waktu_mulai'], 0, 5)) ?></td>
                <td><?= esc($r['nomor_polisi'] . ' (' . $r['merek'] . ' ' . $r['model'] . ')') ?></td>
                <td><?= esc($r['keluhan']) ?></td>
                <td><?= badge_status($r['status']) ?></td>
                <td>
                  <?php if (in_array($r['status'], ['MENUNGGU_KONFIRMASI', 'DIKONFIRMASI'], true)): ?>
                    <div class="flex gap-2">
                      <button type="button" class="btn btn-outline btn-sm" data-modal-open="modalReschedule<?= (int) $r['id'] ?>">Ubah Jadwal</button>
                      <form action="<?= site_url('pelanggan/reservasi/' . (int) $r['id'] . '/batal') ?>" method="post" onsubmit="return confirm('Batalkan reservasi ini?');">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-ghost btn-sm text-red">Batalkan</button>
                      </form>
                    </div>
                  <?php else: ?>
                    <span class="text-muted">-</span>
                  <?php endif; ?>
                </td>
              </tr>

              <?php if (in_array($r['status'], ['MENUNGGU_KONFIRMASI', 'DIKONFIRMASI'], true)): ?>
                <div id="modalReschedule<?= (int) $r['id'] ?>" class="modal-backdrop">
                  <div class="modal-box">
                    <div class="flex justify-between items-center mb-4">
                      <h3 class="h3">Ubah Jadwal <?= esc($r['kode_reservasi']) ?></h3>
                      <button type="button" class="btn btn-ghost btn-sm" data-modal-close>✕</button>
                    </div>
                    <form action="<?= site_url('pelanggan/reservasi/' . (int) $r['id'] . '/reschedule') ?>" method="post">
                      <?= csrf_field() ?>
                      <div class="form-group">
                        <label class="form-label">Pilih Slot Pengganti (<?= esc(format_tanggal_id($tanggal)) ?>)</label>
                        <select name="slot_reservasi_id" class="form-control" required>
                          <?php foreach ($slots as $s):
                            $sisa = max(0, (int) $s['kapasitas'] - (int) $s['terisi']);
                            if ($sisa > 0 && (int) $s['id'] !== (int) $r['slot_reservasi_id']):
                          ?>
                            <option value="<?= (int) $s['id'] ?>"><?= esc(substr($s['waktu_mulai'], 0, 5) . ' - ' . substr($s['waktu_selesai'], 0, 5) . " (Sisa {$sisa})") ?></option>
                          <?php endif; endforeach; ?>
                        </select>
                      </div>
                      <button type="submit" class="btn btn-primary">Simpan Jadwal Baru</button>
                    </form>
                  </div>
                </div>
              <?php endif; ?>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

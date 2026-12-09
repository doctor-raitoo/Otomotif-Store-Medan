<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('topbar_actions') ?>
  <span class="mr-2"><?= badge_status($wo['status']) ?></span>
  <?php if (in_array($wo['status'], ['DALAM_PENGERJAAN', 'SIAP_DIKERJAKAN'], true)): ?>
    <form action="<?= site_url('mekanik/work-order/' . (int) $wo['id'] . '/selesai-pengerjaan') ?>" method="post">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-primary">Tandai Selesai Pengerjaan</button>
    </form>
  <?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card mb-4">
  <div class="flex justify-between items-center flex-wrap gap-3">
    <div>
      <div class="label-xs">KELUHAN PELANGGAN</div>
      <p class="fw-600 mt-1"><?= esc($wo['keluhan']) ?></p>
    </div>
    <div>
      <div class="label-xs">RIWAYAT SERVIS KENDARAAN</div>
      <p class="text-muted mt-1"><?= count($riwayatKendaraan) ?> servis selesai sebelumnya</p>
    </div>
  </div>
</div>

<div class="card" data-tab-group>
  <div class="tabs">
    <button type="button" class="tab-btn active" data-tab-target="tabPemeriksaan">1. Pemeriksaan</button>
    <button type="button" class="tab-btn" data-tab-target="tabTindakan">2. Tindakan Servis</button>
    <button type="button" class="tab-btn" data-tab-target="tabKerusakan">3. Kerusakan Tambahan</button>
    <button type="button" class="tab-btn" data-tab-target="tabSukuCadang">4. Suku Cadang</button>
  </div>

  <!-- TAB 1: PEMERIKSAAN -->
  <div id="tabPemeriksaan" class="tab-pane active">
    <form action="<?= site_url('mekanik/work-order/' . (int) $wo['id'] . '/pemeriksaan') ?>" method="post" class="mb-6">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Hasil Pemeriksaan Kendaraan</label>
        <textarea name="hasil_pemeriksaan" class="form-control" placeholder="Catat kondisi mesin, rem, oli, kelistrikan..." required></textarea>
      </div>
      <div class="form-group">
        <label class="form-label">Rekomendasi Perbaikan</label>
        <textarea name="rekomendasi" class="form-control" placeholder="Contoh: Ganti oli mesin, kampas rem depan..."></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Simpan Hasil Pemeriksaan</button>
    </form>

    <h4 class="fw-700 mb-2">Catatan Pemeriksaan</h4>
    <?php foreach ($pemeriksaan as $p): ?>
      <div class="alert alert-warning">
        <strong><?= esc($p['nama_mekanik']) ?></strong> · <?= esc(format_tanggal_id($p['tanggal_pemeriksaan'], true)) ?><br>
        <?= esc($p['hasil_pemeriksaan']) ?>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- TAB 2: TINDAKAN SERVIS (HARD GUARD BR-04) -->
  <div id="tabTindakan" class="tab-pane">
    <?php if (! $estimasiApproved): ?>
      <div class="alert alert-error">
        <strong>Tindakan Servis Terkunci (BR-04):</strong> Pelanggan belum menyetujui estimasi biaya awal. Anda hanya dapat mencatat hasil pemeriksaan hingga estimasi disetujui.
      </div>
    <?php else: ?>
      <form action="<?= site_url('mekanik/work-order/' . (int) $wo['id'] . '/tindakan') ?>" method="post" class="mb-6">
        <?= csrf_field() ?>
        <div class="form-group">
          <label class="form-label">Deskripsi Tindakan Perbaikan</label>
          <textarea name="deskripsi_tindakan" class="form-control" required></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Hasil Tindakan</label>
          <input type="text" name="hasil_tindakan" class="form-control" placeholder="Contoh: Selesai, tarikan mesin normal">
        </div>
        <button type="submit" class="btn btn-primary">Tambah Tindakan Servis</button>
      </form>
    <?php endif; ?>

    <?php foreach ($tindakan as $t): ?>
      <div class="alert alert-success">
        <strong><?= esc(format_tanggal_id($t['tanggal_tindakan'], true)) ?></strong> — <?= esc($t['deskripsi_tindakan']) ?>
        <?php if ($t['hasil_tindakan']): ?><br><span class="text-muted">Hasil: <?= esc($t['hasil_tindakan']) ?></span><?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- TAB 3: KERUSAKAN TAMBAHAN -->
  <div id="tabKerusakan" class="tab-pane">
    <form action="<?= site_url('mekanik/work-order/' . (int) $wo['id'] . '/kerusakan-tambahan') ?>" method="post" class="mb-6">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Temuan Kerusakan Tambahan</label>
        <textarea name="deskripsi_kerusakan" class="form-control" placeholder="Contoh: Roller CVT aus, bunyi kasar..." required></textarea>
      </div>
      <div class="form-group">
        <label class="form-label">Rekomendasi Perbaikan</label>
        <textarea name="rekomendasi_perbaikan" class="form-control" placeholder="Contoh: Ganti roller CVT set..." required></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Ajukan ke Kasir/Admin</button>
    </form>

    <?php foreach ($kerusakan as $kt): ?>
      <div class="alert alert-warning">
        <?= esc($kt['deskripsi_kerusakan']) ?> — Saran: <?= esc($kt['rekomendasi_perbaikan']) ?> <?= badge_status($kt['status_persetujuan']) ?>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- TAB 4: SUKU CADANG (2 TAHAP BR-05) -->
  <div id="tabSukuCadang" class="tab-pane">
    <form action="<?= site_url('mekanik/permintaan-barang') ?>" method="post" class="mb-6">
      <?= csrf_field() ?>
      <input type="hidden" name="work_order_id" value="<?= (int) $wo['id'] ?>">
      <div class="bento-grid">
        <div class="col-span-6">
          <label class="form-label">Suku Cadang</label>
          <select name="barang_id[]" class="form-control" required>
            <?php foreach ($barangList as $b):
              $bebas = max(0, (int) $b['stok_saat_ini'] - (int) $b['stok_dialokasikan']);
            ?>
              <option value="<?= (int) $b['id'] ?>"><?= esc($b['kode_barang'] . ' · ' . $b['nama_barang'] . " (Tersedia: {$bebas})") ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-span-3">
          <label class="form-label">Jumlah Diminta</label>
          <input type="number" name="jumlah[]" class="form-control" value="1" min="1" required>
        </div>
        <div class="col-span-3 flex items-center" style="padding-top: 22px;">
          <button type="submit" class="btn btn-primary w-full">Ajukan Permintaan</button>
        </div>
      </div>
    </form>

    <?php foreach ($permintaanBarang as $pb): ?>
      <div class="card mb-3" style="background: var(--color-gray-50);">
        <div class="flex justify-between items-center mb-3">
          <strong><?= esc($pb['kode_permintaan']) ?></strong>
          <?= badge_status($pb['status']) ?>
        </div>
        <table class="table">
          <thead>
            <tr><th>Barang</th><th>Diminta</th><th>Diambil</th><th>Digunakan</th><th>Dikembalikan</th><th>Aksi</th></tr>
          </thead>
          <tbody>
            <?php foreach ($pb['items'] as $it): ?>
              <tr>
                <td><?= esc($it['nama_barang']) ?></td>
                <td><?= (int) $it['jumlah_diminta'] ?></td>
                <td><?= (int) $it['jumlah_diambil'] ?></td>
                <td><?= (int) $it['jumlah_digunakan'] ?></td>
                <td><?= (int) $it['jumlah_dikembalikan'] ?></td>
                <td>
                  <div class="flex gap-2">
                    <?php if ((int) $it['jumlah_diambil'] < (int) $it['jumlah_diminta']): ?>
                      <form action="<?= site_url('mekanik/permintaan-barang/' . (int) $pb['id'] . '/ambil') ?>" method="post" class="flex gap-1">
                        <?= csrf_field() ?>
                        <input type="hidden" name="detail_id" value="<?= (int) $it['id'] ?>">
                        <input type="number" name="jumlah" class="form-control" style="width:70px;" value="<?= (int) $it['jumlah_diminta'] - (int) $it['jumlah_diambil'] ?>" min="1">
                        <button type="submit" class="btn btn-dark btn-sm">Ambil</button>
                      </form>
                    <?php endif; ?>
                    <?php if ((int) $it['jumlah_diambil'] > ((int) $it['jumlah_digunakan'] + (int) $it['jumlah_dikembalikan'])):
                      $sisaAlokasi = (int) $it['jumlah_diambil'] - (int) $it['jumlah_digunakan'] - (int) $it['jumlah_dikembalikan'];
                    ?>
                      <form action="<?= site_url('mekanik/permintaan-barang/' . (int) $pb['id'] . '/pakai') ?>" method="post" class="flex gap-1">
                        <?= csrf_field() ?>
                        <input type="hidden" name="detail_id" value="<?= (int) $it['id'] ?>">
                        <input type="number" name="jumlah" class="form-control" style="width:70px;" value="<?= $sisaAlokasi ?>" min="1" max="<?= $sisaAlokasi ?>">
                        <button type="submit" class="btn btn-primary btn-sm">Pakai Aktual</button>
                      </form>
                      <form action="<?= site_url('mekanik/permintaan-barang/' . (int) $pb['id'] . '/kembali') ?>" method="post" class="flex gap-1">
                        <?= csrf_field() ?>
                        <input type="hidden" name="detail_id" value="<?= (int) $it['id'] ?>">
                        <input type="number" name="jumlah" class="form-control" style="width:70px;" value="<?= $sisaAlokasi ?>" min="1" max="<?= $sisaAlokasi ?>">
                        <button type="submit" class="btn btn-outline btn-sm">Kembalikan</button>
                      </form>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endforeach; ?>
    <p class="text-muted" style="font-size: 12px;">Catatan (BR-05): Pengambilan hanya mengalokasikan stok. Stok fisik berkurang saat pemakaian aktual dikonfirmasi, dan pengembalian diverifikasi Kasir/Admin.</p>
  </div>
</div>
<?= $this->endSection() ?>

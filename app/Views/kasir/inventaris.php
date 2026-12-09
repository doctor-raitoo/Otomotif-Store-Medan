<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('topbar_actions') ?>
  <a href="<?= site_url('kasir/stok/riwayat') ?>" class="btn btn-outline">Riwayat Pergerakan Stok</a>
  <button type="button" class="btn btn-dark" data-modal-open="modalPenyesuaian">Penyesuaian Stok</button>
  <button type="button" class="btn btn-primary" data-modal-open="modalTambahBarang">+ Tambah Barang</button>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="filter-pills">
  <?php foreach (['SEMUA', 'SUKU_CADANG', 'AKSESORIS'] as $j): ?>
    <a href="<?= site_url('kasir/inventaris?jenis=' . $j) ?>" class="pill <?= $jenis === $j ? 'active' : '' ?>"><?= esc($j) ?></a>
  <?php endforeach; ?>
</div>

<?php if (! empty($pengembalian)): ?>
  <div class="card mb-4" style="border-color: var(--color-red);">
    <h3 class="h3 text-red mb-3">Verifikasi Pengembalian Suku Cadang Mekanik</h3>
    <?php foreach ($pengembalian as $pb): ?>
      <div class="flex justify-between items-center mb-2" style="padding: 10px; background: var(--color-red-tint); border-radius: 8px;">
        <div>
          <strong><?= esc($pb['kode_permintaan']) ?></strong> (<?= esc($pb['kode_work_order'] . ' · ' . $pb['nama_mekanik']) ?>)
          <?php foreach ($pb['items'] as $it): ?>
            <div style="font-size:12px;">• <?= esc($it['nama_barang']) ?>: dikembalikan <strong><?= (int) $it['jumlah_dikembalikan'] ?></strong></div>
          <?php endforeach; ?>
        </div>
        <form action="<?= site_url('kasir/stok/verifikasi-kembali/' . (int) $pb['id']) ?>" method="post">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-primary btn-sm">Verifikasi Pengembalian</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="card">
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Nama Barang</th>
          <th>Jenis</th>
          <th class="text-right">Harga Jual</th>
          <th class="text-right">Stok Fisik</th>
          <th class="text-right">Dialokasikan</th>
          <th class="text-right">Tersedia Bebas</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($barang as $b):
          $bebas = (int) $b['stok_saat_ini'] - (int) $b['stok_dialokasikan'];
          $statusStok = (int) $b['stok_saat_ini'] <= 0 ? 'HABIS' : ((int) $b['stok_saat_ini'] <= (int) $b['stok_minimum'] ? 'MENIPIS' : 'AMAN');
        ?>
          <tr>
            <td class="fw-600"><?= esc($b['kode_barang']) ?></td>
            <td>
              <?= esc($b['nama_barang']) ?>
              <?php if (empty($b['status_aktif'])): ?>
                <span class="badge badge-outline" style="font-size:10px; margin-left:4px;">Nonaktif</span>
              <?php endif; ?>
              <br><span class="text-muted" style="font-size:12px;"><?= esc($b['nama_kategori']) ?></span>
            </td>
            <td><span class="badge badge-outline"><?= esc($b['jenis_barang']) ?></span></td>
            <td class="text-right"><?= format_rupiah($b['harga_jual']) ?></td>
            <td class="text-right fw-700"><?= (int) $b['stok_saat_ini'] ?></td>
            <td class="text-right"><?= (int) $b['stok_dialokasikan'] ?></td>
            <td class="text-right fw-600"><?= $bebas ?></td>
            <td><?= badge_status($statusStok) ?></td>
            <td>
              <button
                type="button"
                class="btn btn-outline btn-sm btn-edit-barang"
                data-id="<?= (int) $b['id'] ?>"
                data-kategori-id="<?= (int) $b['kategori_barang_id'] ?>"
                data-kode="<?= esc($b['kode_barang'], 'attr') ?>"
                data-nama="<?= esc($b['nama_barang'], 'attr') ?>"
                data-jenis="<?= esc($b['jenis_barang'], 'attr') ?>"
                data-merek="<?= esc($b['merek'] ?? '', 'attr') ?>"
                data-deskripsi="<?= esc($b['deskripsi'] ?? '', 'attr') ?>"
                data-harga-beli="<?= esc((string) $b['harga_beli'], 'attr') ?>"
                data-harga-jual="<?= esc((string) $b['harga_jual'], 'attr') ?>"
                data-stok-minimum="<?= (int) $b['stok_minimum'] ?>"
                data-status-aktif="<?= (int) $b['status_aktif'] ?>"
                data-tampil-katalog="<?= (int) $b['tampil_di_katalog'] ?>"
              >Edit</button>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div id="modalTambahBarang" class="modal-backdrop">
  <div class="modal-box">
    <div class="flex justify-between items-center mb-4">
      <h3 class="h3">Tambah Barang Baru</h3>
      <button type="button" class="btn btn-ghost btn-sm" data-modal-close>✕</button>
    </div>
    <form action="<?= site_url('kasir/inventaris') ?>" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Kategori</label>
        <select name="kategori_barang_id" class="form-control" required>
          <?php foreach ($kategori as $k): ?>
            <option value="<?= (int) $k['id'] ?>"><?= esc($k['nama_kategori']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label class="form-label">Kode Barang</label><input type="text" name="kode_barang" class="form-control" required></div>
      <div class="form-group"><label class="form-label">Nama Barang</label><input type="text" name="nama_barang" class="form-control" required></div>
      <div class="form-group">
        <label class="form-label">Jenis Barang</label>
        <select name="jenis_barang" class="form-control">
          <option value="SUKU_CADANG">SUKU_CADANG</option>
          <option value="AKSESORIS">AKSESORIS</option>
        </select>
      </div>
      <div class="form-group"><label class="form-label">Harga Beli</label><input type="number" name="harga_beli" class="form-control" required></div>
      <div class="form-group"><label class="form-label">Harga Jual</label><input type="number" name="harga_jual" class="form-control" required></div>
      <div class="form-group"><label class="form-label">Stok Awal</label><input type="number" name="stok_awal" class="form-control" value="0" min="0"></div>
      <div class="form-group"><label class="form-label">Stok Minimum</label><input type="number" name="stok_minimum" class="form-control" value="5" min="0"></div>
      <div class="form-group"><label><input type="checkbox" name="tampil_di_katalog" value="1"> Tampilkan di Katalog Pelanggan</label></div>
      <div class="form-group"><label class="form-label">Gambar (opsional)</label><input type="file" name="gambar" class="form-control"></div>
      <button type="submit" class="btn btn-primary w-full">Simpan Barang</button>
    </form>
  </div>
</div>

<div id="modalPenyesuaian" class="modal-backdrop">
  <div class="modal-box">
    <div class="flex justify-between items-center mb-4">
      <h3 class="h3">Penyesuaian Stok Fisik</h3>
      <button type="button" class="btn btn-ghost btn-sm" data-modal-close>✕</button>
    </div>
    <form action="<?= site_url('kasir/stok/penyesuaian') ?>" method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Barang</label>
        <select name="barang_id" class="form-control" required>
          <?php foreach ($barang as $b): ?>
            <option value="<?= (int) $b['id'] ?>"><?= esc($b['kode_barang'] . ' · ' . $b['nama_barang'] . ' (Stok: ' . $b['stok_saat_ini'] . ')') ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Jenis Pergerakan</label>
        <select name="jenis_pergerakan" class="form-control">
          <option value="PENYESUAIAN_MASUK">PENYESUAIAN_MASUK (+)</option>
          <option value="PENYESUAIAN_KELUAR">PENYESUAIAN_KELUAR (-)</option>
          <option value="STOK_AWAL">STOK_AWAL (+)</option>
        </select>
      </div>
      <div class="form-group"><label class="form-label">Jumlah</label><input type="number" name="jumlah" class="form-control" min="1" required></div>
      <div class="form-group"><label class="form-label">Alasan Penyesuaian</label><input type="text" name="alasan" class="form-control" placeholder="Contoh: Restock supplier / selisih opname" required></div>
      <button type="submit" class="btn btn-primary w-full">Simpan Penyesuaian</button>
    </form>
  </div>
</div>

<div id="modalEditBarang" class="modal-backdrop">
  <div class="modal-box">
    <div class="flex justify-between items-center mb-4">
      <h3 class="h3">Edit Data Barang</h3>
      <button type="button" class="btn btn-ghost btn-sm" data-modal-close>✕</button>
    </div>
    <form id="formEditBarang" action="" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Kategori</label>
        <select name="kategori_barang_id" id="editKategoriBarangId" class="form-control" required>
          <?php foreach ($kategori as $k): ?>
            <option value="<?= (int) $k['id'] ?>"><?= esc($k['nama_kategori']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label class="form-label">Kode Barang</label><input type="text" name="kode_barang" id="editKodeBarang" class="form-control" maxlength="30" required></div>
      <div class="form-group"><label class="form-label">Nama Barang</label><input type="text" name="nama_barang" id="editNamaBarang" class="form-control" maxlength="150" required></div>
      <div class="form-group">
        <label class="form-label">Jenis Barang</label>
        <select name="jenis_barang" id="editJenisBarang" class="form-control" required>
          <option value="SUKU_CADANG">SUKU_CADANG</option>
          <option value="AKSESORIS">AKSESORIS</option>
        </select>
      </div>
      <div class="form-group"><label class="form-label">Merek (opsional)</label><input type="text" name="merek" id="editMerek" class="form-control" maxlength="100"></div>
      <div class="form-group"><label class="form-label">Deskripsi (opsional)</label><textarea name="deskripsi" id="editDeskripsi" class="form-control" rows="2"></textarea></div>
      <div class="form-group"><label class="form-label">Harga Beli</label><input type="number" name="harga_beli" id="editHargaBeli" class="form-control" step="any" min="0" required></div>
      <div class="form-group"><label class="form-label">Harga Jual</label><input type="number" name="harga_jual" id="editHargaJual" class="form-control" step="any" min="0" required></div>
      <div class="form-group"><label class="form-label">Stok Minimum</label><input type="number" name="stok_minimum" id="editStokMinimum" class="form-control" min="0" required></div>
      <div class="form-group"><label><input type="checkbox" name="status_aktif" id="editStatusAktif" value="1"> Barang Aktif</label></div>
      <div class="form-group"><label><input type="checkbox" name="tampil_di_katalog" id="editTampilDiKatalog" value="1"> Tampilkan di Katalog Pelanggan</label></div>
      <div class="form-group"><label class="form-label">Ganti Gambar Utama (opsional)</label><input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp"></div>
      <button type="submit" class="btn btn-primary w-full">Simpan Perubahan</button>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const modalEdit = document.getElementById('modalEditBarang');
  const formEdit = document.getElementById('formEditBarang');
  const updateBaseUrl = <?= json_encode(rtrim(site_url('kasir/inventaris'), '/')) ?>;

  document.querySelectorAll('.btn-edit-barang').forEach((btn) => {
    btn.addEventListener('click', () => {
      const d = btn.dataset;
      formEdit.action = `${updateBaseUrl}/${d.id}/update`;
      document.getElementById('editKategoriBarangId').value = d.kategoriId || '';
      document.getElementById('editKodeBarang').value = d.kode || '';
      document.getElementById('editNamaBarang').value = d.nama || '';
      document.getElementById('editJenisBarang').value = d.jenis || 'SUKU_CADANG';
      document.getElementById('editMerek').value = d.merek || '';
      document.getElementById('editDeskripsi').value = d.deskripsi || '';
      document.getElementById('editHargaBeli').value = d.hargaBeli || 0;
      document.getElementById('editHargaJual').value = d.hargaJual || 0;
      document.getElementById('editStokMinimum').value = d.stokMinimum || 0;
      document.getElementById('editStatusAktif').checked = d.statusAktif === '1';
      document.getElementById('editTampilDiKatalog').checked = d.tampilKatalog === '1';
      modalEdit.classList.add('open');
    });
  });
});
</script>
<?= $this->endSection() ?>

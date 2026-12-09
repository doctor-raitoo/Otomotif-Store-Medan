<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('content') ?>

<div class="filter-pills">
  <a href="<?= site_url('pelanggan/katalog') ?>" class="pill <?= empty($kategoriId) ? 'active' : '' ?>">Semua</a>
  <?php foreach ($kategori as $kat): ?>
    <a href="<?= site_url('pelanggan/katalog?kategori=' . (int) $kat['id']) ?>" class="pill <?= (int) $kategoriId === (int) $kat['id'] ? 'active' : '' ?>">
      <?= esc($kat['nama_kategori']) ?>
    </a>
  <?php endforeach; ?>
</div>

<div class="bento-grid">
  <?php if (empty($produk)): ?>
    <div class="card col-span-12 text-center text-muted">Belum ada produk katalog tersedia.</div>
  <?php else: ?>
    <?php foreach ($produk as $p):
      $stokTersedia = max(0, (int) $p['stok_saat_ini'] - (int) $p['stok_dialokasikan']);
    ?>
      <div class="card col-span-3" style="display:flex; flex-direction:column; justify-content:space-between;">
        <div>
          <?php if (! empty($p['gambar_berkas_id'])): ?>
            <div style="width:100%; height:150px; border-radius:8px; overflow:hidden; background:var(--color-gray-100); margin-bottom:12px;">
              <img src="<?= site_url('dokumen/berkas/' . (int) $p['gambar_berkas_id']) ?>" alt="<?= esc($p['nama_barang']) ?>" style="width:100%; height:100%; object-fit:cover; display:block;">
            </div>
          <?php else: ?>
            <div style="width:100%; height:150px; border-radius:8px; background:var(--color-gray-100); display:flex; align-items:center; justify-content:center; color:var(--color-gray-400); font-size:12px; margin-bottom:12px;">
              Tidak ada gambar
            </div>
          <?php endif; ?>
          <div class="flex justify-between items-center mb-2">
            <span class="label-xs"><?= esc($p['nama_kategori']) ?></span>
            <?= $stokTersedia > 0 ? '<span class="badge badge-success">Tersedia</span>' : '<span class="badge badge-red">Habis</span>' ?>
          </div>
          <h3 class="h3" style="font-size: 16px;"><?= esc($p['nama_barang']) ?></h3>
          <p class="text-muted mt-1" style="font-size: 12px;"><?= esc($p['merek'] ?: 'Original') ?> · Stok: <?= $stokTersedia ?></p>
        </div>
        <div class="kpi-value text-red" style="font-size: 20px; margin-top: 12px;"><?= format_rupiah($p['harga_jual']) ?></div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>

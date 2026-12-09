<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('content') ?>

<div class="card">
  <h3 class="h3 mb-4">Susun Estimasi Biaya (<?= esc($jenis) ?>)</h3>
  <form action="<?= site_url('kasir/estimasi/' . (int) $wo['id']) ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="jenis_estimasi" value="<?= esc($jenis) ?>">

    <div id="estimasiRows">
      <div class="bento-grid mb-3 est-row">
        <div class="col-span-3">
          <label class="form-label">Jenis Item</label>
          <select name="jenis_item[]" class="form-control item-type" onchange="toggleRefOptions(this)">
            <option value="JASA">JASA</option>
            <option value="BARANG">BARANG</option>
          </select>
        </div>
        <div class="col-span-6">
          <label class="form-label">Pilih Layanan / Barang</label>
          <select name="ref_id[]" class="form-control item-ref" required>
            <?php foreach ($layanan as $l): ?>
              <option value="<?= (int) $l['id'] ?>" data-type="JASA"><?= esc($l['nama_layanan'] . ' (' . format_rupiah($l['harga_standar']) . ')') ?></option>
            <?php endforeach; ?>
            <?php foreach ($barang as $b): ?>
              <option value="<?= (int) $b['id'] ?>" data-type="BARANG" style="display:none;"><?= esc($b['nama_barang'] . ' (' . format_rupiah($b['harga_jual']) . ')') ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-span-3">
          <label class="form-label">Jumlah</label>
          <input type="number" step="0.5" min="0.5" name="jumlah[]" class="form-control" value="1" required>
        </div>
      </div>
    </div>

    <div class="flex gap-2 mt-4">
      <button type="button" class="btn btn-outline" onclick="addEstimasiRow()">+ Tambah Baris</button>
      <button type="submit" class="btn btn-primary">Kirim Estimasi ke Pelanggan</button>
      <a href="<?= site_url('kasir/work-order/' . (int) $wo['id']) ?>" class="btn btn-ghost">Batal</a>
    </div>
  </form>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function toggleRefOptions(selectEl) {
  const type = selectEl.value;
  const row = selectEl.closest('.est-row');
  const refSelect = row.querySelector('.item-ref');
  let firstVisible = null;
  Array.from(refSelect.options).forEach(opt => {
    const match = opt.getAttribute('data-type') === type;
    opt.style.display = match ? '' : 'none';
    opt.disabled = !match;
    if (match && !firstVisible) firstVisible = opt;
  });
  if (firstVisible) refSelect.value = firstVisible.value;
}
function addEstimasiRow() {
  const container = document.getElementById('estimasiRows');
  const clone = container.querySelector('.est-row').cloneNode(true);
  clone.querySelector('.item-type').value = 'JASA';
  toggleRefOptions(clone.querySelector('.item-type'));
  container.appendChild(clone);
}
document.querySelectorAll('.item-type').forEach(toggleRefOptions);
</script>
<?= $this->endSection() ?>

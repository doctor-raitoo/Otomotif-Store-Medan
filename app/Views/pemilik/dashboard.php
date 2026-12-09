<?= $this->extend('layouts/app_layout') ?>
<?= $this->section('topbar_actions') ?>
  <span class="badge badge-dark">Akses Hanya Baca</span>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bento-grid">
  <div class="card card-red col-span-3">
    <div class="label-xs" style="color: var(--color-red-tint);">PENDAPATAN BULAN INI</div>
    <div class="kpi-value"><?= format_rupiah($totalPendapatan) ?></div>
    <div class="kpi-sub">Pembayaran terverifikasi</div>
  </div>
  <div class="card card-dark col-span-3">
    <div class="label-xs" style="color: var(--color-gray-400);">SERVIS SELESAI</div>
    <div class="kpi-value"><?= (int) $servisSelesai ?></div>
    <div class="kpi-sub">Work Order bulan ini</div>
  </div>
  <div class="card card-dark col-span-3">
    <div class="label-xs" style="color: var(--color-gray-400);">RATA-RATA / SERVIS</div>
    <div class="kpi-value"><?= format_rupiah($avgServis) ?></div>
    <div class="kpi-sub">Termasuk suku cadang</div>
  </div>
  <div class="card card-dark col-span-3">
    <div class="label-xs" style="color: var(--color-gray-400);">PELANGGAN BARU</div>
    <div class="kpi-value"><?= (int) $pelangganBaru ?></div>
    <div class="kpi-sub">Terdaftar bulan ini</div>
  </div>

  <!-- Grafik Garis Pendapatan Bulanan -->
  <div class="card col-span-7">
    <h3 class="h3 mb-3">Pendapatan Bulanan <?= date('Y') ?></h3>
    <?php
      $maxVal = max(1, max($pendapatanBulanan));
      $pts = [];
      $labels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
      $w = 560; $h = 160; $pad = 24;
      for ($m = 1; $m <= 12; $m++) {
          $x = $pad + (($m - 1) / 11) * ($w - 2 * $pad);
          $y = $h - $pad - (($pendapatanBulanan[$m] / $maxVal) * ($h - 2 * $pad));
          $pts[] = round($x, 1) . ',' . round($y, 1);
      }
    ?>
    <svg viewBox="0 0 <?= $w ?> <?= $h ?>" style="width:100%; height:180px;">
      <polyline fill="none" stroke="#DC2626" stroke-width="3" points="<?= implode(' ', $pts) ?>" />
      <?php foreach ($pts as $idx => $pt): [$cx, $cy] = explode(',', $pt); ?>
        <circle cx="<?= $cx ?>" cy="<?= $cy ?>" r="4" fill="#0A0A0A" />
        <text x="<?= $cx ?>" y="<?= $h - 4 ?>" text-anchor="middle" font-size="10" fill="#6B7280"><?= $labels[$idx] ?></text>
      <?php endforeach; ?>
    </svg>
  </div>

  <!-- Layanan Terlaris -->
  <div class="card col-span-5">
    <div class="card-header">
      <h3 class="h3">Layanan Terlaris</h3>
      <a href="<?= site_url('pemilik/laporan-persediaan') ?>" class="btn btn-primary btn-sm">Stok Menipis: <?= (int) $stokMenipis + (int) $stokHabis ?></a>
    </div>
    <?php if (empty($layananTerlaris)): ?>
      <p class="text-muted">Belum ada data transaksi jasa.</p>
    <?php else:
      $maxLayanan = max(1, (int) $layananTerlaris[0]['jumlah_kali']);
      foreach ($layananTerlaris as $lt):
        $pct = round(((int) $lt['jumlah_kali'] / $maxLayanan) * 100);
    ?>
      <div class="mb-3">
        <div class="flex justify-between" style="font-size:13px;">
          <span><?= esc($lt['deskripsi_item']) ?></span>
          <strong><?= (int) $lt['jumlah_kali'] ?> kali</strong>
        </div>
        <div style="height:8px; background:var(--color-gray-100); border-radius:4px; margin-top:4px;">
          <div style="height:8px; width:<?= $pct ?>%; background:var(--color-red); border-radius:4px;"></div>
        </div>
      </div>
    <?php endforeach; endif; ?>
  </div>

  <!-- Kinerja Mekanik -->
  <div class="card col-span-12">
    <h3 class="h3 mb-3">Kinerja Mekanik</h3>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Mekanik</th><th>Kode</th><th>WO Selesai</th><th>Rata-Rata Durasi</th></tr></thead>
        <tbody>
          <?php foreach ($kinerjaMekanik as $km): ?>
            <tr>
              <td class="fw-600"><?= esc($km['nama_mekanik']) ?></td>
              <td><?= esc($km['kode_karyawan']) ?></td>
              <td class="fw-700"><?= (int) $km['total_selesai'] ?> pekerjaan</td>
              <td><?= $km['rata_jam'] !== null ? esc($km['rata_jam']) . ' jam' : '-' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

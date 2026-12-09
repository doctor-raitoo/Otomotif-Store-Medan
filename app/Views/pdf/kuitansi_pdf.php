<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #171717; }
  .box { border: 2px solid #0A0A0A; padding: 20px; }
  .brand { font-size: 16px; font-weight: bold; color: #DC2626; }
  .row { margin-top: 8px; }
</style>
</head>
<body>
  <div class="box">
    <div class="brand">OTOMOTIF STORE MEDAN — KUITANSI PEMBAYARAN</div>
    <hr>
    <div class="row">Nomor Kuitansi: <strong><?= esc($kuitansi['nomor_kuitansi']) ?></strong></div>
    <div class="row">Tanggal Terbit: <?= esc(format_tanggal_id($kuitansi['tanggal_terbit'], true)) ?></div>
    <div class="row">Kode Transaksi: <?= esc($pembayaran['kode_transaksi']) ?></div>
    <div class="row">Diterima Dari: <strong><?= esc($pembayaran['nama_pelanggan'] ?: 'Umum') ?></strong></div>
    <div class="row">Metode Pembayaran: <?= esc($pembayaran['metode_pembayaran']) ?></div>
    <div class="row">Jumlah Dibayar: <strong style="font-size:15px;"><?= format_rupiah($pembayaran['jumlah_bayar']) ?></strong></div>
    <div class="row">Status: <strong><?= esc($pembayaran['status_pembayaran']) ?></strong></div>
  </div>
</body>
</html>

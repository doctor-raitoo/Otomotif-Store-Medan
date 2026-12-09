<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #171717; }
  .header { border-bottom: 2px solid #DC2626; padding-bottom: 10px; margin-bottom: 16px; }
  .brand { font-size: 18px; font-weight: bold; }
  .sub { color: #6B7280; font-size: 11px; }
  table { width: 100%; border-collapse: collapse; margin-top: 12px; }
  th { background: #0A0A0A; color: #FFFFFF; padding: 8px; text-align: left; font-size: 11px; }
  td { padding: 8px; border-bottom: 1px solid #E5E7EB; }
  .right { text-align: right; }
  .total-box { margin-top: 16px; text-align: right; font-size: 13px; }
</style>
</head>
<body>
  <div class="header">
    <div class="brand">OTOMOTIF STORE MEDAN</div>
    <div class="sub">Jl. Jamin Ginting No. 142, Medan · Telp: 061-8214567</div>
  </div>
  <h2>INVOICE <?= esc($invoice['nomor_invoice']) ?></h2>
  <p>
    Tanggal Terbit: <?= esc(format_tanggal_id($invoice['tanggal_terbit'], true)) ?><br>
    Pelanggan: <strong><?= esc($trx['nama_pelanggan'] ?: 'Umum') ?></strong><br>
    <?php if (! empty($trx['nomor_polisi'])): ?>
      Kendaraan: <?= esc($trx['nomor_polisi'] . ' (' . $trx['merek'] . ' ' . $trx['model'] . ')') ?><br>
    <?php endif; ?>
    Status Pembayaran: <strong><?= esc($trx['status_pembayaran']) ?></strong>
  </p>

  <table>
    <thead>
      <tr><th>Deskripsi Item</th><th>Jenis</th><th class="right">Qty</th><th class="right">Harga</th><th class="right">Subtotal</th></tr>
    </thead>
    <tbody>
      <?php foreach ($trx['items'] as $it): ?>
        <tr>
          <td><?= esc($it['deskripsi_item']) ?></td>
          <td><?= esc($it['jenis_item']) ?></td>
          <td class="right"><?= (float) $it['jumlah'] ?></td>
          <td class="right"><?= format_rupiah($it['harga_satuan']) ?></td>
          <td class="right"><?= format_rupiah($it['subtotal']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="total-box">
    <div>Total Tagihan: <strong><?= format_rupiah($trx['total_tagihan']) ?></strong></div>
    <div>Total Dibayar: <?= format_rupiah($trx['total_dibayar']) ?></div>
    <div>Sisa Tagihan: <strong><?= format_rupiah($trx['sisa_tagihan']) ?></strong></div>
  </div>
</body>
</html>

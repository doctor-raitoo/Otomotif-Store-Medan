<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #171717; }
  h2 { border-bottom: 2px solid #DC2626; padding-bottom: 6px; }
  table { width: 100%; border-collapse: collapse; margin-top: 10px; }
  th { background: #0A0A0A; color: #FFF; padding: 6px; text-align: left; }
  td { padding: 6px; border-bottom: 1px solid #E5E7EB; }
  .right { text-align: right; }
</style></head>
<body>
  <h2>Laporan Pendapatan Terverifikasi — Otomotif Store Medan</h2>
  <p>Periode: <?= esc($start) ?> s/d <?= esc($end) ?></p>
  <table>
    <thead><tr><th>Invoice</th><th>Tanggal</th><th>Pelanggan</th><th>Jenis</th><th>Metode</th><th class="right">Jumlah</th></tr></thead>
    <tbody>
      <?php $sum = 0; foreach ($rows as $r): $sum += (float) $r['jumlah_bayar']; ?>
        <tr>
          <td><?= esc($r['nomor_invoice'] ?: $r['kode_transaksi']) ?></td>
          <td><?= esc($r['diverifikasi_pada']) ?></td>
          <td><?= esc($r['nama_pelanggan'] ?: 'Umum') ?></td>
          <td><?= esc($r['jenis_transaksi']) ?></td>
          <td><?= esc($r['metode_pembayaran']) ?></td>
          <td class="right"><?= format_rupiah($r['jumlah_bayar']) ?></td>
        </tr>
      <?php endforeach; ?>
      <tr><td colspan="5" class="right"><strong>TOTAL PENDAPATAN</strong></td><td class="right"><strong><?= format_rupiah($sum) ?></strong></td></tr>
    </tbody>
  </table>
</body>
</html>

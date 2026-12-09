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
  <h2>Laporan Persediaan Suku Cadang & Aksesoris — Otomotif Store Medan</h2>
  <p>Dicetak: <?= date('d M Y H:i') ?></p>
  <table>
    <thead><tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th class="right">Stok</th><th class="right">Dialokasikan</th><th class="right">Min</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= esc($r['kode_barang']) ?></td>
          <td><?= esc($r['nama_barang']) ?></td>
          <td><?= esc($r['nama_kategori']) ?></td>
          <td class="right"><?= (int) $r['stok_saat_ini'] ?></td>
          <td class="right"><?= (int) $r['stok_dialokasikan'] ?></td>
          <td class="right"><?= (int) $r['stok_minimum'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>

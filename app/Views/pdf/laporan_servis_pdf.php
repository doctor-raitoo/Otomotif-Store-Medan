<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #171717; }
  h2 { border-bottom: 2px solid #DC2626; padding-bottom: 6px; }
  table { width: 100%; border-collapse: collapse; margin-top: 10px; }
  th { background: #0A0A0A; color: #FFF; padding: 6px; text-align: left; }
  td { padding: 6px; border-bottom: 1px solid #E5E7EB; }
</style></head>
<body>
  <h2>Laporan Pekerjaan Servis — Otomotif Store Medan</h2>
  <p>Periode: <?= esc($start) ?> s/d <?= esc($end) ?></p>
  <table>
    <thead><tr><th>Kode WO</th><th>Tanggal</th><th>Pelanggan</th><th>Kendaraan</th><th>Jenis</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= esc($r['kode_work_order']) ?></td>
          <td><?= esc($r['dibuka_pada']) ?></td>
          <td><?= esc($r['nama_pelanggan']) ?></td>
          <td><?= esc($r['nomor_polisi'] . ' ' . $r['merek'] . ' ' . $r['model']) ?></td>
          <td><?= esc($r['jenis_pekerjaan']) ?></td>
          <td><?= esc($r['status']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>

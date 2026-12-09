<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Masuk') ?> — Otomotif Store Medan</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/tokens.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/base.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/components.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/layouts.css') ?>">
</head>
<body>
<div class="auth-shell">
  <aside class="auth-left">
    <div class="auth-brand">
      <span class="auth-brand-icon">OS</span>
      <div>
        <div>Otomotif Store</div>
        <div class="label-xs" style="color: var(--color-red);">MEDAN</div>
      </div>
    </div>

    <div class="auth-hero">
      <h1><?= $heroTitle ?? 'Servis tanpa antre. <span class="text-red">Kendaraan terpantau.</span>' ?></h1>
      <p style="color: var(--color-gray-400); max-width: 440px;">
        <?= esc($heroSubtitle ?? 'Kelola reservasi jadwal bengkel, pantau pengerjaan mekanik, setujui estimasi biaya secara digital, dan unduh invoice kapan saja.') ?>
      </p>
    </div>

    <div class="auth-features">
      <div class="auth-feature-card">
        <div class="fw-700 text-red mb-2">Reservasi Online</div>
        <div style="color: var(--color-gray-400);">Pilih tanggal & slot waktu sesuai kapasitas bengkel.</div>
      </div>
      <div class="auth-feature-card">
        <div class="fw-700 text-red mb-2">Status Real-Time</div>
        <div style="color: var(--color-gray-400);">Pantau pemeriksaan, estimasi & progres mekanik.</div>
      </div>
      <div class="auth-feature-card">
        <div class="fw-700 text-red mb-2">Invoice Digital</div>
        <div style="color: var(--color-gray-400);">Riwayat servis & bukti bayar tersimpan rapi.</div>
      </div>
    </div>
  </aside>

  <main class="auth-right">
    <div class="auth-form-box">
      <?= view('partials/flash_messages') ?>
      <?= $this->renderSection('content') ?>
    </div>
  </main>
</div>
</body>
</html>

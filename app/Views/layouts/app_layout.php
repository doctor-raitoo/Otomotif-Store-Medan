<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Dasbor') ?> — Otomotif Store Medan</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/tokens.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/base.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/components.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/layouts.css') ?>">
</head>
<body>
<div class="app-shell">
  <?= view('partials/sidebar', ['activeMenu' => $activeMenu ?? '']) ?>

  <main class="main-area">
    <header class="topbar">
      <div class="flex items-center gap-3">
        <button type="button" id="mobileMenuBtn" class="btn btn-outline btn-sm mobile-menu-btn">☰ Menu</button>
        <div>
          <h1 class="h1"><?= esc($pageTitle ?? $title ?? 'Dasbor') ?></h1>
          <?php if (! empty($pageSubtitle)): ?>
            <p class="text-muted mt-1"><?= esc($pageSubtitle) ?></p>
          <?php endif; ?>
        </div>
      </div>
      <div class="flex items-center gap-2">
        <?= $this->renderSection('topbar_actions') ?>
      </div>
    </header>

    <?= view('partials/flash_messages') ?>
    <?= $this->renderSection('content') ?>
  </main>
</div>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>

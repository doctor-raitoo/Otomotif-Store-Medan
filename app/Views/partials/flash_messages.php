<?php
$notifications = [];

if ($msg = session()->getFlashdata('success')) {
    $notifications[] = [
        'title'      => 'Berhasil',
        'alertClass' => 'alert-success',
        'badgeClass' => 'badge-success',
        'icon'       => '✓',
        'message'    => (string) $msg,
    ];
}

if ($msg = session()->getFlashdata('warning')) {
    $notifications[] = [
        'title'      => 'Peringatan',
        'alertClass' => 'alert-warning',
        'badgeClass' => 'badge-warning',
        'icon'       => '!',
        'message'    => (string) $msg,
    ];
}

if ($msg = session()->getFlashdata('error')) {
    $notifications[] = [
        'title'      => 'Terjadi Kesalahan',
        'alertClass' => 'alert-error',
        'badgeClass' => 'badge-red',
        'icon'       => '✕',
        'message'    => (string) $msg,
    ];
}

if ($errs = session()->getFlashdata('errors')) {
    $notifications[] = [
        'title'      => 'Validasi Gagal',
        'alertClass' => 'alert-error',
        'badgeClass' => 'badge-red',
        'icon'       => '✕',
        'messages'   => (array) $errs,
    ];
}
?>

<?php if (! empty($notifications)): ?>
  <?php $primary = $notifications[0]; ?>
  <div id="flashNotificationModal" class="modal-backdrop open" role="dialog" aria-modal="true" aria-labelledby="flashModalTitle">
    <div class="modal-box" style="max-width: 460px;">
      <div class="flex justify-between items-center mb-4">
        <div class="flex items-center gap-2">
          <span class="badge <?= esc($primary['badgeClass']) ?>"><?= esc($primary['icon']) ?></span>
          <h3 id="flashModalTitle" class="h3"><?= esc($primary['title']) ?></h3>
        </div>
        <button type="button" class="btn btn-ghost btn-sm" data-flash-modal-close aria-label="Tutup notifikasi">✕</button>
      </div>

      <div class="mb-4">
        <?php foreach ($notifications as $notif): ?>
          <div class="alert <?= esc($notif['alertClass']) ?>">
            <?php if (! empty($notif['messages'])): ?>
              <ul style="margin-left: 16px;">
                <?php foreach ($notif['messages'] as $err): ?>
                  <li><?= esc($err) ?></li>
                <?php endforeach; ?>
              </ul>
            <?php else: ?>
              <?= esc($notif['message']) ?>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>

      <button type="button" class="btn btn-primary w-full" data-flash-modal-close>Tutup</button>
    </div>
  </div>

  <script>
    (function () {
      const modal = document.getElementById('flashNotificationModal');
      if (!modal) return;

      const closeModal = () => {
        modal.classList.remove('open');
      };

      modal.querySelectorAll('[data-flash-modal-close]').forEach((btn) => {
        btn.addEventListener('click', closeModal);
      });

      modal.addEventListener('click', (e) => {
        if (e.target === modal) {
          closeModal();
        }
      });

      document.addEventListener('keydown', function onKeyDown(e) {
        if (e.key === 'Escape' && modal.classList.contains('open')) {
          closeModal();
          document.removeEventListener('keydown', onKeyDown);
        }
      });
    })();
  </script>
<?php endif; ?>

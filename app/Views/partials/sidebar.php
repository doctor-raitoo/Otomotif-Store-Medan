<?php
$user = current_user();
$peranId = (int) ($user['peran_id'] ?? 0);
$active = $activeMenu ?? '';

$menus = match ($peranId) {
    1 => [
        ['key' => 'dashboard', 'label' => 'Dasbor', 'url' => site_url('pelanggan/dashboard')],
        ['key' => 'kendaraan', 'label' => 'Kendaraan Saya', 'url' => site_url('pelanggan/kendaraan')],
        ['key' => 'reservasi', 'label' => 'Reservasi', 'url' => site_url('pelanggan/reservasi')],
        ['key' => 'status', 'label' => 'Status Servis', 'url' => site_url('pelanggan/status-servis')],
        ['key' => 'riwayat', 'label' => 'Riwayat Servis', 'url' => site_url('pelanggan/riwayat-servis')],
        ['key' => 'katalog', 'label' => 'Katalog Aksesoris', 'url' => site_url('pelanggan/katalog')],
        ['key' => 'profil', 'label' => 'Profil', 'url' => site_url('profil')],
    ],
    2 => [
        ['key' => 'dashboard', 'label' => 'Dasbor', 'url' => site_url('pemilik/dashboard')],
        ['key' => 'pendapatan', 'label' => 'Laporan Pendapatan', 'url' => site_url('pemilik/laporan-pendapatan')],
        ['key' => 'servis', 'label' => 'Laporan Servis', 'url' => site_url('pemilik/laporan-servis')],
        ['key' => 'persediaan', 'label' => 'Laporan Persediaan', 'url' => site_url('pemilik/laporan-persediaan')],
        ['key' => 'profil', 'label' => 'Profil', 'url' => site_url('profil')],
    ],
    3 => [
        ['key' => 'work_order', 'label' => 'Work Order Saya', 'url' => site_url('mekanik/work-order')],
        ['key' => 'profil', 'label' => 'Profil', 'url' => site_url('profil')],
    ],
    4 => [
        ['key' => 'dashboard', 'label' => 'Dasbor', 'url' => site_url('kasir/dashboard')],
        ['key' => 'reservasi', 'label' => 'Reservasi', 'url' => site_url('kasir/reservasi')],
        ['key' => 'slot', 'label' => 'Slot Waktu', 'url' => site_url('kasir/slot-reservasi')],
        ['key' => 'antrean', 'label' => 'Antrean', 'url' => site_url('kasir/antrean')],
        ['key' => 'work_order', 'label' => 'Work Order', 'url' => site_url('kasir/work-order')],
        ['key' => 'inventaris', 'label' => 'Inventaris', 'url' => site_url('kasir/inventaris')],
        ['key' => 'transaksi', 'label' => 'Transaksi', 'url' => site_url('kasir/transaksi')],
        ['key' => 'pelanggan', 'label' => 'Pelanggan', 'url' => site_url('kasir/pelanggan')],
        ['key' => 'akun', 'label' => 'Akun Internal', 'url' => site_url('kasir/akun-internal')],
        ['key' => 'profil', 'label' => 'Profil', 'url' => site_url('profil')],
    ],
    default => [],
};

$initial = strtoupper(substr((string) ($user['nama'] ?? 'U'), 0, 1));
?>
<aside id="appSidebar" class="sidebar">
  <div>
    <div class="sidebar-brand">
      <span class="auth-brand-icon">OS</span>
      <div>
        <div class="fw-700" style="font-size: 14px;">Otomotif Store</div>
        <div class="label-xs" style="color: var(--color-red);">MEDAN</div>
      </div>
    </div>

    <span class="sidebar-role-tag"><?= esc(role_label($peranId)) ?></span>

    <ul class="sidebar-nav">
      <?php foreach ($menus as $m): ?>
        <li>
          <a href="<?= esc($m['url']) ?>" class="sidebar-link <?= $active === $m['key'] ? 'active' : '' ?>">
            <span><?= esc($m['label']) ?></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>

  <div class="sidebar-footer">
    <div class="flex items-center gap-2" style="min-width: 0;">
      <div class="avatar-circle"><?= esc($initial) ?></div>
      <div style="min-width: 0;">
        <div class="fw-600" style="font-size: 13px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
          <?= esc($user['nama'] ?? '') ?>
        </div>
        <div style="font-size: 11px; color: var(--color-gray-400);"><?= esc(role_label($peranId)) ?></div>
      </div>
    </div>
    <form action="<?= site_url('logout') ?>" method="post">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-ghost btn-sm" style="color: var(--color-gray-300);" title="Keluar">Keluar</button>
    </form>
  </div>
</aside>

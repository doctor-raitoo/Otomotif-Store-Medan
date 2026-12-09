<?php

if (! function_exists('current_user')) {
    function current_user(): ?array
    {
        $user = session()->get('user');
        return is_array($user) ? $user : null;
    }
}

if (! function_exists('current_user_id')) {
    function current_user_id(): ?int
    {
        $user = current_user();
        return $user ? (int) $user['id'] : null;
    }
}

if (! function_exists('current_peran_id')) {
    function current_peran_id(): ?int
    {
        $user = current_user();
        return $user ? (int) $user['peran_id'] : null;
    }
}

if (! function_exists('current_pelanggan_id')) {
    function current_pelanggan_id(): ?int
    {
        $user = current_user();
        return ($user && ! empty($user['pelanggan_id'])) ? (int) $user['pelanggan_id'] : null;
    }
}

if (! function_exists('current_karyawan_id')) {
    function current_karyawan_id(): ?int
    {
        $user = current_user();
        return ($user && ! empty($user['karyawan_id'])) ? (int) $user['karyawan_id'] : null;
    }
}

if (! function_exists('has_role')) {
    function has_role(int ...$roles): bool
    {
        $peranId = current_peran_id();
        return $peranId !== null && in_array($peranId, $roles, true);
    }
}

if (! function_exists('role_home_url')) {
    function role_home_url(?int $peranId = null): string
    {
        $peranId = $peranId ?? current_peran_id();
        return match ($peranId) {
            1 => site_url('pelanggan/dashboard'),
            2 => site_url('pemilik/dashboard'),
            3 => site_url('mekanik/work-order'),
            4 => site_url('kasir/dashboard'),
            default => site_url('login'),
        };
    }
}

if (! function_exists('role_label')) {
    function role_label(?int $peranId = null): string
    {
        $peranId = $peranId ?? current_peran_id();
        return match ($peranId) {
            1 => 'Pelanggan',
            2 => 'Pemilik',
            3 => 'Mekanik',
            4 => 'Kasir/Admin',
            default => 'Tamu',
        };
    }
}

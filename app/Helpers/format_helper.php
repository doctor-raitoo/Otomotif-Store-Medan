<?php

if (! function_exists('format_rupiah')) {
    function format_rupiah(float|int|string|null $amount): string
    {
        $val = (float) ($amount ?? 0);
        return 'Rp ' . number_format($val, 0, ',', '.');
    }
}

if (! function_exists('format_tanggal_id')) {
    function format_tanggal_id(?string $datetime, bool $withTime = false): string
    {
        if (empty($datetime)) {
            return '-';
        }
        $ts = strtotime($datetime);
        if ($ts === false) {
            return $datetime;
        }
        $bulan = [
            1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
        ];
        $tgl = date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
        return $withTime ? $tgl . ' ' . date('H:i', $ts) : $tgl;
    }
}

if (! function_exists('badge_status')) {
    function badge_status(string $status): string
    {
        $label = ucwords(strtolower(str_replace('_', ' ', $status)));
        $class = match ($status) {
            'SELESAI', 'DISETUJUI', 'TERVERIFIKASI', 'LUNAS', 'DIGUNAKAN', 'DIAMBIL', 'AKTIF' => 'badge-success',
            'DITOLAK', 'DIBATALKAN', 'TIDAK_HADIR', 'BELUM_DIBAYAR', 'HABIS' => 'badge-red',
            'MENUNGGU_KONFIRMASI', 'MENUNGGU_PERSETUJUAN', 'MENUNGGU_PERSETUJUAN_TAMBAHAN',
            'MENUNGGU_VERIFIKASI', 'MENUNGGU_PENGEMBALIAN', 'DIBAYAR_SEBAGIAN', 'MENIPIS' => 'badge-warning',
            'DALAM_PEMERIKSAAN', 'DALAM_PENGERJAAN', 'SEDANG_DILAYANI', 'DIKONFIRMASI', 'SIAP_DIKERJAKAN', 'DIPANGGIL' => 'badge-dark',
            default => 'badge-outline',
        };
        return '<span class="badge ' . $class . '">' . esc($label) . '</span>';
    }
}

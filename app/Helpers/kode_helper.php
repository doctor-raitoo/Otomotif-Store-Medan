<?php

if (! function_exists('generate_kode')) {
    function generate_kode(string $prefix, int $seq, int $pad = 4, ?string $dateSegment = null): string
    {
        $num = str_pad((string) $seq, $pad, '0', STR_PAD_LEFT);
        if ($dateSegment !== null) {
            return $prefix . '-' . $dateSegment . '-' . $num;
        }
        return $prefix . '-' . $num;
    }
}

if (! function_exists('generate_nomor_dokumen')) {
    function generate_nomor_dokumen(string $prefix, int $seq, ?string $year = null): string
    {
        $year = $year ?? date('Y');
        return $prefix . '-' . $year . '-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}

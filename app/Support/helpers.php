<?php

use Illuminate\Support\Str;

if (! function_exists('format_rp')) {
    /** Format angka ke Rupiah: 1250000 -> Rp 1.250.000 */
    function format_rp(?string $angka, bool $denganNol = false): string
    {
        if ($angka === null || $angka === '') {
            return '-';
        }

        $desimal = $denganNol ? 2 : 0;

        return 'Rp '.number_format((float) $angka, $desimal, ',', '.');
    }
}

if (! function_exists('badge_status')) {
    /** Kelas CSS badge untuk status pengerjaan/pembayaran. */
    function badge_status(string $status): string
    {
        return Str::of($status)->replace('_', '-')->prepend('badge-')->toString();
    }
}

if (! function_exists('label_status')) {
    function label_status(string $status): string
    {
        return [
            'baru' => 'Baru', 'desain' => 'Desain', 'cetak' => 'Cetak', 'siap' => 'Siap Diambil',
            'selesai' => 'Selesai', 'batal' => 'Batal', 'belum' => 'Belum Bayar', 'dp' => 'DP',
            'lunas' => 'Lunas', 'per_m2' => 'Per m²', 'tetap' => 'Harga Tetap',
        ][$status] ?? ucfirst($status);
    }
}

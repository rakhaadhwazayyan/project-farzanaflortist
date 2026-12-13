<?php

namespace App\Support;

class Util
{
    /** URL berkas: bawaan (public/img/...) atau hasil unggah (storage/...). */
    public static function url(?string $path, string $default = 'img/placeholder.svg'): string
    {
        if (! $path) {
            return asset($default);
        }

        if (str_starts_with($path, 'img/')) {
            return asset($path);
        }

        return asset('storage/'.$path);
    }

    /** Ubah nomor telepon lokal (08xx) menjadi format WhatsApp (628xx). */
    public static function nomorWa(?string $telepon): string
    {
        $angka = preg_replace('/\D+/', '', (string) $telepon);

        if (str_starts_with($angka, '0')) {
            $angka = '62'.substr($angka, 1);
        }

        return $angka;
    }

    public static function linkWa(?string $telepon, string $pesan): string
    {
        return 'https://wa.me/'.self::nomorWa($telepon).'?text='.rawurlencode($pesan);
    }

    public static function rupiah(int|float|null $angka): string
    {
        return 'Rp '.number_format((float) $angka, 0, ',', '.');
    }
}

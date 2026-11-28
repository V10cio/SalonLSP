<?php

namespace App\Support;

class WhatsApp
{
    // Ubah 0812xxx / +62812xxx / 62812xxx menjadi 62812xxx
    public static function nomor(?string $no): ?string
    {
        $no = preg_replace('/\D+/', '', (string) $no);

        if ($no === '') {
            return null;
        }

        if (str_starts_with($no, '0')) {
            return '62'.substr($no, 1);
        }

        if (str_starts_with($no, '8')) {
            return '62'.$no;
        }

        return $no;
    }

    // Link chat WhatsApp dengan pesan yang sudah terisi
    public static function link(?string $nomor, string $pesan): ?string
    {
        $tujuan = self::nomor($nomor);

        return $tujuan ? 'https://wa.me/'.$tujuan.'?text='.rawurlencode($pesan) : null;
    }

    public static function keAdmin(string $pesan): ?string
    {
        return self::link(config('services.whatsapp.admin'), $pesan);
    }

    public static function tautan(string $path = '/'): string
    {
        return rtrim(config('app.url'), '/').'/'.ltrim($path, '/');
    }

    // Data pop-up notifikasi yang memuat tombol WhatsApp (null kalau nomor tidak valid)
    public static function notif(
        string $judul,
        string $teks,
        ?string $url,
        string $tombol = 'Kirim via WhatsApp',
        string $icon = 'success'
    ): ?array {
        return $url ? compact('judul', 'teks', 'url', 'tombol', 'icon') : null;
    }
}
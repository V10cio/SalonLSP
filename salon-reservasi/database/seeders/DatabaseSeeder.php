<?php

namespace Database\Seeders;

use App\Models\Pengumuman;
use App\Models\Perawatan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Salon',
            'email' => 'admin@salon.test',
            'no_hp' => '081234567890',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status_akun' => 'diterima',
        ]);

        User::create([
            'name' => 'Pelanggan Demo',
            'email' => 'pelanggan@salon.test',
            'no_hp' => '081298765432',
            'password' => Hash::make('password'),
            'role' => 'pelanggan',
            'status_akun' => 'diterima',
        ]);

        $perawatan = [
            ['Potong Rambut', 'Potong dan styling rambut.', 50000, 45],
            ['Creambath', 'Perawatan rambut dan pijat kepala.', 90000, 60],
            ['Facial', 'Pembersihan dan perawatan wajah.', 150000, 75],
            ['Manicure & Pedicure', 'Perawatan kuku tangan dan kaki.', 120000, 60],
            ['Hair Coloring', 'Pewarnaan rambut profesional.', 350000, 120],
        ];

        foreach ($perawatan as [$nama, $deskripsi, $harga, $durasi]) {
            Perawatan::create([
                'nama' => $nama,
                'deskripsi' => $deskripsi,
                'harga' => $harga,
                'durasi_menit' => $durasi,
            ]);
        }

        Pengumuman::create([
            'judul' => 'Grand Opening Salon',
            'isi' => 'Diskon 20% untuk semua perawatan selama bulan ini.',
        ]);
    }
}
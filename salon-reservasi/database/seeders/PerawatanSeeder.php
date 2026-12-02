<?php

namespace Database\Seeders;

use App\Models\Perawatan;
use Illuminate\Database\Seeder;

class PerawatanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // [nama, kategori, deskripsi, harga, durasi_menit]

            // Rambut
            ['Creambath', 'Rambut', 'Perawatan rambut dan pijat kepala.', 90000, 60],

            // Wajah
            ['Facial', 'Wajah', 'Pembersihan dan perawatan wajah.', 150000, 75],

            // Tangan & Kaki
            ['Manicure & Pedicure', 'Tangan & Kaki', 'Perawatan kuku tangan dan kaki.', 120000, 60],

            // Rambut
            ['Potong Rambut', 'Rambut', 'Potong dan styling rambut.', 50000, 45],
            ['Hair Coloring', 'Rambut', 'Pewarnaan rambut profesional.', 350000, 120],
        ];

        foreach ($data as [$nama, $kategori, $deskripsi, $harga, $durasi]) {
            Perawatan::updateOrCreate(
                ['nama' => $nama],
                [
                    'kategori' => $kategori,
                    'deskripsi' => $deskripsi,
                    'harga' => $harga,
                    'durasi_menit' => $durasi,
                ]
            );
        }
    }
}
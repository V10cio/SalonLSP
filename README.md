# Salon Cantik: Aplikasi Reservasi Perawatan Salon Kecantikan

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?logo=tailwindcss&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-3-8BC0D0?logo=alpinedotjs&logoColor=white)

Aplikasi web reservasi perawatan salon kecantikan berbasis **Laravel**. Pelanggan dapat mendaftar, memilih perawatan, menentukan jadwal, dan mengonfirmasi pembayaran. Admin memverifikasi akun, reservasi, dan pembayaran, serta mengelola pengumuman. Seluruh halaman dan notifikasi diperbarui otomatis (real-time) tanpa perlu refresh.

Dibuat untuk memenuhi tugas **Uji Kompetensi Web Developer (Skema LSP)**.

## Identitas Pengembang

| | |
|---|---|
| Nama | Valencio Arjun |
| NPM | 2327250049 |
| Program Studi | Informatika |
| Kampus | Universitas Multi Data Palembang |
| Email | valencioarjun_2327250049@Mmhs.mdp.ac.id |
| Portofolio | https://portofolio-cio.vercel.app/ |

## Tautan Penting

| | |
|---|---|
| Dokumentasi Laravel | https://laravel.com/docs |
| Dokumentasi Tailwind CSS | https://tailwindcss.com/docs |
| Dokumentasi Alpine.js | https://alpinejs.dev |
| Dokumentasi SweetAlert2 | https://sweetalert2.github.io |

## Daftar Isi

- [Tangkapan Layar](#tangkapan-layar)
- [Fitur](#fitur)
- [Spesifikasi dan Teknologi](#spesifikasi-dan-teknologi)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Dependensi](#dependensi)
- [Instalasi](#instalasi)
- [Konfigurasi Environment](#konfigurasi-environment)
- [Akun Demo](#akun-demo)
- [Media (Gambar dan Video)](#media-gambar-dan-video)
- [Struktur Database](#struktur-database)
- [Alur Penggunaan](#alur-penggunaan)
- [Fitur Real-Time dan Notifikasi](#fitur-real-time-dan-notifikasi)
- [Daftar Route](#daftar-route)
- [Struktur Folder](#struktur-folder)
- [Keamanan](#keamanan)
- [Skenario Pengujian](#skenario-pengujian)
- [Pemecahan Masalah](#pemecahan-masalah)
- [Version Control](#version-control)
- [Penggunaan Asisten AI](#penggunaan-asisten-ai)

## Tangkapan Layar

> Simpan semua gambar di folder `docs/screenshots/` dengan nama file seperti di bawah.

### Halaman Publik

| Landing Page (Hero) | Daftar Perawatan |
|---|---|
| ![Landing Page](docs/screenshots/01-landing-hero.png) | ![Daftar Perawatan](docs/screenshots/02-landing-perawatan.png) |

| Pendaftaran Akun | Cek Status Pendaftaran |
|---|---|
| ![Register](docs/screenshots/03-register.png) | ![Cek Status](docs/screenshots/04-cek-status.png) |

### Pelanggan

| Dashboard Pelanggan | Buat Reservasi |
|---|---|
| ![Dashboard Pelanggan](docs/screenshots/05-dashboard-pelanggan.png) | ![Buat Reservasi](docs/screenshots/06-buat-reservasi.png) |

| Reservasi Saya | Konfirmasi Pembayaran |
|---|---|
| ![Reservasi Saya](docs/screenshots/07-reservasi-saya.png) | ![Konfirmasi Pembayaran](docs/screenshots/08-konfirmasi-pembayaran.png) |

| Pengumuman | Notifikasi |
|---|---|
| ![Pengumuman](docs/screenshots/09-pengumuman-pelanggan.png) | ![Notifikasi](docs/screenshots/15-notifikasi.png) |

### Admin

| Dashboard Admin | Verifikasi Akun |
|---|---|
| ![Dashboard Admin](docs/screenshots/10-dashboard-admin.png) | ![Verifikasi Akun](docs/screenshots/11-verifikasi-akun.png) |

| Verifikasi Reservasi | Verifikasi Pembayaran |
|---|---|
| ![Verifikasi Reservasi](docs/screenshots/12-verifikasi-reservasi.png) | ![Verifikasi Pembayaran](docs/screenshots/13-verifikasi-pembayaran.png) |

| Kelola Pengumuman | Halaman Error Kustom (403) |
|---|---|
| ![Kelola Pengumuman](docs/screenshots/14-kelola-pengumuman.png) | ![Error 403](docs/screenshots/16-error-403.png) |

### Demo Singkat

![Demo Aplikasi](docs/demo.gif)

## Fitur

### Pelanggan

- Pendaftaran akun dan **cek status pendaftaran** (menunggu, diterima, ditolak)
- Login (hanya akun yang sudah diterima admin)
- Dashboard berisi statistik, progres reservasi, jadwal berikutnya, pengingat, dan riwayat
- **Reservasi jadwal perawatan** dengan ringkasan harga dan durasi langsung, serta pengecekan jadwal bentrok dan jam yang sudah lewat
- **Melihat status reservasi** dan status pembayaran, dengan filter status
- **Konfirmasi pembayaran** (unggah bukti transfer, pratinjau gambar, salin nomor rekening)
- Melihat **pengumuman** lengkap dengan gambar dan video

### Admin

- Login dan dashboard berisi statistik, pendapatan terkonfirmasi, grafik reservasi 7 hari ke depan, dan daftar "Perlu Diverifikasi"
- **Verifikasi pendaftaran akun** (terima/tolak)
- **Verifikasi reservasi** (terima/tolak)
- **Verifikasi pembayaran** (terima/tolak) dengan pratinjau bukti transfer yang bisa diperbesar
- **Kelola pengumuman**: tambah, ubah, hapus, dengan unggah gambar dan link video
- Filter status dan pencarian di setiap tabel

### Fitur Umum

- **Otentikasi dan otorisasi** berbasis role (`admin` dan `pelanggan`)
- **Real-time**: halaman dan notifikasi diperbarui otomatis tiap 5 detik tanpa refresh
- **Notifikasi dalam aplikasi**: toast, lonceng dengan jumlah belum dibaca, dan badge pada menu admin
- **Notifikasi WhatsApp** (click-to-chat tanpa token): tombol yang membuka WhatsApp dengan template pesan yang sudah terisi
- **Alert dan konfirmasi** dengan SweetAlert2, pesan sukses/gagal yang spesifik, serta halaman error kustom (403, 404, 419, 500)
- **Multimedia**: video hero di landing page, galeri gambar perawatan, gambar dan video (YouTube atau file) pada pengumuman
- Tampilan bertema butik (hitam, krem, dan emas), responsif untuk desktop dan ponsel

## Spesifikasi dan Teknologi

| Komponen | Teknologi |
|---|---|
| Bahasa dan framework | PHP 8.3, Laravel 13 |
| Autentikasi | Laravel Breeze (Blade) |
| Database | MySQL |
| CSS framework | Tailwind CSS 3 |
| JavaScript | Alpine.js 3 (dengan plugin Morph), Vite |
| Library eksternal | SweetAlert2, `@tailwindcss/forms`, `@alpinejs/morph` |
| Font | Cormorant Garamond dan Jost (Google Fonts) |
| Version control | Git dan GitHub |

## Persyaratan Sistem

- PHP >= 8.3 dengan ekstensi `mbstring`, `openssl`, `pdo_mysql`, `fileinfo`, `ctype`, `tokenizer`, `xml`
- Composer 2
- Node.js 20 LTS atau lebih baru, beserta npm
- MySQL 8 atau MariaDB 10.6+ (wajib MySQL/MariaDB, karena beberapa query memakai fungsi `FIELD()`)
- Koneksi internet (untuk Google Fonts dan thumbnail video YouTube)

## Dependensi

**Composer (backend)**: `laravel/framework`, `laravel/breeze` (dev), dan paket bawaan Laravel lainnya. Daftar lengkap ada di `composer.json`.

**npm (frontend)**: `tailwindcss`, `@tailwindcss/forms`, `postcss`, `autoprefixer`, `alpinejs`, `@alpinejs/morph`, `sweetalert2`, `vite`, `laravel-vite-plugin`. Daftar lengkap ada di `package.json`.

## Instalasi

```bash
# 1. Clone repository
git clone https://github.com/[USERNAME_GITHUB]/[NAMA_REPOSITORY].git
cd [NAMA_REPOSITORY]

# 2. Pasang dependensi
composer install
npm install

# 3. Siapkan environment
cp .env.example .env
php artisan key:generate
```

Buat database MySQL kosong bernama `salon_reservasi` (collation `utf8mb4_unicode_ci`), lalu sesuaikan `.env` (lihat [Konfigurasi Environment](#konfigurasi-environment)). Lanjutkan:

```bash
# 4. Migrasi tabel dan data awal
php artisan migrate --seed

# 5. Tautan folder upload
php artisan storage:link

# 6. Build aset frontend
npm run build

# 7. Jalankan aplikasi
PHP_CLI_SERVER_WORKERS=4 php artisan serve
```

Buka `http://127.0.0.1:8000`.

Catatan Windows (PowerShell): jalankan `$env:PHP_CLI_SERVER_WORKERS=4; php artisan serve`. Atau jalankan `php artisan serve` saja kalau memakai Laragon. Opsi pekerja berganda berguna karena aplikasi melakukan pengecekan otomatis tiap 5 detik.

Untuk pengembangan dengan hot reload, jalankan `npm run dev` di terminal terpisah (hapus file `public/hot` sebelum kembali ke `npm run build`).

## Konfigurasi Environment

| Variabel | Keterangan | Contoh |
|---|---|---|
| `APP_NAME` | Nama aplikasi (tampil di header dan pesan) | `"Salon Cantik"` |
| `APP_URL` | Alamat aplikasi (dipakai pada link di pesan WhatsApp) | `http://127.0.0.1:8000` |
| `APP_DEBUG` | Isi `false` untuk demo agar halaman error kustom tampil | `false` |
| `DB_CONNECTION` | Driver database | `mysql` |
| `DB_HOST` / `DB_PORT` | Alamat dan port MySQL | `127.0.0.1` / `3306` |
| `DB_DATABASE` | Nama database | `salon_reservasi` |
| `DB_USERNAME` / `DB_PASSWORD` | Kredensial MySQL | `root` / (kosong) |
| `ADMIN_WHATSAPP` | Nomor WhatsApp admin (tujuan tombol "Kirim via WhatsApp") | `081234567890` |

Zona waktu aplikasi diatur ke `Asia/Jakarta` di `config/app.php`. Setelah mengubah `.env`, jalankan `php artisan config:clear`.

## Akun Demo

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@salon.test` | `password` |
| Pelanggan | `pelanggan@salon.test` | `password` |

Pelanggan baru yang mendaftar harus diterima oleh admin lebih dulu sebelum bisa login.

## Media (Gambar dan Video)

File media tidak ikut disimpan di repository. Letakkan sendiri agar tampilan lengkap:

| Lokasi | Fungsi |
|---|---|
| `public/media/hero.mp4` | Video latar hero di landing page (disarankan di bawah 15 MB, tanpa suara) |
| `public/images/hero.jpg` | Gambar hero cadangan dan poster video |
| `public/images/perawatan/potong-rambut.jpg` | Foto perawatan (rasio potret 3:4) |
| `public/images/perawatan/creambath.jpg` | Foto perawatan |
| `public/images/perawatan/facial.jpg` | Foto perawatan |
| `public/images/perawatan/manicure-pedicure.jpg` | Foto perawatan |
| `public/images/perawatan/hair-coloring.jpg` | Foto perawatan |
| `public/media/profil-salon.mp4` | Video profil (opsional, tampil sebagai bagian "Kisah Kami") |

Tanpa file tersebut, aplikasi tetap berjalan dengan latar gradasi dan ikon bawaan. Gambar dan video pengumuman diunggah lewat panel admin (disimpan di `storage/app/public`).

## Struktur Database

```mermaid
erDiagram
    USERS ||--o{ RESERVASI : membuat
    USERS ||--o{ NOTIFIKASI : menerima
    PERAWATAN ||--o{ RESERVASI : dipesan
    RESERVASI ||--o| PEMBAYARAN : memiliki
```

| Tabel | Kolom utama |
|---|---|
| `users` | name, email, no_hp, password, role (admin/pelanggan), status_akun (menunggu/diterima/ditolak) |
| `perawatan` | nama, deskripsi, harga, durasi_menit, gambar |
| `reservasi` | user_id, perawatan_id, tanggal, jam, catatan, status (menunggu/diterima/ditolak) |
| `pembayaran` | reservasi_id, bukti_bayar, jumlah, status (menunggu/diterima/ditolak) |
| `pengumuman` | judul, isi, gambar, video_url |
| `notifikasi` | user_id, tipe, judul, pesan, url, dibaca_at, ditoast_at |

Tabel bawaan Laravel (`sessions`, `cache`, `jobs`, dan lainnya) juga ikut dibuat oleh migrasi.

## Alur Penggunaan

```mermaid
flowchart LR
    A[Pelanggan mendaftar] --> B{Admin verifikasi akun}
    B -- Ditolak --> X[Akun ditolak]
    B -- Diterima --> C[Pelanggan login]
    C --> D[Buat reservasi]
    D --> E{Admin verifikasi reservasi}
    E -- Ditolak --> F[Pilih jadwal lain]
    E -- Diterima --> G[Unggah bukti pembayaran]
    G --> H{Admin verifikasi pembayaran}
    H -- Ditolak --> G
    H -- Diterima --> I[Reservasi terkonfirmasi]
```

1. Pelanggan mendaftar. Status akun **menunggu**, dan admin menerima notifikasi.
2. Admin menerima akun. Pelanggan bisa login.
3. Pelanggan membuat reservasi dan admin menerima notifikasi.
4. Admin menerima reservasi dan pelanggan menerima notifikasi.
5. Pelanggan mengunggah bukti pembayaran dan admin menerima notifikasi.
6. Admin memverifikasi pembayaran. Kalau ditolak, pelanggan dapat mengunggah ulang.

## Fitur Real-Time dan Notifikasi

**Pembaruan halaman otomatis.** Halaman dashboard, daftar reservasi, pembayaran, akun, dan pengumuman memeriksa server setiap 5 detik (polling). Kalau ada perubahan, hanya bagian yang berubah yang diperbarui memakai plugin Alpine Morph, sehingga filter dan pencarian yang sedang dipakai tidak hilang. Halaman berisi form sengaja tidak diperbarui otomatis agar isian tidak terganggu. Halaman "Cek Status Pendaftaran" juga diperbarui sendiri saat admin memproses akun.

**Notifikasi dalam aplikasi.** Kejadian penting (akun baru, reservasi baru, bukti pembayaran baru, hasil verifikasi) disimpan di tabel `notifikasi`, lalu ditampilkan sebagai:
- toast yang bisa diklik untuk membuka halaman terkait,
- lonceng di navigasi dengan daftar dan jumlah yang belum dibaca,
- badge angka pada menu admin (Akun, Reservasi, Pembayaran).

**Notifikasi WhatsApp tanpa token.** Setelah pelanggan mendaftar, membuat reservasi, atau mengunggah bukti bayar, muncul pop-up dengan tombol yang membuka `https://wa.me/<nomor admin>?text=<template pesan>`. Setelah admin memverifikasi, muncul tombol serupa untuk mengabari pelanggan. Pesan terkirim saat pengguna menekan kirim di WhatsApp, jadi tidak perlu API pihak ketiga.

## Daftar Route

| Method | URL | Keterangan | Akses |
|---|---|---|---|
| GET | `/` | Landing page | Publik |
| GET | `/status-pendaftaran` | Cek status pendaftaran akun | Publik |
| GET/POST | `/register`, `/login` | Daftar dan masuk | Tamu |
| GET | `/pelanggan/dashboard` | Dashboard pelanggan | Pelanggan |
| GET/POST | `/pelanggan/reservasi` | Daftar dan simpan reservasi | Pelanggan |
| GET | `/pelanggan/reservasi/buat` | Form reservasi | Pelanggan |
| GET/POST | `/pelanggan/reservasi/{id}/pembayaran` | Form dan simpan bukti pembayaran | Pelanggan |
| GET | `/pelanggan/pengumuman` | Daftar pengumuman | Pelanggan |
| GET | `/admin/dashboard` | Dashboard admin | Admin |
| GET, PATCH | `/admin/akun`, `/admin/akun/{id}` | Verifikasi akun | Admin |
| GET, PATCH | `/admin/reservasi`, `/admin/reservasi/{id}` | Verifikasi reservasi | Admin |
| GET, PATCH | `/admin/pembayaran`, `/admin/pembayaran/{id}` | Verifikasi pembayaran | Admin |
| Resource | `/admin/pengumuman` | CRUD pengumuman | Admin |
| GET | `/notifikasi/feed` | Data notifikasi (JSON) | Login |
| POST | `/notifikasi/baca-semua` | Tandai semua dibaca | Login |
| GET | `/notifikasi/{id}` | Buka notifikasi lalu ke halaman terkait | Login |

Daftar lengkap bisa dilihat dengan `php artisan route:list`.

## Struktur Folder

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/                  Controller fitur admin
│   │   ├── Pelanggan/              Controller fitur pelanggan
│   │   ├── Auth/                   Controller autentikasi (Breeze)
│   │   ├── NotifikasiController.php
│   │   └── StatusPendaftaranController.php
│   └── Middleware/
│       ├── RoleMiddleware.php      Otorisasi berdasarkan role
│       └── JagaFlashLive.php       Menjaga pesan flash saat polling
├── Models/                         User, Perawatan, Reservasi, Pembayaran, Pengumuman, Notifikasi
└── Support/WhatsApp.php            Pembuat link WhatsApp dan template pesan
database/
├── migrations/                     Skema database
└── seeders/                        Akun demo dan data perawatan
resources/
├── css/app.css                     Tailwind dan tema butik
├── js/app.js                       Notifikasi, konfirmasi, dan pembaruan real-time
└── views/
    ├── admin/                      Tampilan admin
    ├── pelanggan/                  Tampilan pelanggan
    ├── components/                 Komponen Blade (badge, tombol, notifikasi, dan lainnya)
    ├── layouts/                    Layout aplikasi, tamu, dan navigasi
    ├── errors/                     Halaman error kustom
    └── welcome.blade.php           Landing page
routes/web.php                      Definisi route
docs/screenshots/                   Tangkapan layar untuk README
```

## Keamanan

- Password di-hash (bcrypt) dan semua form dilindungi token CSRF
- Validasi input di sisi server, termasuk jenis dan ukuran file unggahan (gambar, maksimal 2 MB)
- Otorisasi berlapis: middleware role pada grup route, ditambah pengecekan kepemilikan data (pelanggan hanya dapat mengakses reservasi dan pembayarannya sendiri)
- Akun pelanggan yang belum diterima admin tidak dapat login
- Keluaran Blade di-escape secara otomatis untuk mencegah XSS
- File `.env` tidak disertakan di repository

## Skenario Pengujian

Gunakan dua browser (atau satu jendela incognito) agar sesi admin dan pelanggan tidak saling menimpa.

| # | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | Daftar akun baru | Akun berstatus menunggu, admin menerima notifikasi, tombol WhatsApp muncul |
| 2 | Login dengan akun yang belum diterima | Ditolak dengan pesan yang jelas |
| 3 | Admin menerima akun | Status pada halaman Cek Status berubah otomatis, akun dapat login |
| 4 | Reservasi di jadwal yang sama | Ditolak dengan pesan jadwal sudah terisi |
| 5 | Reservasi dengan jam yang sudah lewat | Ditolak dengan pesan jam sudah lewat |
| 6 | Admin menerima reservasi | Pelanggan menerima toast, status berubah, tombol Bayar muncul |
| 7 | Unggah bukti bayar bukan gambar atau lebih dari 2 MB | Ditolak dengan pesan validasi |
| 8 | Admin menolak pembayaran | Pelanggan dapat mengunggah ulang bukti |
| 9 | Pelanggan membuka `/admin/dashboard` | Halaman 403 |
| 10 | Buka URL yang tidak ada | Halaman 404 kustom |
| 11 | Tambah, ubah, dan hapus pengumuman | Berhasil, dengan konfirmasi sebelum menghapus |

## Pemecahan Masalah

| Masalah | Solusi |
|---|---|
| `vendor/autoload.php` tidak ditemukan | Jalankan `composer install` |
| Tampilan polos tanpa gaya | Jalankan `rm -f public/hot` lalu `npm run build` |
| Gambar unggahan tidak tampil | Jalankan `rm -rf public/storage && php artisan storage:link` |
| Muncul 403 padahal login sebagai admin | Sesi tertimpa login pelanggan di browser yang sama. Keluar lalu login ulang, atau pakai browser terpisah |
| Halaman tidak memperbarui otomatis | Pastikan `npm install` dan `npm run build` sudah dijalankan, lalu cek tab Console di browser |
| Video YouTube tidak bisa diputar | Video melarang di-embed. Pakai video publik lain atau file `.mp4` |
| Aplikasi terasa tersendat | Jalankan dengan `PHP_CLI_SERVER_WORKERS=4 php artisan serve` |
| Perubahan `.env` tidak berpengaruh | Jalankan `php artisan config:clear` |

## Version Control

Proyek dikelola dengan Git dan GitHub, branch utama `main`. Pesan commit mengikuti konvensi berikut:

| Awalan | Arti |
|---|---|
| `feat:` | Fitur baru |
| `fix:` | Perbaikan bug |
| `style:` | Perubahan tampilan |
| `refactor:` | Perapian kode tanpa mengubah perilaku |
| `docs:` | Perubahan dokumentasi |
| `chore:` | Pengaturan dan konfigurasi |

Contoh: `feat: tambah notifikasi real-time untuk admin dan pelanggan`.

## Penggunaan Asisten AI

Dalam pengembangan aplikasi ini, pengembang memanfaatkan asisten AI sebagai pendamping belajar dan pembuat contoh kode awal. Kode dipelajari, dijalankan, diuji, dan disesuaikan oleh pengembang, yang bertanggung jawab penuh atas hasil akhir proyek.

| Keterangan | Isi |
|---|---|
| Nama agent / model AI | Free Plan / Normal |
| Penyedia | CLAUDE |
| Tautan percakapan | (https://claude.ai/share/f81ec8fd-07d0-48ab-852f-e7bfb9e79eb5) |
| Periode penggunaan | awal sampai akhir |
| Bentuk bantuan | Perancangan struktur aplikasi, contoh kode Laravel/Blade/JavaScript, tampilan dan tema, penyelesaian error, dan penyusunan dokumentasi |

## Lisensi

Proyek ini dibuat untuk keperluan uji kompetensi dan pembelajaran.

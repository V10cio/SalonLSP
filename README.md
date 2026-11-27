## Cara Menjalankan Aplikasi

### Persyaratan

| Kebutuhan | Versi |
|---|---|
| PHP | 8.3 atau lebih baru (ekstensi: mbstring, xml, pdo_mysql, fileinfo, ctype, openssl) |
| Composer | 2.x |
| Node.js dan npm | Node 18 atau lebih baru |
| MySQL | 8.x (atau MariaDB 10.x) |
| Git | versi terbaru |

### Langkah 1: Siapkan lingkungan

**Windows (Laragon):**
1. Pasang [Laragon Full](https://laragon.org/download/) (sudah berisi PHP, MySQL, Composer, Node.js, dan Git). Pastikan versi PHP 8.3 atau lebih baru.
2. Buka Laragon, klik **Start All** (Apache/Nginx dan MySQL harus hijau).
3. Buka **Terminal** dari Laragon.

**macOS (Homebrew):**
```bash
brew install php@8.3 composer node mysql git
brew services start mysql
```

### Langkah 2: Ambil kode

```bash
git clone https://github.com/V10cio/SalonLSP.git
cd SalonLSP/salon-reservasi
```

### Langkah 3: Pasang dependensi

```bash
composer install
npm install
```

### Langkah 4: Atur environment

```bash
cp .env.example .env          # Windows CMD: copy .env.example .env
php artisan key:generate
```

Buat database kosong bernama `salon_reservasi`.

- **Laragon:** klik kanan ikon Laragon, **MySQL**, **HeidiSQL** (atau buka phpMyAdmin), buat database baru `salon_reservasi` dengan collation `utf8mb4_unicode_ci`.
- **Terminal:**
  ```bash
  mysql -u root -e "CREATE DATABASE salon_reservasi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
  ```

Pastikan isi `.env` sesuai (ubah `DB_PASSWORD` kalau MySQL kamu memakai password):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=salon_reservasi
DB_USERNAME=root
DB_PASSWORD=
```

### Langkah 5: Siapkan database

```bash
php artisan migrate --seed
```

Perintah ini membuat semua tabel dan mengisi data awal (akun demo dan daftar perawatan).

*Alternatif:* impor file SQL siap pakai dengan `mysql -u root salon_reservasi < ../docs/database/salon_reservasi.sql`, lalu lewati `migrate`.

### Langkah 6: Tautan upload dan aset tampilan

```bash
php artisan storage:link
npm run build
```

Di Windows, jalankan `php artisan storage:link` dari terminal yang dibuka sebagai Administrator.

### Langkah 7: Jalankan

```bash
php artisan serve
```

Buka **http://127.0.0.1:8000** di browser.

### Akun demo

| Peran | Email | Password |
|---|---|---|
| Admin | admin@salon.test | password |
| Pelanggan | pelanggan@salon.test | password |

### Media tambahan (opsional)

Agar landing page menampilkan foto dan video, letakkan file berikut. Tanpa file ini aplikasi tetap berjalan dengan latar dan ikon bawaan.

- `public/media/hero.mp4`: video latar hero
- `public/images/hero.jpg`: gambar hero cadangan
- `public/images/perawatan/`: `potong-rambut.jpg`, `creambath.jpg`, `facial.jpg`, `manicure-pedicure.jpg`, `hair-coloring.jpg`

### Mencoba alur aplikasi

1. Klik **Daftar**, buat akun pelanggan baru, lalu cek halaman **Cek Status** (status: menunggu).
2. Login admin, buka **Akun**, lalu **Terima** akun tersebut.
3. Login pelanggan, buat **Reservasi**.
4. Login admin, **Terima** reservasi.
5. Login pelanggan, klik **Konfirmasi Pembayaran**, unggah gambar bukti transfer.
6. Login admin, buka **Pembayaran**, lalu **Terima**.
7. Admin menambah **Pengumuman** (dengan gambar dan link video YouTube), dan pelanggan melihatnya.

### Pemecahan Masalah

| Masalah | Solusi |
|---|---|
| `vendor/autoload.php` tidak ditemukan | Jalankan `composer install` |
| `No application encryption key` | Jalankan `php artisan key:generate` |
| `SQLSTATE[HY000] [2002] Connection refused` | MySQL belum menyala. Jalankan MySQL (Start All di Laragon atau `brew services start mysql`) |
| `Access denied for user` atau `Unknown database` | Periksa `DB_USERNAME`, `DB_PASSWORD`, dan `DB_DATABASE` di `.env`, lalu pastikan database sudah dibuat |
| Tampilan polos tanpa gaya | Jalankan `npm run build`, hapus `public/hot` jika ada, lalu hard refresh browser |
| Gambar unggahan tidak tampil | Jalankan `php artisan storage:link` |
| Perubahan `.env` tidak terbaca | Jalankan `php artisan config:clear` |
| Port 8000 sedang dipakai | Jalankan `php artisan serve --port=8001` |

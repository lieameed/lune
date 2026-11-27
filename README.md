# LUNE Bakery 🥐

LUNE adalah aplikasi web toko bakery yang dibuat dengan Laravel. Pengunjung dapat melihat menu, mengelola keranjang, dan mencoba alur checkout. Admin dapat memublikasikan produk melalui halaman khusus.

> **Catatan demo:** Checkout tidak memproses pembayaran sungguhan. Riwayat pesanan disimpan di session, bukan sebagai data order permanen. Formulir custom order menampilkan konfirmasi, tetapi belum menyimpan permintaan ke database atau mengirim email.

## Fitur

- **Halaman toko:** Beranda, cerita LUNE, katalog, filter kategori, dan detail produk.
- **Akun:** Registrasi, login, dan logout. Pengunjung tetap dapat melihat menu, menggunakan keranjang, dan checkout.
- **Keranjang:** Tambah, ubah jumlah, dan hapus produk. Jumlah setiap produk dibatasi 1–99.
- **Checkout demo:** Pilih metode pembayaran dan lihat ringkasan konfirmasi; tidak ada pembayaran atau tagihan sungguhan.
- **Riwayat pesanan:** Menampilkan maksimal 20 pesanan terakhir yang tersimpan di session browser saat ini; bukan riwayat permanen yang terhubung ke akun.
- **Custom order:** Mengirim detail pesanan kue khusus dengan validasi nomor telepon Indonesia dan tanggal minimal tiga hari sebelumnya. Konfirmasi hanya berupa preview.
- **Publikasi produk oleh admin:** Nama, kategori, deskripsi, harga, dan foto produk wajib diisi. Foto yang diterima JPG, JPEG, PNG, atau WebP dengan ukuran maksimal 4 MB.

## Teknologi

- PHP 8.3+
- Laravel 13
- MySQL
- Tailwind CSS 4
- Vite 8
- Pest 5

## Instalasi Lokal

Pastikan PHP, Composer, Node.js/npm, dan MySQL sudah tersedia.

```bash
git clone https://github.com/lieameed/lune.git
cd lune
```

Di Windows PowerShell, salin konfigurasi contoh jika `.env` belum ada:

```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
```

Lalu instal dependensi dan buat application key:

```bash
composer install
npm install
php artisan key:generate
```

### Konfigurasi Database

`.env.example` sudah menggunakan MySQL dengan nama database `toko_kue`. Pastikan `.env` memakai kredensial MySQL lokal yang benar. Database `toko_kue` harus sudah ada sebelum migrasi dijalankan; jika belum ada, buat satu kali melalui phpMyAdmin atau MySQL.

Jika database sudah tersedia, jalankan migrasi. Tambahkan `--seed` untuk membuat akun admin demo juga, lalu siapkan penyimpanan foto:

```bash
php artisan migrate --seed
php artisan storage:link
```

`php artisan migrate` saja sudah cukup untuk membuat tabel, tetapi tidak membuat akun admin demo. Opsi `--seed` menjalankan `DatabaseSeeder` setelah migrasi. Untuk menjalankan seeder saja tanpa migrasi:

```bash
php artisan db:seed --class=DatabaseSeeder
```

Seeder membuat akun admin demo berikut dengan password awal `password`. Gunakan hanya untuk pengembangan lokal; jangan jalankan seeder ini di production.

| Nama | Email |
|---|---|
| Lieameed | `lieameed@lune.test` |
| Maru | `maru@lune.test` |
| Mikel | `mikel@lune.test` |

### Menjalankan Aplikasi

Jalankan server Laravel, queue listener, dan Vite secara bersamaan:

```bash
composer run dev
```

Buka URL yang ditampilkan oleh Laravel di browser. Hentikan proses dengan `Ctrl+C`.

Untuk membuat aset produksi:

```bash
npm run build
```

## Peran dan Alur Sistem

1. Pengunjung dapat membuka katalog, memfilter produk berdasarkan kategori, dan melihat detailnya.
2. Pengunjung dapat memasukkan produk ke keranjang atau langsung memulai checkout dari detail produk.
3. Checkout meminta nama, nomor telepon, alamat, dan metode pembayaran. Konfirmasi hanya simulasi; aplikasi tidak menghubungi payment gateway.
4. Pesanan demo muncul di halaman **Orders** selama data session masih tersedia.
5. Pengguna dapat mengirim permintaan custom order melalui halaman **Custom orders**. Saat ini permintaan tidak disimpan sebagai record permanen.
6. Admin yang sudah login dapat membuka `/pages/add` untuk memublikasikan produk. Upload foto wajib divalidasi kembali oleh server.

## Database Singkat

- `users`: `id` adalah primary key; `email` memiliki unique constraint; `role` memiliki index non-unique.
- `products`: `id` adalah primary key; `user_id` adalah foreign key ke `users.id` dengan cascade saat user dihapus; `category` memiliki index non-unique; `price` menggunakan `DECIMAL(10,2)`.
- Data checkout/order dan custom order belum memiliki tabel khusus. Riwayat checkout saat ini disimpan dalam session, sedangkan custom order hanya menghasilkan pesan konfirmasi.
- Kolom database `products.image_path` masih nullable untuk kompatibilitas data; endpoint publikasi produk mewajibkan upload foto melalui validasi aplikasi.

## Struktur Proyek

```text
app/
├── Http/
│   ├── Controllers/   # Auth, cart, custom order, produk, dan halaman
│   └── Requests/      # Validasi form
├── Models/            # User dan Product
└── Providers/
database/
├── factories/
├── migrations/
└── seeders/
resources/
├── css/app.css
├── js/app.js
└── views/
    ├── components/
    └── pages/         # Beranda, katalog, detail, cart, checkout, history, dan lainnya
routes/
└── web.php
tests/
└── Feature/
```

## Menjalankan Test

```bash
php artisan test --compact
```

Suite test menggunakan SQLite in-memory; pastikan ekstensi PHP `pdo_sqlite` aktif.

## Kontribusi

Kontribusi untuk perbaikan bug dan pengembangan fitur dipersilakan. Buat branch terpisah, gunakan commit message yang jelas, dan ajukan Pull Request untuk direview.

## Lisensi

Metadata proyek mendeklarasikan lisensi MIT di `composer.json`.

## Anggota Kelompok

1. Marvin Alfredo
2. Michael Leonardo
3. Venan Sebastian Budianto

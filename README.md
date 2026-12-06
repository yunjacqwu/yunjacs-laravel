# YUNJACS Shoe Shop (Laravel)

Toko sepatu online YUNJACS (SHOE), dimigrasikan dari PHP murni ke Laravel 13 dengan Blade dan Tailwind CSS v4.

Proyek ini sedang dimigrasikan secara bertahap. Status lengkap dan keputusan yang masih terbuka ada di [docs/MIGRATION.md](docs/MIGRATION.md).

## Fitur

**Toko (publik)**
- Beranda, Shop dengan pagination, detail produk, About, dan Contact.
- Tamu melihat tombol Login dan Register di header.

**Akun pengguna (perlu login)**
- Login dan register, dengan splash dan animasi dari versi lama.
- Keranjang: tambah, ubah jumlah, dan hapus produk.
- Checkout: pesanan dibuat dalam satu transaksi, stok dikurangi, dan keranjang dikosongkan.
- Profil, riwayat pesanan, detail pesanan, dan settings (akun, alamat billing, password).

**Admin (role `admin`)**
- Dashboard, produk, kategori, pesanan, dan user di `/admin`.

## Teknologi

- PHP 8.5 dan Laravel 13
- Blade, Tailwind CSS v4 lewat Vite
- MariaDB atau MySQL

## Menjalankan secara lokal

Kebutuhan: PHP 8.5, Composer, Node.js, dan MariaDB atau MySQL (misalnya dari XAMPP).

```bash
# 1. Install dependency
composer install
npm install

# 2. Siapkan file environment, lalu isi koneksi database
cp .env.example .env
php artisan key:generate

# 3. Build aset (atau jalankan `npm run dev` untuk mode pengembangan)
npm run build

# 4. Jalankan server
php artisan serve
```

Buka `http://127.0.0.1:8000`.

### Catatan database

- Aplikasi ini memakai database `toko_online` dari proyek PHP lama. Skemanya belum dibuat ulang dengan migrasi Laravel.
- Jangan jalankan `php artisan migrate` ke database itu sebelum skemanya ditinjau. Migrasi default Laravel (`users`, `cache`, `jobs`) bisa bentrok dengan tabel yang sudah ada.
- `SESSION_DRIVER=database` membutuhkan tabel `sessions`. Kalau tabel itu belum ada, pakai `SESSION_DRIVER=file`.
- Jangan commit file `.env`. Password database hanya disimpan di `.env` lokal.

## Struktur singkat

- `app/Http/Controllers/`: controller untuk toko, auth, cart, checkout, profil, dan admin (`Admin/`).
- `app/Support/`: logika bersama untuk billing dan riwayat pesanan.
- `resources/views/`: halaman Blade. Header dan footer ada di `partials/`.
- `resources/css/app.css`: token desain (`@theme`), gaya header, dan gaya halaman.
- `public/img/` dan `public/uploads/`: gambar statis dan gambar produk.

## Dokumentasi

- [docs/MIGRATION.md](docs/MIGRATION.md): rencana migrasi, status per halaman, dan keputusan yang belum final.

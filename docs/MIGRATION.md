# Migration: PHP storefront → Laravel + Blade + Tailwind

Written for: the owner and the next Claude session that continues this migration.

## Tujuan

Memindahkan toko sepatu (SHOE) dari PHP murni (mysqli, include manual, CSS per halaman) ke Laravel dengan Blade dan Tailwind. Tampilan mengikuti Figma yang ada di `design/` di proyek lama. Proyek ini juga untuk belajar.

## Dua proyek

| | Lama (PHP) | Baru (Laravel) |
|---|---|---|
| Folder | `C:\xampp\htdocs\yunjacs-shoe-website` | `C:\Users\bry\projects\yunjacs-laravel` |
| Repo | `yunjacqwu/yunjacs-shoe-website` (branch `main`) | `yunjacqwu/yunjacs-laravel` (private, branch `main`) |
| Commit terakhir | `0289259` | `bf1bf65` |
| Status | Tetap jalan, dipakai sebagai referensi dan cadangan | Sedang dimigrasi |

Jangan ubah proyek lama kecuali diminta. Ada perubahan di `config.php` dan `web/includes/footer.php` di proyek lama yang bukan dari migrasi ini. Jangan di-commit dengan sengaja.

## Lingkungan

- Laravel 13.45, PHP dari XAMPP (`C:\xampp\php\php.exe`, PHP 8.5). Di Git Bash, `php` tidak ada di PATH, jadi pakai path lengkapnya.
- Composer tidak terpasang secara sistem. Gunakan `C:/Users/bry/bin/composer.phar` lewat PHP XAMPP.
- Node untuk Vite. `npm install` sudah dijalankan.
- Jalankan dengan `php artisan serve` dan `npm run dev` di dua terminal.

## Database

- `.env` menunjuk ke MariaDB 10.11, database `toko_online`, user `root`. Password ada di `.env` saja.
- `.env` sudah di-ignore git. Jangan pernah commit `.env`. Yang di-commit hanya `.env.example`.
- Tes koneksi berhasil (78 tabel).

**Peringatan:** jangan jalankan `php artisan migrate` ke `toko_online` sebelum skema ditinjau. Migrasi default Laravel (`users`, `cache`, `jobs`) akan mencoba membuat tabel yang mungkin sudah ada atau berbeda bentuknya. Migrasi default sebelumnya hanya jalan di SQLite, bukan di database ini.

Migrasi 002–005 di proyek lama belum diketahui statusnya di database. Cek dulu sebelum menambah migrasi baru.

## Yang sudah selesai

1. **Kerangka Laravel** di folder baru, dengan `.env` ke `toko_online`.
2. **Database tersambung.** Nama database di langkah awal sempat salah (`yunjacs`), sudah diperbaiki ke `toko_online`.
3. **Tailwind v4 lewat Vite.** Sudah ada di skeleton Laravel 13. Build berhasil.
4. **Token desain** di `resources/css/app.css` (`@theme`):
   - Warna: `accent` #097642, `accent-dark` #054d2a, `danger` #ef3636, `ink` #1c1c1c, `muted` #6b6b6b, `line` #ececec.
   - Font: Montserrat (via Bunny, bobot 400–800), di `vite.config.js`.
   - Variabel warna hanya muncul di CSS hasil build saat dipakai di markup.
   - Font belum termuat sampai ditambah `{{ Vite::fonts(['montserrat']) }}` di layout (alias harus huruf kecil). Ditemukan saat langkah 6.
5. **Layout bersama:**
   - `resources/views/layouts/app.blade.php`: kerangka HTML, `@vite`, `@yield('title')` dan `@yield('content')`.
   - `resources/views/partials/header.blade.php`: logo dan link Home, Shop, About, Contact, keranjang, profil.
   - `resources/views/partials/footer.blade.php`: isi footer lama dengan kelas Tailwind.
   - `public/img/`: `shoe-logo.svg` dan `pay/`.

## Belum dipindah dari header lama

- **Dropdown Category** yang diambil dari tabel `categories`. Butuh model dan query.
- **Menu mobile** (hamburger). Saat ini menu selalu tampil dan mungkin sempit di HP.
- **Tinggi header** sekarang mengikuti proyek lama (69px), atas permintaan pemilik untuk menyamakan dengan folder lama. Figma 87px tidak dipakai.
- **Info kontak di footer** masih placeholder (`Jl. Contoh No. 123`) seperti versi lama.

6. **About** (`/about`):
   - `resources/views/about.blade.php` memakai layout bersama, markup dari `web/about.php`, dan kelas Tailwind (arbitrary value untuk crop foto dan ukuran dari `about.css`).
   - Foto `ab 1.jpg`, `ab 2.jpg`, `ab 3.jpg` dan `b1.jpg` ada di `public/img/`.
   - Route: `Route::view('/about', 'about')->name('about');`.
   - Diverifikasi: HTML hasil render, aset 200, CSS hasil build berisi kelas yang dipakai, screenshot desktop 1440px dibandingkan dengan `design/About.png`. Hasilnya sesuai, kecuali yang di bagian "Belum dipindah" dan "Keputusan".
   - Belum diuji: mobile. Testimoni masih placeholder.

7. **Contact** (`/contact`):
   - `resources/views/contact.blade.php`, markup dari `web/contact.php`, kelas Tailwind dari `web/contact.css`.
   - Route: `Route::view('/contact', 'contact')->name('contact');`.
   - Diverifikasi: HTML hasil render (judul, 3 input, 3 baris kantor, iframe peta 600×300), aset 200, CSS hasil build, dan screenshot desktop 1440px dibandingkan dengan `design/Contact.png`.
   - Form belum punya penerima, sama seperti versi lama. `onsubmit="event.preventDefault()"` mencegah halaman reload dan pesan tidak dikirim atau disimpan. Keputusan: ke mana pesan dikirim (email, tabel database, atau dihapus dulu).
   - Peta Google di-embed dari versi lama. Di lingkungan tes tanpa internet, isi peta tidak tampil. Ukuran kotak sudah benar.
   - Belum diuji: mobile.

8. **Shop** (`/shop`):
   - `app/Http/Controllers/ShopController.php` membaca tabel `products` (16 baris) dengan `paginate(16)`. Halaman diambil dari `?page=`, seperti versi lama.
   - `resources/views/shop.blade.php`: markup dari `web/shop.php`, kartu produk dari `products.css`, pagination dari `shop.css`.
   - Gambar produk: folder `adminpanel/uploads/product/` (37 file) disalin ke `public/uploads/product/`.
   - Route: `Route::get('/shop', [ShopController::class, 'index'])->name('shop');`.
   - Diverifikasi: 16 kartu, 16 gambar 200, harga tampil apa adanya (kolom `price` berupa teks), pagination diuji dengan paginator palsu 2 halaman, screenshot desktop dibandingkan dengan `design/Shop.png`.
   - Tautan produk masih `/product-detail?name=...` (bentuk URL lama). Halamannya belum dibuat, jadi tautan akan 404 sampai langkah 9.
   - Pagination hanya muncul jika produk lebih dari 16. Figma menampilkan 2 halaman, tapi database baru punya 16 produk.
   - Belum diuji: mobile.

9. **Detail produk** (`/product-detail?name=...`):
   - `app/Http/Controllers/ProductController.php`: cari produk berdasarkan `name` (bukan id, seperti versi lama). Nama tidak dikenal atau tidak ada, redirect ke `/shop`. Produk unggulan: 4 produk berikutnya dengan id lebih besar, lalu kembali ke awal.
   - `resources/views/product-detail.blade.php`: ukuran 40–44 dan jumlah (maks = stok) dipilih di sisi klien. Tidak ada tabel ukuran di database.
   - `resources/views/partials/product-card.blade.php`: kartu produk sekarang dipakai bersama oleh shop dan detail.
   - Diverifikasi: detail produk Yeezy Boost (stok 3) 200 dengan 5 tombol ukuran; produk unggulan sama dengan Figma (Air Force 1, AJ1 Multi Color, Yeezy Zebra, Dunk Low); wrap-around dari produk id 37 benar; nama kosong, tidak dikenal, dan array redirect ke shop; 5 gambar 200; screenshot dibandingkan dengan `design/Detail Prod.png`.
   - **Belum bisa diuji:** Add To Cart. Tombol mengirim POST ke `/cart/add`, dan route itu baru dibuat di langkah 10. Sampai itu ada, klik akan menampilkan "Gagal menambahkan ke keranjang". Di langkah 10: buat route dengan CSRF (layout belum punya `csrf-token` meta), lalu tentukan apakah respons 200 memakai redirect ke `/cart`.
   - **Belum diuji:** tampilan stok 0 (tombol "Out of stock"). Tidak ada produk dengan stok 0 di database.
   - Deskripsi produk "Yeezy Boost 350 V2 Bred" memuat `-` sebagai `small_description`. Ini data, bukan bug tampilan.
   - Belum diuji: mobile.

10. **Login dan Register** (dikerjakan lebih dulu, atas keputusan pemilik, karena keranjang butuh login):
   - `AuthController`: login memakai `Auth::attempt` dengan hash bcrypt yang sudah ada di tabel `users`. Pesan gagal login sama untuk email dan password salah. Register memakai aturan dari `register.php` lama (nama, telepon, email, dan password harus unik, plus `min:8` dan konfirmasi). Logout memakai POST.
   - `App\Models\User`: `UPDATED_AT = null` karena tabel tidak punya `updated_at`. `phone` dan `role` masuk fillable.
   - `.env`: `SESSION_DRIVER` diubah dari `database` ke `file`. Tabel `sessions` belum ada, dan migrasi ke `toko_online` masih ditahan. Ini perubahan lokal di `.env` yang tidak di-commit.
   - Diverifikasi: halaman 200, login gagal menampilkan pesan, POST tanpa token ditolak 419, register dengan password tidak sama tidak menulis ke database, register sukses menulis satu baris, login sukses, tamu yang membuka `/login` saat sudah login diarahkan ke `/`, logout sukses. Akun uji dihapus lagi (jumlah user kembali 2).
   - Splash, slideshow login (`login.png` dan `login1–4.jpg`), fade-in/fade-out, dan state "Login berhasil" sudah dipindah. Register juga lewat splash. Admin masuk ke `/admin` tanpa animasi.

11. **Keranjang** (`/cart`, `/cart/add`, `/cart/remove`, `/cart/update`), semua butuh login:
   - `CartController`: tambah ke keranjang memvalidasi ukuran (40–44), jumlah (min 1, maks stok), dan keberadaan produk. Nama, gambar, dan harga diambil dari database. Hapus dan ubah jumlah hanya menyentuh baris milik user yang login. Ubah jumlah dibatasi stok (minimal 1), seperti versi lama.
   - `resources/views/cart.blade.php`: tabel, voucher (stub, seperti versi lama), dan total. Tombol checkout menuju `/checkout`, yang belum dibuat.
   - Tombol Add To Cart di halaman detail mengirim token CSRF dari meta `csrf-token` (ditambahkan di layout). Tamu yang klik dibawa ke halaman login.
   - Diverifikasi: guest ke `/cart` dapat 302 ke login; POST tanpa token 419; POST dengan token sebagai tamu 401 JSON.
   - **Diverifikasi di database uji `toko_online_test`** (struktur `users` dan `cart` dari `toko_online`, data `products` disalin; tidak ada data user asli): register, login, tambah (204), ukuran salah (422), melebihi stok (422), produk tidak ada (404), ubah jumlah dibatasi stok (204, qty 3, subtotal 19.497.000), jumlah 0 (422), ubah atau hapus baris user lain (404 untuk ubah, baris tetap ada setelah hapus), hapus baris sendiri (204), dan halaman keranjang kosong dan berisi. Semua 18 cek lulus.
   - Server tes dijalankan dengan `DB_DATABASE=toko_online_test` sebagai variabel lingkungan, jadi `.env` tidak berubah. `toko_online` tetap cart=1, users=2.
   - Database `toko_online_test` masih ada di MariaDB dan boleh dihapus kapan saja.
   - Versi lama tidak menggabungkan baris untuk produk yang sama. Setiap tambah membuat baris baru. Perilaku itu dipertahankan di sini.

12. **Checkout** (`/checkout`, `POST /checkout`, `/order-success?code=...`), semua butuh login:
   - `CheckoutController`: validasi di server dengan pesan Bahasa Indonesia seperti versi lama. Field pengiriman hanya diperiksa jika "Ship to a different address" dicentang. Form diisi dari data akun saat pertama kali dibuka.
   - Pembuatan pesanan dalam satu transaksi: baris keranjang dikunci, stok dikurangi dengan syarat `quantity >= jumlah`, satu baris `orders` per item, lalu keranjang dikosongkan. Kalau satu item kurang stok, semua dibatalkan.
   - Kode pesanan: yymmdd dan enam digit acak, dicek unik.
   - Halaman sukses hanya bisa dilihat pemilik pesanan. Tamu lain diarahkan ke shop.
   - Daftar provinsi pindah ke `config/provinces.php`.
   - Tampilan: tidak ada desain Figma untuk checkout, jadi mengikuti `checkout.css` lama dengan layout sendiri (bar dan footer).
   - **Diverifikasi di database uji `toko_online_test`** (tabel `orders` disalin strukturnya dari `toko_online`): validasi salah tidak membuat pesanan. Pesanan valid membuat dua baris dengan kode yang sama, stok berkurang (21: 3→2, 22: 2→0), keranjang kosong, halaman sukses menampilkan Rp10.697.000. Pemilik lain diarahkan ke shop. Stok kurang di tengah jalan membatalkan semua (jumlah pesanan dan stok tidak berubah, keranjang tetap). Alamat pengiriman berbeda tersimpan di kolom yang benar. Keranjang kosong ditolak dengan pesan error. Pesan error dan input lama tampil di halaman.
   - `toko_online` tidak diubah: orders=3 (sudah ada sebelumnya), cart=1, users=2.
   - Tombol "Done" di halaman sukses menuju `/` (halaman beranda belum dibuat).
   - Pembayaran bank dan MBanking hanya mencatat metode, sama seperti versi lama. Tidak ada gateway.
   - **Belum diuji:** tampilan di browser (form dan toggle alamat pengiriman lewat JavaScript), dan mobile.

13. **Profile, Orders, Order details, Settings** (`/profile`, `/orders`, `/order-details?code=...`, `/settings`), semua butuh login:
   - `ProfileController`: dashboard dengan kartu akun, kartu billing, dan 6 pesanan terbaru. Billing jatuh ke data akun sampai disimpan di Settings.
   - `OrderController`: daftar per checkout (`order_code`), 12 per halaman, `?page=` dengan batas halaman. Detail hanya untuk pemilik; kode lain diarahkan ke `/orders`. Alamat billing kosong memakai alamat pengiriman, seperti versi lama.
   - `SettingsController`: tiga form, masing-masing dengan error bag sendiri. Akun: nama, email, telepon, dan foto (JPG/PNG/WebP, maksimal 2 MB, nama acak, foto lama dihapus). Billing: aturan yang sama dengan checkout. Password: cek password saat ini, minimal 8 karakter, konfirmasi harus sama, session diperbarui.
   - `App\Support\BillingForm` dan `App\Support\OrderHistory` dipakai bersama checkout dan halaman akun. Aturan billing pindah dari `CheckoutController`. Batas email billing sekarang 191 karakter (sebelumnya 255 di checkout, mengikuti Settings lama).
   - Banner akun memakai gambar skyline (`public/img/account-banner.jpg`, salinan dari `img/banner/b1 1.jpg`).
   - Partial baru: `account-banner`, `account-nav` (Log-out memakai POST dengan CSRF), `order-table`, `form-notice`, `password-field`.
   - Foto profil disimpan di `public/uploads/avatars`. Folder lama `uploads/avatars` di proyek lama kosong, jadi tidak ada yang perlu disalin.
   - Diverifikasi di `toko_online_test` lewat HTTP: profil (6 pesanan), daftar (12 + 1, halaman 9 dijepit ke 2), detail (200, alamat billing jatuh ke pengiriman, pesanan milik orang lain ke `/orders`), tamu ke `/settings` ke login, update akun, email duplikat ditolak, foto diterima lalu diganti (file lama terhapus), foto 2,7 MB dan file teks ditolak, billing salah dan benar, password salah, tidak cocok, terlalu pendek, berhasil (password lama gagal login, password baru berhasil), POST tanpa token 419. Validasi checkout juga diuji ulang setelah refactor.
   - Screenshot 1440px dibandingkan dengan `design/Profile.png` dan `design/OrderDetails.png`. Sesuai. Tracker dan sidebar diperbaiki setelah screenshot pertama.
   - **Belum diuji:** status `onway` dan `completed` (pesanan uji hanya `process`, karena tes tidak menulis langsung ke database). Mobile. Tabel pesanan di HP memakai scroll horizontal, bukan kartu bertumpuk seperti CSS lama.
   - Akun uji `tes-akun@example.test` dan `dup@example.test` beserta 13 pesanan ada di `toko_online_test`. Boleh dihapus kapan saja.
   - `public/build` dibangun ulang dengan `npm run build` (folder ini di-ignore git).

14. **Admin panel** (`/admin`, hanya role `admin`). Dipindah dari `adminpanel/` ke Laravel dengan Tailwind. Halamannya: Dashboard (4 angka), Products (daftar, tambah, ubah, hapus, upload gambar), Categories (daftar, tambah, ubah, hapus), Orders (daftar semua baris pesanan), Users (daftar, tambah, ubah termasuk role, hapus).
   - `EnsureAdmin` (alias `admin`): tamu ke login, user biasa 403. Login admin langsung ke `/admin`.
   - Aturan dari `code.php` lama dipertahankan: status dan trending disimpan `1`/`0`; harga tetap teks dengan titik (`6.499.000`); password user kosong saat ubah berarti tidak diganti.
   - Perubahan kecil: status yang di versi lama salah membaca kolom `quantity` sekarang membaca kolom `status`. Hapus user sendiri ditolak. Pesan sukses pindah ke halaman daftar, bukan kembali ke form. Tidak ada paginasi. Cek email tersedia lewat AJAX dihapus, validasi unik dilakukan saat submit.
   - Status produk (Show/Hide) dan trending kategori tidak dibaca oleh toko, sama seperti versi lama.
   - Diverifikasi: semua 11 view admin dirender dengan data palsu (tanpa tulis DB). Tamu ke `/admin` dapat 302 ke login. User biasa dapat 403 di semua halaman admin.
   - Diuji dengan login admin di `toko_online_test` (role `tes-akun@example.test` diubah ke `admin`, hanya di database uji): Dashboard, Products, Orders, Users, dan form tambah user/kategori, semua 200. Pengecekan 404 dan 403 juga sesuai. **Belum diuji:** tulis data (tambah/ubah/hapus, upload gambar). `categories` tidak ada di `toko_online_test`, jadi halaman produk baru dan daftar kategori memberi 500 di sana. Di `toko_online` tabel itu ada (4 baris).

15. **Home** (`/`). Menggantikan welcome bawaan Laravel. Isinya: hero (gambar Yeezy, teks, tombol Shop), Featured Products (8 produk pertama), banner Repair Service, New Arrivals (8 produk berikutnya), dua promo box, dan tiga tile promo. Kartu produk memakai `partials/product-card`.
   - Route `/` memakai `HomeController@index`. `welcome.blade.php` dihapus.
   - Gambar dari `img/home` dan `img/banner` (b2, b4, b7, b10, b17, b18) disalin ke `public/img`.
   - Diverifikasi: 200 untuk `/`, 16 kartu produk, semua aset memberi 200. Screenshot 1440px dibandingkan dengan `design/Home.png`: sesuai, setelah box promo dan tile diperbaiki.
   - Perbedaan dari versi lama: halaman ini publik (versi lama mengarahkan ke login). Produk diurutkan berdasarkan id, karena versi lama tidak memakai ORDER BY. Animasi muncul bertahap (`arrive`) tidak dibawa. Judul tile promo dibuat sederhana (satu ukuran).
   - **Belum diuji:** mobile.

## Catatan verifikasi

- Halaman yang memakai session gagal dengan 500 karena driver `database` dan tabel `sessions` belum ada di `toko_online`. Tes dijalankan dengan `SESSION_DRIVER=file php artisan serve`, tanpa mengubah `.env`. Keputusan driver session ada di bagian "Keputusan".
- Halaman About lama (`web/about.php`) mengarahkan ke login jika belum login. Versi Laravel dibuat publik, sesuai urutan di dokumen ini. Konfirmasi ke pemilik.

## Langkah berikutnya

**Langkah berikutnya:** samakan UI sisi user dengan folder lama (header, footer, hover sudah dipindah; sisa: halaman per halaman dan mobile), lalu tes tulis di admin panel. Langkah 13 dan 14 sudah dikerjakan.

**Urutan halaman sesudah About:** Contact → Shop → Detail produk → Cart → Checkout → Login/Register → Profile, Orders, Order details, Settings → Admin panel.

Halaman yang butuh login dikerjakan belakangan. Sistem login di proyek lama memakai `$_SESSION['login']`, `user_id`, dan `role`. Di Laravel, ini akan dipindah ke auth Laravel, dan itu perlu keputusan sendiri.

## Aturan kerja

- Commit dan push hanya saat pemilik meminta "commit dan push".
- Jangan tambahkan `Co-Authored-By` di pesan commit.
- Jangan commit `.env`, `config.php`, atau `web/includes/footer.php`.
- Verifikasi: render layout atau halaman lewat `tinker` atau browser, lalu bandingkan dengan versi lama. Untuk layout, cek HTML hasil render dan CSS hasil build.
- Uji mobile belum dilakukan untuk halaman mana pun.

## Keputusan yang masih terbuka

1. ~~Tinggi header: ikuti Figma (87px) atau proyek lama (69px).~~ Diputuskan: proyek lama (69px).
2. Ekstensi PHP `intl` belum aktif di XAMPP. Laravel memakainya untuk beberapa fungsi format. Mengaktifkannya berarti mengubah `C:\xampp\php\php.ini` yang juga dipakai situs lama.
3. Testimoni di About masih teks placeholder. Carousel di About belum dibuat.
4. ~~Admin panel: tetap terpisah atau ikut dipindah.~~ Diputuskan: dipindah ke Laravel (lihat langkah 14).
5. Session: `.env` memakai driver `database`, tapi tabel `sessions` belum ada. Pilih: buat migrasi session (setelah skema ditinjau), atau pakai `file` untuk sementara.
6. Shop lama juga mengarahkan ke login jika belum login. Versi Laravel dibuat publik, sama seperti About dan Contact.
7. ~~Upload produk~~ Terselesaikan dengan langkah 14: admin Laravel menulis ke `public/uploads/product`. Catatan lama: admin panel masih menulis ke `C:\xampp\htdocs\yunjacs-shoe-website\adminpanel\uploads\product`. Gambar di `public/uploads/product` adalah salinan. Produk baru tidak muncul di Laravel sampai ada keputusan (symlink, admin dipindah, atau sinkronisasi).

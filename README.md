# FERVENT APPAREL — Full-Stack Luxury Fashion E-Commerce

**FERVENT APPAREL** adalah platform *e-commerce* fashion modern berbasis **Laravel 13**, **Tailwind CSS v4**, dan **Alpine.js** yang dirancang dengan arsitektur *server-authoritative*, integrasi pembayaran otomatis **Midtrans (Core API & Snap)**, kalkulasi ongkos kirim **RajaOngkir**, serta penyimpanan media cloud **Supabase Storage (S3-compatible)** dan database **PostgreSQL**.

> **Live Demo:** `https://fervent-apparel.onrender.com` *(Render Docker + Supabase)*

---

## Fitur Utama

### Storefront & Pengalaman Pelanggan
- **Katalog & Kurasi Koleksi:** Halaman beranda editorial, koleksi **Women**, **Men**, **New Release**, dan **Flash Sale** lengkap dengan filter kategori, *trend style*, bahan, rentang harga, ukuran, dan pengurutan.
- **Keranjang Belanja & Combine Fashion:** Sinkronisasi keranjang berbasis database (terisolasi per akun & ter-reset saat logout) serta fitur *mix-and-match* pakaian.
- **Checkout & Pembayaran Otomatis (Midtrans):**
  - Mendukung **QRIS Real-Time**, **Virtual Account** (BCA, Mandiri Bill Payment, BNI, BRI, Permata), **Kartu Kredit/Debit (3D-Secure)**, **COD**, serta penukaran **Poin Belanja**.
  - Validasi harga, stok (dengan *database row-level locking* anti-*overselling*), ongkos kirim, biaya layanan, dan voucher promo sepenuhnya di sisi server.
  - Verifikasi status transaksi otomatis melalui **Midtrans Webhook** (validasi SHA-512 signature & kecocokan `gross_amount`) dan *polling* status langsung.
- **Manajemen Alamat & Profil:** Buku alamat pengiriman (maksimal 3 alamat per pengguna dengan pin koordinat **Leaflet.js**), pelacakan riwayat pesanan, dan **Ulasan Produk** terverifikasi.
- **Retur Barang & Refund Poin:** Alur pengajuan retur oleh pelanggan dengan unggah bukti foto, persetujuan admin, dan pengembalian dana ke rekening/e-wallet atau **Poin Belanja** secara atomik & idempoten.
- **Virtual Try-On AI:** Integrasi **Decart AI (`lucy-vton-latest`)** menggunakan *ephemeral client token*.
- **Autentikasi & Keamanan:** Registrasi dengan verifikasi email, login **Google OAuth 2.0**, lupa sandi berbasis OTP, proteksi brute-force (*rate limiting*), anti-IDOR, dan proteksi XSS.

### Admin & Owner Backoffice
- **Manajemen Produk & Diskon:** CRUD produk, konversi otomatis gambar upload ke format **WebP** (`ImageService`), galeri multi-foto, upload video produk, dan kalkulasi diskon persentase otomatis.
- **Manajemen Stok & Varian SKU:** Pengelolaan varian ukuran, warna, dan stok fisik per produk.
- **Manajemen Pesanan, Retur, Kategori & Pelanggan:** Pembaruan status pesanan dan nomor resi, kurasi kategori style/gender, pengelolaan status aktif pelanggan, dan penyesuaian poin reward.
- **Laporan Keuangan (Admin & Owner):** Ringkasan penjualan terproteksi role admin dengan ekspor **Excel** dan **PDF**.

---

## Tech Stack

| Lapisan | Teknologi |
| :--- | :--- |
| **Backend** | PHP 8.3+, Laravel 13, Laravel Sanctum, Laravel Socialite |
| **Frontend** | Blade Templates, Tailwind CSS v4, Alpine.js, Vite 7, Leaflet.js |
| **Database** | PostgreSQL (Lokal / Supabase Session Pooler) |
| **Media Storage** | Disk `public` (Lokal) & Supabase Storage S3 (`league/flysystem-aws-s3-v3`) |
| **Pembayaran & Logistik** | Midtrans PHP SDK v2.6 (`Core API` & `Snap`), RajaOngkir API |
| **Deployment** | Docker Multi-Stage (`node:22-alpine` + `php:8.3-fpm-bookworm` + Nginx) di Render |
| **Pengujian** | PHPUnit 12 (88+ Feature & Unit Tests, SQLite in-memory) |

---

## Menjalankan di Lingkungan Lokal

### 1. Prasyarat
- PHP **8.3+** dengan ekstensi `pdo_pgsql`, `gd` (dukungan WebP), `mbstring`, `openssl`, `curl`, `zip`
- Composer 2 & Node.js 20+
- PostgreSQL

### 2. Instalasi
```bash
git clone https://github.com/Gembitz/fervent-apparel.git
cd fervent-apparel

composer install
npm install
cp .env.example .env
php artisan key:generate
```

### 3. Konfigurasi `.env` & Database
Sesuaikan koneksi PostgreSQL di `.env`:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=ferventDB
DB_USERNAME=postgres
DB_PASSWORD=
MEDIA_DISK=public
```

Jalankan migrasi, seeder awal, dan symlink storage:
```bash
php artisan migrate
php artisan db:seed --class=AdminUserSeeder
php artisan db:seed --class=CategoryGenderSeeder
php artisan db:seed --class=MenProductSeeder
php artisan db:seed --class=ProductSeeder
php artisan storage:link
```

### 4. Jalankan Server Development
```bash
npm run dev
php artisan serve
```
Akses aplikasi di `http://localhost:8000` (login admin default dari seeder: `admin@fervent.com` / `password123`).

---

## Deployment Produksi (Render + Supabase)

Proyek ini telah dilengkapi konfigurasi produksi siap pakai:
- [`Dockerfile`](Dockerfile) — *multi-stage build* (Vite asset build + PHP 8.3-FPM + Nginx).
- [`docker/nginx.conf`](docker/nginx.conf) & [`docker/entrypoint.sh`](docker/entrypoint.sh) — binding port dinamis `$PORT`, migrasi otomatis (`migrate --force`), serta optimasi `config:cache`, `route:cache`, dan `view:cache`.
- [`bootstrap/app.php`](bootstrap/app.php) & [`AppServiceProvider.php`](app/Providers/AppServiceProvider.php) — `trustProxies(at: '*')` dan `URL::forceScheme('https')` untuk reverse proxy TLS Render.

### Environment Variables Produksi Utama
- **App:** `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://<service>.onrender.com`, `SESSION_DRIVER=database`, `CACHE_STORE=database`
- **Database Supabase (Session Pooler):** `DB_CONNECTION=pgsql`, `DB_PORT=5432`, `DB_SSLMODE=require`, `DB_EMULATE_PREPARES=false`
- **Media Storage Supabase (S3):** `MEDIA_DISK=s3`, `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_BUCKET`, `AWS_ENDPOINT`, `AWS_URL`, `AWS_USE_PATH_STYLE_ENDPOINT=true`
- **Layanan Eksternal:** `MIDTRANS_*`, `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI`, `RAJAONGKIR_API_KEY`, `DECART_API_KEY`, `MAIL_*`

---

## Pengujian Otomatis

Menjalankan seluruh *regression & feature test suite*:
```bash
php -d extension=pdo_sqlite -d extension=sqlite3 vendor/bin/phpunit
```

---

## Lisensi

Proyek ini menggunakan lisensi **MIT**.

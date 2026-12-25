# Panduan Setup Tim Pengembang — FERVENT APPAREL

Dokumen ini disusun untuk memudahkan anggota tim programmer agar tidak terjadi kendala (*conflict/error/missing dependencies*) setelah melakukan `git pull` dari branch update.

---

## 1. Persyaratan Sistem & Spesifikasi Environment

Pastikan perangkat lokal programmer memenuhi spesifikasi berikut:

| Komponen | Versi Minimal | Rekomendasi |
| :--- | :--- | :--- |
| **PHP** | `^8.3` | PHP 8.3 / 8.4 / 8.5 |
| **Node.js** | `^20.x` | Node LTS (v20 atau v22) |
| **NPM** | `^10.x` | NPM 10.x / 11.x |
| **Database** | PostgreSQL 15+ | PostgreSQL 16 / 17 |
| **Composer** | Composer 2.x | Composer 2.7+ |

### Ekstensi PHP Wajib (`php.ini`)
Buka file konfigurasi `php.ini` Anda dan pastikan ekstensi berikut tidak di-comment (tanpa titik koma `;` di depannya):
```ini
extension=pdo_pgsql
extension=pgsql
extension=openssl
extension=mbstring
extension=curl
extension=fileinfo
extension=gd
extension=zip
```

---

## 2. Langkah Pertama Kali Setup (Fresh Clone)

Jika anggota tim baru melakukan clone repository:

```bash
# 1. Clone repository
git clone <repository-url>
cd fervent_apparel

# 2. Pasang dependensi PHP & Node.js
composer install
npm install

# 3. Konfigurasi Environment File
cp .env.example .env
# Edit file .env: sesuaikan DB_DATABASE, DB_USERNAME, dan DB_PASSWORD sesuai PostgreSQL lokal Anda

# 4. Generate Application Key
php artisan key:generate

# 5. Jalankan Database Migration & Seeder
php artisan migrate --seed

# 6. Buat symlink public/storage agar gambar upload dapat diakses
php artisan storage:link

# 7. Kompilasi asset frontend
npm run build
```

---

## 3. Checklist Wajib Setiap Kali Melakukan `git pull`

Setiap kali programmer lain menarik update terbaru dari branch:

```bash
# 1. Tarik update terbaru
git pull origin <branch_name>

# 2. Update dependensi jika ada penambahan package baru
composer install
npm install

# 3. Jalankan migrasi database jika ada tabel baru (keranjang, status pesanan, dll)
php artisan migrate

# 4. Bersihkan cache Laravel agar konfigurasi baru terbaca
php artisan optimize:clear

# 5. Re-build frontend asset jika ada perubahan Tailwind / Vite
npm run build
```

---

## 4. Konfigurasi Pengiriman Email & OTP (SMTP)

Untuk keperluan verifikasi akun dan pengiriman kode OTP, sistem telah dikonfigurasi menggunakan SMTP Gmail:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=fervenfapparel@gmail.com
MAIL_PASSWORD=edgvnijdrwykaseo
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="fervenfapparel@gmail.com"
MAIL_FROM_NAME="FERVENT APPAREL"
```

> [!NOTE]
> **Catatan Penting Akun Google:**
> Jika Google menolak login dengan password biasa (*Authentication Failed / BadCredentials*), pastikan akun Gmail tersebut telah diaktifkan **2-Step Verification** dan menggunakan **Google App Password (Sandi Aplikasi 16-digit)** yang dibuat melalui:
> *Google Account -> Keamanan (Security) -> Sandi Aplikasi (App Passwords)*.

---

## 5. Menjalankan Aplikasi di Mode Pengembangan

Jalankan perintah berikut pada terminal yang berbeda:

```bash
# Terminal 1: Web server Laravel
php artisan serve

# Terminal 2: Worker antrean database (wajib untuk email & OTP jika pakai queue)
php artisan queue:listen

# Terminal 3: Vite hot-reload (opsional saat mengedit CSS/JS)
npm run dev
```
Atau cukup jalankan perintah all-in-one bawaan tim:
```bash
composer run dev
```


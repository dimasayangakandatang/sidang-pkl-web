# Tutorial: Menjalankan Aplikasi (RT/RW Management System)

Panduan ini untuk menjalankan proyek ini di komputer lokal (Windows/Laragon) setelah migrasi ke **Laravel 13**.

## Daftar Isi
1. [Persyaratan Sistem](#persyaratan-sistem)
2. [Instalasi](#instalasi)
3. [Konfigurasi](#konfigurasi)
4. [Menjalankan Aplikasi](#menjalankan-aplikasi)
5. [Akses Aplikasi](#akses-aplikasi)
6. [Fitur Utama](#fitur-utama)
7. [Troubleshooting](#troubleshooting)

## Persyaratan Sistem

Pastikan sudah terpasang:

- **PHP** >= 8.3 (disarankan **8.4**, proyek ini diuji di PHP 8.4)
- **Composer** 2.x
- **MySQL/MariaDB** (Laragon sudah menyertakan MySQL)
- **Web server**: bisa pakai Laragon (Apache/Nginx) atau PHP built-in server (`php artisan serve`)
- **Node.js & NPM** (opsional, hanya jika ingin build asset frontend)

> Catatan: proyek ini menggunakan **Laravel Framework 13** (lihat `composer.json`).

## Instalasi

### 1. Clone / buka project

Contoh (Laragon):

```bash
cd C:\laragon\www\web
```

### 2. Install dependency PHP

```bash
composer install
```

### 3. (Opsional) Install dependency frontend

```bash
npm install
npm run dev
```

## Konfigurasi

### 1. Siapkan file environment

Salin `.env.example` menjadi `.env` (jika belum ada):

```powershell
Copy-Item .env.example .env
```

Linux/Mac:

```bash
cp .env.example .env
```

### 2. Generate application key

```bash
php artisan key:generate
```

### 3. Atur konfigurasi database

Sesuaikan `.env` dengan MySQL lokal kamu. Contoh default Laragon (yang dipakai proyek ini):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=web
DB_USERNAME=root
DB_PASSWORD=
```

> Penting: nama database di proyek ini adalah **`web`** (bukan `erte`). Pastikan database `web` sudah ada.

### 4. Buat database (jika belum ada)

Buat database kosong bernama `web`:

```sql
CREATE DATABASE web CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Atau lewat skrip yang disediakan (jika file ada di lokal kamu):

```bash
php create_database.php
```

### 5. Jalankan migrasi database

```bash
php artisan migrate
```

Cek status migrasi:

```bash
php artisan migrate:status
```

### 6. (Opsional) Isi data awal / akun admin

Jika database masih kosong, jalankan seeder:

```bash
php artisan db:seed
```

Seeder akan membuat role dasar dan akun admin default:
- **Email**: `admin@erte.com`
- **Password**: `password`

> Segera ganti password setelah login pertama.

### 7. Buat storage link

```bash
php artisan storage:link
```

### 8. Pastikan folder private storage ada

Folder untuk file KTP/KK (penyimpanan privat):

```powershell
New-Item -ItemType Directory -Force -Path storage\app\private\documents\ktp, storage\app\private\documents\kk | Out-Null
```

Linux/Mac:

```bash
mkdir -p storage/app/private/documents/ktp
mkdir -p storage/app/private/documents/kk
```

## Menjalankan Aplikasi

### Opsi A — PHP built-in server (paling gampang)

```bash
php artisan serve
```

Buka: `http://127.0.0.1:8000`

### Opsi B — Laragon

- Letakkan project di `C:\laragon\www\web`
- Start Apache/Nginx + MySQL di Laragon
- Akses sesuai konfigurasi Laragon (mis. `http://localhost/web/public` atau virtual host yang kamu set)

### Opsi C — Apache/Nginx (manual)

- Arahkan Document Root ke folder `public`
- Pastikan rewrite aktif (Apache: `mod_rewrite`, ada `.htaccess` di `public`)

Contoh Nginx (sesuaikan path & versi PHP-FPM):

```nginx
server {
    listen 80;
    server_name your_domain.test;
    root /path/to/web/public;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## Akses Aplikasi

### Login Admin

1. Buka: `http://127.0.0.1:8000/login`
2. Masuk dengan akun admin (default seeder):
   - **Email**: `admin@erte.com`
   - **Password**: `password`

### Menu utama (setelah login)
- **Dashboard**: halaman utama
- **Data Warga**: manajemen data warga/resident
- **Permohonan Surat**: manajemen surat pengantar
- **Manajemen User**: kelola user dan akses

### Registrasi Warga (publik)
Warga dapat mendaftar mandiri tanpa login admin:
1. Buka: `http://127.0.0.1:8000/register-warga`
2. Isi form, upload KTP/KK, lalu submit

## Fitur Utama

### 1. Manajemen Data Warga
Admin dapat menambah/edit/hapus data warga, upload KTP & KK, dan menambah anggota keluarga.

### 2. File KTP dan KK (Private Storage)
- File KTP/KK disimpan di **private storage** (`storage/app/private/documents/...`)
- **Tidak bisa** diakses langsung via URL publik
- Akses lewat aplikasi (route download) dengan otorisasi:
  - **Admin**: bisa akses semua file warga
  - **Warga terkait**: hanya file miliknya sendiri

### 3. Permohonan Surat Pengantar
Warga dapat mengajukan permohonan surat pengantar secara online, admin memproses persetujuan.

### 4. Manajemen User
Admin dapat mengelola user dan role/hak akses.

## Troubleshooting

### "No application encryption key has been specified"
```bash
php artisan key:generate
```

### Database connection error
1. Pastikan MySQL/MariaDB di Laragon sudah berjalan
2. Cek `.env` (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`)
3. Pastikan database `web` sudah dibuat
4. Uji koneksi cepat: `php artisan migrate:status`

### Error permission / storage tidak bisa ditulis
Pastikan folder `storage/` dan `bootstrap/cache/` bisa ditulis.

Linux/Mac:
```bash
chmod -R 775 storage bootstrap/cache
```

### Upload / file tidak muncul
1. Jalankan `php artisan storage:link`
2. Pastikan folder `storage/app/private/documents/ktp` dan `kk` ada
3. Cek permission folder `storage/`

### Tidak bisa login
- Jika DB kosong, jalankan `php artisan db:seed` (membuat `admin@erte.com` / `password`).
- Reset password manual via tinker:
```bash
php artisan tinker
```
```php
$user = App\Models\User::where('email', 'admin@erte.com')->first();
$user->password = bcrypt('password_baru');
$user->save();
```

### Error 403 saat akses file KTP/KK
- Pastikan sudah login
- Admin bisa akses semua file; warga hanya file miliknya sendiri
- Pastikan file ada di `storage/app/private/documents/ktp` atau `kk`

### Migrasi file lama (public -> private)
Jika ada file lama di public storage, lihat panduan `MIGRATION_GUIDE.md`.

### Cek versi / health aplikasi
```bash
php artisan --version
php artisan about
```

## Perintah berguna

```bash
# Jalankan test
php artisan test

# Bersihkan cache
php artisan optimize:clear
```

---
**RT/RW Management System** — Laravel 13 (PHP 8.3+/8.4)

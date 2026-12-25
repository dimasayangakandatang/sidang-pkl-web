# Migration Guide: Migrasi File KTP/KK ke Private Storage

## Ringkasan

Panduan ini menjelaskan cara memindahkan file KTP/KK yang lama dari **public storage** (`storage/app/public/uploads`) ke **private storage** (`storage/app/private/documents`) agar tidak bisa diakses langsung lewat URL publik.

> Relevan untuk proyek ini (Laravel 13, PHP 8.3+/8.4). Jalankan perintah dari root project (contoh: `C:\laragon\www\web`).

## Kapan panduan ini dipakai?
- Kamu punya data/file lama yang masih tersimpan di `storage/app/public/uploads` (struktur lama), dan ingin memindahkannya ke struktur privat saat ini.
- **Catatan:** pada instalasi baru yang sudah memakai penyimpanan privat, kamu biasanya **tidak perlu** langkah ini.

## Prasyarat
- Akses ke folder project & database
- Dependency sudah terpasang (`composer install`) dan `.env` sudah dikonfigurasi
- Backup dulu sebelum memindahkan data

## Struktur tujuan (private)
```
storage/app/private/documents/
  ktp/
  kk/
```
File diakses lewat aplikasi (route download) dengan otorisasi, bukan lewat URL `/storage/...` langsung.

## Langkah Migrasi

### 1. Backup (wajib)
```bash
# backup database (contoh)
mysqldump -u root -p web > backup_web_$(date +%Y%m%d).sql
```
Windows (PowerShell, contoh nama file manual):
```powershell
mysqldump -u root -p web > backup_web.sql
```
Juga salin folder upload lama jika ada:
```bash
# Linux/Mac
cp -r storage/app/public/uploads backup_uploads
```
```powershell
# Windows
Copy-Item -Recurse -Force storage\app\public\uploads backup_uploads
```

### 2. Pastikan folder private tujuan ada
```powershell
New-Item -ItemType Directory -Force -Path storage\app\private\documents\ktp, storage\app\private\documents\kk | Out-Null
```
```bash
# Linux/Mac
mkdir -p storage/app/private/documents/ktp
mkdir -p storage/app/private/documents/kk
```

### 3. Cek file lama
```bash
# Linux/Mac
ls -la storage/app/public/uploads/
```
```powershell
# Windows
Get-ChildItem storage\app\public\uploads -Recurse
```

### 4. Salin file ke lokasi private

> Sesuaikan pola nama file dengan data kamu. Lebih aman **copy** dulu (bukan move) sampai verifikasi selesai.

**Linux/Mac:**
```bash
# contoh: salin file yang mengandung 'ktp' / 'kk' (sesuaikan pola)
find storage/app/public/uploads -type f -iname "*ktp*" -exec cp {} storage/app/private/documents/ktp/ \;
find storage/app/public/uploads -type f -iname "*kk*"  -exec cp {} storage/app/private/documents/kk/  \;
```

**Windows (PowerShell):**
```powershell
Get-ChildItem -Path "storage\app\public\uploads" -Recurse -File -Filter "*ktp*" | Copy-Item -Destination "storage\app\private\documents\ktp\"
Get-ChildItem -Path "storage\app\public\uploads" -Recurse -File -Filter "*kk*"  | Copy-Item -Destination "storage\app\private\documents\kk\"
```

Jika struktur lama kamu berbeda (mis. nama file tidak mengandung ktp/kk), salin manual ke folder `ktp/` atau `kk/` yang sesuai.

### 5. Update path di database

Path di DB sebaiknya menunjuk ke lokasi relatif di disk private, mis. `ktp/namafile.jpg` dan `kk/namafile.jpg` (kolom `ktp_file` / `kk_file` pada tabel `residents`).

**Opsi A — SQL cepat (jika path lama hanya perlu diganti ke folder + nama file):**
```sql
-- Ambil nama file terakhir dari path lama, lalu arahkan ke folder baru
UPDATE residents
SET ktp_file = CONCAT('ktp/', SUBSTRING_INDEX(REPLACE(ktp_file, '\\', '/'), '/', -1))
WHERE ktp_file IS NOT NULL AND ktp_file != '';

UPDATE residents
SET kk_file = CONCAT('kk/', SUBSTRING_INDEX(REPLACE(kk_file, '\\', '/'), '/', -1))
WHERE kk_file IS NOT NULL AND kk_file != '';
```

**Opsi B — via artisan tinker (aman untuk pengecekan satu-satu):**
```bash
php artisan tinker
```
```php
$rows = App\Models\Resident::whereNotNull('ktp_file')->orWhereNotNull('kk_file')->get();
foreach ($rows as $r) {
    if ($r->ktp_file) $r->ktp_file = 'ktp/'.basename(str_replace('\\','/',$r->ktp_file));
    if ($r->kk_file)  $r->kk_file  = 'kk/'.basename(str_replace('\\','/',$r->kk_file));
    $r->save();
}
$rows->count();
```

> Sesuaikan jika format path lama kamu berbeda. Cek dulu beberapa row sebelum update massal.

### 6. Verifikasi

1. File ada di lokasi baru:
   ```bash
   ls -la storage/app/private/documents/ktp/
   ls -la storage/app/private/documents/kk/
   ```
   ```powershell
   Get-ChildItem storage\app\private\documents\ktp, storage\app\private\documents\kk
   ```
2. Cek data di DB:
   ```sql
   SELECT id, name, ktp_file, kk_file FROM residents WHERE ktp_file IS NOT NULL OR kk_file IS NOT NULL LIMIT 10;
   ```
3. Uji lewat aplikasi (paling penting):
   - Login sebagai admin
   - Buka Data Warga, klik ikon KTP/KK
   - Pastikan file tampil/terunduh dan yang tidak berhak mendapat 403

### 7. Bersihkan file lama (opsional, setelah yakin)
Lakukan hanya setelah verifikasi sukses dan backup ada.

```bash
# Linux/Mac
rm -rf storage/app/public/uploads/*
```
```powershell
# Windows
Remove-Item -Recurse -Force storage\app\public\uploads\*
```

## Troubleshooting

- **File tidak ketemu setelah migrasi**: cek path di DB cocok dengan nama file nyata di `storage/app/private/documents/{ktp|kk}/`; cek permission folder.
- **403 saat akses file**: pastikan sudah login; admin boleh akses semua, warga hanya file miliknya. Cek juga `user_id`/relasi resident. (Logika akses: `app/Http/Controllers/FileDownloadController.php`).
- **Permission (Linux/Mac)**:
  ```bash
  chmod -R 775 storage/app/private/documents
  ```

## Rollback
1. Restore backup database
2. Kembalikan folder file dari backup
3. Kembalikan kode ke commit sebelumnya (`git revert`/checkout) jika perlu

## Catatan kompatibilitas
- Panduan ini disesuaikan untuk stack proyek saat ini: **Laravel 13 + PHP 8.3/8.4 + MySQL**.
- Gunakan `php artisan ...` sesuai environment lokal (Laragon/Windows: jalankan di terminal pada root project).

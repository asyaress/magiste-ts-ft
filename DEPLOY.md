# Panduan Deploy — S2 Teknik Sipil UNMUL

## Kebutuhan server
- PHP 8.1+ (disarankan 8.2) dengan ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, `dom`, `xml`, `curl`
- MySQL 5.7+ / MariaDB 10.3+
- Document root web server diarahkan ke folder **`public/`** (bukan root proyek)
- Apache dengan `mod_rewrite` (opsional `mod_deflate`, `mod_expires` — sudah diatur di `public/.htaccess`)

## Deploy pertama kali
```bash
# 1. Upload kode (tanpa folder vendor/, node_modules/, .env)
composer install --no-dev --optimize-autoloader

# 2. Konfigurasi
cp .env.production.example .env      # lalu isi domain & database
php artisan key:generate

# 3. Database — pilih salah satu:
php artisan migrate --force          # a) database baru (kosong)
php artisan db:seed --force          #    + isi contoh dosen/galeri/riset/berita
php artisan publikasi:import         #    + data Kinerja & Publikasi dari Google Sheets lama
#   b) ATAU impor dump database lokal (phpMyAdmin → Import), lalu:
php artisan migrate --force          #    menjalankan migration yang belum ada saja

# 4. File upload & izin folder
php artisan storage:link
chmod -R 775 storage bootstrap/cache

# 5. Akun admin (password diketik tersembunyi)
php artisan admin:user

# 6. Cache produksi (config, route, view)
php artisan optimize
```

Jika memindahkan data dari lokal, salin juga isi folder **`storage/app/public/`** (foto/PDF yang diupload lewat admin).

## Update berikutnya
```bash
php artisan down
# upload/pull kode baru
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan cache:clear
php artisan optimize:clear && php artisan optimize
php artisan up
```

## Checklist setelah live
- [ ] `APP_DEBUG=false` dan `APP_ENV=production` di `.env`
- [ ] Buka `/robots.txt` → harus berisi `Disallow: /admin` dan alamat sitemap (di mode selain production isinya `Disallow: /` agar server uji tidak diindeks)
- [ ] Buka `/sitemap.xml` → daftarkan di Google Search Console
- [ ] Login `/admin` → **Pengaturan Situs → Kontak**: isi nomor WhatsApp & sosial media (tombol WhatsApp melayang & "Tanya via WhatsApp" baru muncul setelah nomor diisi)
- [ ] **Pengaturan Situs → Beranda**: cek strip info (status akreditasi, SKS, jadwal) & teks ajakan mendaftar
- [ ] Ganti konten contoh dari template: 6 foto **Galeri** ("370X400"), 3 **Berita** berbahasa Inggris, foto **Riset Tesis**, dan **Video** "CarePress"
- [ ] **Kinerja & Publikasi**: isi kolom *Tahun* agar filter tahun muncul di halaman publik
- [ ] Coba upload gambar 5 MB di admin (jika gagal, naikkan `upload_max_filesize`/`post_max_size` — lihat `public/.user.ini`)
- [ ] Aktifkan HTTPS, lalu set `SESSION_SECURE_COOKIE=true`
- [ ] Jadwalkan backup database + folder `storage/app/public`

## Server magister.ts.ft.unmul.ac.id (Virtualmin, via GitHub)
Kode ada di `~/apps` (clone dari `github.com/asyaress/magiste-ts-ft`, branch `main`); `~/public_html` → symlink ke `~/apps/public`.
Server memakai **PHP 8.4 + Laravel 12** (lihat `composer.lock`).

Pertama kali menarik versi gabungan ini (perubahan lokal server lama sudah masuk ke branch ini, jadi aman dibuang):
```bash
ssh magister
cd ~/apps
mysqldump --no-tablespaces -u USER -p NAMA_DB > ~/backup-sebelum-gabung.sql   # backup dulu
git stash -u            # simpan perubahan lokal server (composer.json/lock, 2 view)
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force          # memindahkan slider/misi/FAQ/pengaturan lama ke struktur baru
php artisan storage:link             # sebelumnya belum ada → gambar upload tidak tampil
php artisan publikasi:import         # isi Kinerja & Publikasi dari spreadsheet (sekali saja)
php artisan optimize:clear && php artisan optimize
```
Lalu di `.env` server: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://magister.ts.ft.unmul.ac.id`.
Ganti password admin: `php artisan admin:user --email=admin@gmail.com`.

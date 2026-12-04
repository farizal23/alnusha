# Al Nusha

Aplikasi katalog produk berbasis Laravel untuk menampilkan produk camilan, frozen food, paket usaha, serta informasi kerja sama Al Nusha.

## Fitur

- Katalog produk dan filter kategori `Snack` / `Frozen Food`
- Pencarian dan detail setiap produk
- Halaman profil perusahaan, paket usaha, dan kontak
- Form kerja sama yang meneruskan data ke WhatsApp
- Dashboard admin untuk mengelola produk
- Upload foto produk ke penyimpanan publik
- Halaman login admin dengan proteksi sesi

## Teknologi

- Laravel 13
- PHP 8.3+
- Tailwind CSS 4
- Vite 8
- SQLite atau MySQL
- PHPUnit

## Persiapan Lingkungan

Untuk kolaborator baru di Windows:

1. Install PHP 8.3 atau lebih baru.
2. Aktifkan XAMPP Apache dan MySQL jika menggunakan database MySQL.
3. Install Composer dan Node.js LTS.
4. Clone repository:

```powershell
git clone https://github.com/farizal23/alnusha.git
cd alnusha
```

5. Install dependency PHP dan JavaScript:

```powershell
composer install
npm install
```

6. Buat berkas environment:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

### Fungsi `.env.example`

`.env.example` adalah template konfigurasi untuk membantu setiap kolaborator menyiapkan aplikasi di komputernya sendiri. Salin menjadi `.env`, lalu isi pengaturan yang sesuai untuk lingkungan lokal atau hosting. File `.env` menyimpan konfigurasi privat dan tidak boleh di-commit ke Git.

- `APP_NAME`, `APP_ENV`, dan `APP_URL` mengatur identitas serta alamat aplikasi.
- `APP_KEY` dibuat oleh `php artisan key:generate`; jangan menyalin key dari lingkungan lain.
- `DB_CONNECTION` dan `DB_*` mengatur koneksi database.
- `SHOP_ADMIN_EMAIL` dan `SHOP_ADMIN_PASSWORD` mengatur akun admin.
- `SHOP_WHATSAPP_NUMBER` mengatur nomor tujuan formulir kerja sama.

Nilai contoh seperti `admin@example.com` dan `ganti-kata-sandi` harus diganti, terutama pada hosting.

## Konfigurasi Database

Default `.env.example` menggunakan SQLite. Buat database SQLite terlebih dahulu:

```powershell
New-Item -ItemType File -Path database\database.sqlite -Force
```

Atau ubah konfigurasi `.env` untuk MySQL:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=alnusha
DB_USERNAME=root
DB_PASSWORD=
```

Untuk database baru, jalankan migrasi, data awal katalog, dan buat link foto:

```powershell
php artisan migrate --seed
php artisan storage:link
```

Seeder menyiapkan snapshot 39 produk dari katalog lokal, termasuk path untuk 17 foto produk yang tersimpan di repository. Jalankan seed hanya saat menyiapkan database baru. Seeder memperbarui produk yang dikenal dan menonaktifkan produk di luar snapshot; jangan jalankan ulang pada database hosting yang sudah dikelola admin karena perubahan data produk dapat tertimpa.

Konfigurasi admin dan WhatsApp:

```dotenv
SHOP_ADMIN_EMAIL=admin@example.com
SHOP_ADMIN_PASSWORD=ganti-kata-sandi
SHOP_WHATSAPP_NUMBER=6281222720099
```

Jangan menggunakan kredensial produksi atau kata sandi nyata pada komputer umum. Jangan memasukkan isi `.env` ke Git.

## Foto Produk dan Hosting

Gambar yang saat ini ada di repository mencakup aset halaman di `public/images` dan foto produk di `storage/app/public/products`. Setelah deploy ke hosting, jalankan perintah berikut dari direktori aplikasi Laravel:

```bash
php artisan storage:link
```

Perintah ini membuat `public/storage` mengarah ke `storage/app/public`, sehingga foto produk dapat diakses melalui URL `/storage/...`. Jika deploy berikutnya menghapus symlink, jalankan perintah tersebut kembali. Pastikan juga web server dapat membaca folder `storage` dan `public/storage`.

Foto produk yang sudah ada di repository akan ikut ter-deploy. Namun, data produk di database tidak ikut melalui Git dan harus tersedia di database hosting agar produk menunjuk ke foto yang benar. Foto baru yang diunggah lewat admin juga tidak otomatis masuk ke Git; gunakan persistent storage dari penyedia hosting atau object storage agar upload tetap ada setelah deploy.

Saat deploy rutin ke hosting yang sudah memiliki database, jalankan migrasi dan link storage tanpa seeding ulang:

```bash
php artisan migrate --force
php artisan storage:link
```

Produk baru dan perubahan yang dilakukan melalui admin tersimpan di database hosting, bukan database lokal di Git. Pastikan database hosting dan penyimpanan foto bersifat persisten agar data tetap ada setelah deploy.

## Menjalankan Aplikasi

Cara satu proses:

```powershell
composer run dev
```

Atau jalankan terpisah:

```powershell
php artisan serve
npm run dev
```

Buka `http://127.0.0.1:8000`.

Halaman admin tersedia di `http://127.0.0.1:8000/admin/masuk`.

## Pengujian

```powershell
php artisan test
```

Untuk memeriksa format kode PHP:

```powershell
vendor\bin\pint
```

## Struktur Penting

- `app/Http/Controllers/ShopController.php` - Katalog publik dan form kerja sama
- `app/Http/Controllers/AdminController.php` - Login dan CRUD produk
- `app/Models/Product.php` - Model produk
- `routes/web.php` - Route publik dan admin
- `resources/views/` - Tampilan storefront dan dashboard
- `resources/css/app.css` - Styling aplikasi
- `database/migrations/` - Struktur database
- `database/seeders/DatabaseSeeder.php` - Data produk awal
- `tests/Feature/` - Pengujian fitur aplikasi

## Alur Kolaborasi Git

Selalu mulai dari state terbaru:

```powershell
git switch main
git pull origin main
git switch -c nama-fitur
```

Contoh nama branch:

- `feature/halaman-baru`
- `fix/login-admin`
- `docs/pembaruan-readme`

Simpan perubahan dengan commit yang jelas:

```powershell
git add .
git commit -m "Tambah halaman katalog baru"
git push -u origin nama-fitur
```

Buat Pull Request ke branch `main` melalui GitHub. Jangan commit hasil build, dependency, berkas `.env`, log, cache, atau folder `node_modules`.

## Sinkronisasi Setelah Ada Perubahan

```powershell
git pull origin main
composer install
npm install
php artisan migrate
php artisan storage:link
npm run build
```

Repository: https://github.com/farizal23/alnusha

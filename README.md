# indoBattery

Website INDOBATTERY untuk toko aki di Banjarmasin.

## Stack

- Laravel 13
- Filament 5
- MySQL
- Blade dan Tailwind CSS 4
- Vite

## Menjalankan proyek

1. Pasang dependency:

   ```bash
   composer install
   npm install
   ```

2. Salin `.env.example` menjadi `.env`, lalu isi koneksi MySQL lokal:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=indobattery
   DB_USERNAME=indobattery
   DB_PASSWORD=
   ```

3. Siapkan aplikasi:

   ```bash
   php artisan key:generate
   php artisan migrate
   npm run build
   ```

4. Jalankan server Laravel dan Vite pada terminal terpisah:

   ```bash
   php artisan serve
   npm run dev
   ```

Buat akun admin Filament pertama dengan `php artisan make:filament-user`.

## Dokumentasi

Panduan dan spesifikasi proyek berada di [`docs/`](docs/), dimulai dari
[`docs/README.md`](docs/README.md). Baca dokumen di sana sebelum mengubah proyek.

## Pemeriksaan

```bash
php artisan test
npm run build
./vendor/bin/pint --test
```

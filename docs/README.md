# INDOBATTERY

Website INDOBATTERY memakai Laravel 13, Filament 5, MySQL, Blade, Tailwind CSS 4, dan Vite.

## Dokumentasi proyek

Sebelum mengerjakan proyek, baca semua file Markdown di folder `docs/`, termasuk panduan ini.
deplo
- [AGENTS.md](AGENTS.md): panduan kerja proyek.
- [CLEAN-CODE.md](CLEAN-CODE.md): aturan pemisahan file, tanggung jawab lapisan, penamaan, keamanan, dan pengujian.
- [MVP.md](MVP.md): batas fitur dan urutan pengerjaan MVP.
- [PRD.md](PRD.md): kebutuhan produk dan ruang lingkup.
- [DESIGN.md](DESIGN.md): arah visual dan aturan antarmuka.
- [COPYWRITING.md](COPYWRITING.md): panduan copywriting.
- [SEO.md](SEO.md): kebutuhan SEO.
- [Industry_Standard.md](Industry_Standard.md): standar implementasi.

Prioritas ruang lingkup ada di `MVP.md`. Jika bertentangan dengan PRD, MVP menentukan apa yang dikerjakan sekarang. Dokumen lain melengkapi standar konten dan implementasi sesuai bidangnya.

## Kebutuhan

- PHP 8.3 atau lebih baru beserta ekstensi Laravel
- Composer
- Node.js dan npm
- MySQL 8.0 atau lebih baru

## Menjalankan proyek

1. Buat database MySQL bernama `indobattery`.
2. Salin `.env.example` menjadi `.env`, lalu sesuaikan koneksi MySQL.
3. Pasang dependency dan siapkan aplikasi:

   ```bash
   composer install
   php artisan key:generate
   php artisan migrate
   npm install
   ```

4. Jalankan aplikasi dan Vite di dua terminal:

   ```bash
   php artisan serve
   ```

   ```bash
   npm run dev
   ```

Panel admin tersedia di `/admin`. Buat akun admin pertama melalui:

```bash
php artisan make:filament-user
```

Jalankan pengujian dengan `php artisan test` dan build aset produksi dengan `npm run build`.

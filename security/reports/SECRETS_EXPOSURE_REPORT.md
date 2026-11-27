# Laporan Keamanan: SECRETS_EXPOSURE

## Status: PASS

## Temuan

- **Pelacakan Git & Riwayat Commit:**
  - `.gitignore` (baris 3–7) sudah mengabaikan `.env`, `.env.backup`, `.env.production`, dan `.env.*` (kecuali `!.env.example`).
  - `git ls-files .env .env.*` hanya menampilkan `.env.example`.
  - `git log --all --full-history --oneline -- .env` kosong (`.env` tidak pernah di-commit ke riwayat Git).
- **File `.env.example`:**
  - Hanya berisi nilai placeholder/kosong (`APP_KEY=`, `DB_PASSWORD=`, `AWS_ACCESS_KEY_ID=`, `AWS_SECRET_ACCESS_KEY=`).
- **Pemindaian Kode Sumber (`app/`, `config/`, `database/`, `resources/`, `routes/`, `tests/`):**
  - Tidak ditemukan API key (`sk_live_`, `sk_test_`, `AKIA`), bearer token, atau connection string database yang ditulis langsung (hardcoded).
  - `config/database.php` dan `config/mail.php` mengambil semua kredensial lewat `env(...)`.
  - `database/factories/UserFactory.php` memakai `'password'` hanya untuk data dummy pengujian otomatis.
- **Aplikasi Live (`https://indo-battery-gamma.vercel.app`) & `vercel.json`:**
  - `vercel.json` mengatur `"outputDirectory": "public"`, sehingga file root proyek tidak ikut disajikan sebagai file statis.
  - `/.env`, `/backup/`, dan `/uploads/` mengembalikan HTTP `404`.
  - `/.git/config` dan `/composer.json` mengembalikan HTTP `200`, **namun** isi responsnya adalah halaman HTML beranda Laravel (`<!doctype html>`) dari rute fallback, bukan isi file `.git/config` atau `composer.json`.

## Risiko

- **Rendah / Informasi:** Mengembalikan `200 OK` (HTML beranda) pada `/.git/config` atau `/composer.json` alih-alih `404` bisa memicu false positive pada scanner otomatis, meski tidak ada file atau rahasia yang bocor.

## Yang Sudah Aman

- `.env` diabaikan Git dan tidak ada di riwayat commit.
- `.env.example` tidak memuat kredensial asli.
- `outputDirectory` Vercel terkunci ke `public/`, memisahkan `.env`, `.git`, `storage/`, dan `vendor/`.
- Tidak ada kredensial hardcoded di file PHP, Blade, maupun JS.

## Rekomendasi

1. (Opsional) Mengembalikan `404` secara eksplisit untuk path `/.git/*` dan `/composer.*` agar tidak jatuh ke rute fallback beranda.

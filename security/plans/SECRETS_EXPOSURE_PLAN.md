# Rencana Perbaikan: SECRETS_EXPOSURE

## Perubahan

Tidak ada perbaikan wajib berstatus kritis/tinggi (`Status: PASS`).

- Pengerasan opsional: pastikan `/.git/*` dan `/composer.*` mengembalikan `404` alih-alih HTML beranda di `routes/web.php` atau `vercel.json`.

## File Baru

- `security/reports/SECRETS_EXPOSURE_REPORT.md`

## Target Verifikasi

Semua poin di bawah ini sudah terpenuhi:

- [x] `git ls-files .env` tidak mengembalikan hasil
- [x] Pencarian pola secret di kode sumber tidak menemukan kredensial hardcoded
- [x] `.env.example` hanya berisi nilai placeholder
- [x] `/.env`, `/backup/`, `/uploads/` mengembalikan `404` di `https://indo-battery-gamma.vercel.app`
- [x] `/.git/config` dan `/composer.json` tidak membocorkan isi file di `https://indo-battery-gamma.vercel.app`

## Verifikasi Manual (untuk Admin/Developer)

- Pastikan di Vercel Project Settings -> Environment Variables bahwa `APP_KEY` dan `DB_PASSWORD` hanya disimpan di Environment Variables (tidak pernah di `vercel.json`).

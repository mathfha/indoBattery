# MVP - INDOBATTERY

Versi paling kecil dari website yang sudah mencapai tiga tujuan utama klien: **muncul di Google** ("jual aki Banjarmasin"), **dapat chat WhatsApp**, dan **pelanggan bisa cek garansi sendiri**. Selain itu ditunda ke fase 2.

Baca bersama [PRD.md](PRD.md) dan [DESIGN.md](DESIGN.md). Kalau ada konflik, MVP.md menentukan apa yang dikerjakan sekarang, PRD.md menjelaskan alasannya. Jangan mengerjakan apa pun dari daftar "Ditunda" tanpa persetujuan.

## 1. Masuk MVP

| Bagian | Isi |
|---|---|
| Halaman publik | Beranda, Produk, Cek Garansi, Profile, Ulasan |
| Layanan & Produk | Daftar layanan dan kategori aki mobil, motor, serta industri. Katalog detail dan tombol tanya stok ditampilkan setelah data produk serta nomor WhatsApp dikonfirmasi; tanpa harga |
| Cek Garansi | Kode acak dari sistem, hasil dengan nama disamarkan, status Aktif atau Habis, rate limit, pesan "tidak ditemukan" dengan tombol WhatsApp |
| Admin | Login, kelola Produk dan Garansi, kode garansi dibuat otomatis, tombol "Kirim ke WhatsApp" setelah garansi disimpan |
| Ulasan | 3-6 testimoni asli, diisi developer lewat seeder atau langsung di database |
| SEO | Title dan meta unik per halaman, satu H1 per halaman, sitemap.xml, robots.txt, schema LocalBusiness, Google Search Console, Google Analytics |
| Di luar kode | Google Business Profile dibuat dan diverifikasi |
| Teknis | Domain, hosting yang mendukung Laravel, SSL, deploy, backup database |
| Tampilan | Sesuai DESIGN.md, responsif HP dan desktop |

## 2. Ditunda ke fase 2

| Ditunda | Alasan |
|---|---|
| Halaman Blog | Isi belum ditentukan klien. Blog kosong merusak kesan. Sembunyikan dari menu sampai ada 3 artikel awal |
| Admin testimoni | Cukup diisi developer dulu |
| Dua peran (Admin dan Staf) | Di awal cukup akun admin yang dibuat developer |
| Cetak stiker PDF dan QR code | Kode disalin dari layar ke nota atau dikirim lewat WhatsApp dulu |
| Impor garansi dari Excel | Input satu per satu cukup untuk awal |
| Halaman per kata kunci (mis. `/aki-mobil-banjarmasin`) | Ditambah setelah ada data dari Search Console |
| Modul blog di admin | Tambahan terpisah kalau klien mau menulis sendiri |

## 3. Aturan Cek Garansi (MVP)

- Kode format `IB-XXXX-XXXX`, dibuat sistem pakai `random_int`, tanpa karakter 0, O, 1, I, L. Kolom kode unik di database dan tidak bisa diubah dari admin.
- Pencarian tidak peka huruf besar-kecil, spasi dan tanda hubung diabaikan.
- Nomor HP pelanggan wajib diisi saat input garansi (untuk kirim ulang kode kalau hilang).
- Data yang tampil ke publik: nama disamarkan, merek dan jenis aki, tanggal beli, tanggal berakhir, status. Tidak menampilkan nomor HP, alamat, atau nomor nota.
- Rate limit per IP di endpoint pengecekan. Pesan gagal selalu sama: "Kode tidak ditemukan".
- Setelah garansi disimpan, tombol "Kirim ke WhatsApp" membuka chat (`wa.me`) dengan pesan berisi kode, tanggal berakhir, dan tautan halaman cek garansi.

## 4. Syarat MVP dianggap selesai

1. Semua halaman tampil benar di HP 360px dan desktop.
2. Admin bisa login, tambah produk, input garansi, dan kodenya terbentuk otomatis.
3. Kode valid menampilkan hasil yang benar. Kode salah menampilkan pesan netral.
4. Percobaan cek garansi berulang cepat kena rate limit.
5. Layanan dan tiga kategori aki tampil jelas di halaman Layanan & Produk.
6. Search Console terpasang dan sitemap sudah terkirim.
7. Lighthouse mobile untuk performa dan SEO di atas 90.
8. Backup database berjalan dan sudah dicoba dipulihkan sekali.
9. Tidak ada teks atau klaim yang belum dikonfirmasi klien (semua `[ISI DARI KLIEN]` sudah habis) dan tidak ada foto dummy tersisa. Data contoh pratinjau di `config/indobattery.php` harus diganti atau dihapus sebelum rilis.

## 5. Yang harus ada dari klien sebelum rilis

- [ ] Nomor WhatsApp, alamat lengkap, jam buka, link Google Maps
- [ ] Foto produk dan foto toko (kalau belum, pengembangan jalan dengan dummy, tapi jangan rilis)
- [ ] Keputusan kategori produk: tiga (Mobil, Motor, Industri) atau dua bagian
- [ ] Persetujuan format kode garansi dan cara memberikannya ke pelanggan (stiker, nota, WhatsApp)
- [ ] Teks tentang toko untuk halaman Profile
- [ ] 3-6 testimoni asli beserta izin untuk menampilkannya
- [ ] Konfirmasi klaim yang boleh dipakai (mis. original, lama garansi)
- [ ] Akses untuk membuat dan memverifikasi Google Business Profile (biasanya kode dikirim ke alamat toko atau telepon)

## 6. Urutan pengerjaan

1. **Setup:** proyek Laravel, Filament, database, kerangka halaman.
2. **Beranda dan Produk:** hero, katalog, tombol WhatsApp.
3. **Admin dan Cek Garansi:** CRUD produk dan garansi, pembuat kode, halaman pengecekan, tombol kirim WhatsApp.
4. **Sisanya:** Profile, Ulasan, SEO teknis, Google Business Profile.
5. **Uji, deploy, serah terima.**

Perkiraan: sekitar 3 minggu kerja paruh waktu. Kunci angkanya setelah tahap setup selesai.

## 7. Aturan kerja

- Kerjakan satu tahap per sesi, lalu berhenti dan lapor.
- Jangan menambah fitur, halaman, atau package di luar daftar "Masuk MVP".
- Kalau ada permintaan di luar MVP, catat di bagian bawah file ini sebagai usulan fase 2.

## 8. Usulan fase 2 (diisi seiring jalan)

- Blog dan modul blog di admin
- Cetak stiker PDF dan QR code garansi
- Peran Admin dan Staf
- Impor garansi dari Excel
- Halaman per kata kunci

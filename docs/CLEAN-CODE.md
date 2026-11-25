# CLEAN-CODE.md - INDOBATTERY

Aturan kode supaya proyek gampang dirawat. Berlaku untuk semua kode, termasuk yang ditulis AI agent. Stack: Laravel, Filament, MySQL, Blade, Tailwind.

Prinsip utamanya satu: **satu file, satu tanggung jawab.** Kalau kamu bingung memberi nama sebuah file tanpa kata "dan", file itu sebaiknya dipecah.

## 1. Aturan pemisahan file

Dilarang menggabung hal-hal berikut dalam satu file:

| Jangan digabung | Pisahkan jadi |
|---|---|
| Validasi + logika bisnis + query + tampilan | Form Request, Action/Service, Model (scope), Blade |
| Banyak halaman dalam satu Blade | Satu Blade per halaman, section jadi partial atau komponen |
| CSS atau JS di dalam Blade | `resources/css` dan `resources/js`, satu file per fitur |
| Banyak model dalam satu file | Satu model satu file |
| Banyak controller dalam satu class | Satu controller per halaman atau sumber daya |
| Konfigurasi dan nilai tetap di dalam kode | `config/`, `.env`, atau Enum |
| Teks tampilan di dalam logika | `lang/id/` atau satu tempat khusus |

## 2. Struktur folder

```text
app/
├── Actions/               # satu aksi bisnis = satu class
│   └── Warranty/
│       ├── CreateWarranty.php
│       ├── GenerateWarrantyCode.php
│       └── FindWarrantyByCode.php
├── Enums/
│   └── WarrantyStatus.php
├── Filament/
│   └── Resources/         # satu resource satu folder (lihat bagian 6)
├── Http/
│   ├── Controllers/       # tipis, satu per halaman publik
│   ├── Requests/          # satu Form Request per form
│   └── Middleware/
├── Models/
├── Policies/
├── Support/               # helper kecil dan spesifik
│   └── PhoneNumber.php
└── View/Components/       # class komponen Blade

resources/
├── css/
│   └── app.css
├── js/
│   ├── app.js             # hanya mengimpor modul lain
│   └── mobile-menu.js     # satu fitur satu file
└── views/
    ├── layouts/
    │   └── app.blade.php
    ├── components/        # komponen kecil dipakai ulang (button, input, product-card)
    ├── partials/          # navbar, footer, floating-whatsapp
    └── pages/
        ├── home/
        │   ├── index.blade.php
        │   └── sections/  # hero, categories, services, warranty-band, location, reviews, cta
        ├── products/
        ├── warranty/
        ├── profile/
        └── reviews/
```

## 3. Batas ukuran (patokan)

| Hal | Batas | Kalau lewat |
|---|---|---|
| File PHP | sekitar 200 baris | Pecah per tanggung jawab |
| Method | sekitar 30 baris | Ekstrak ke method atau Action |
| Parameter method | 4 | Pakai objek atau DTO |
| File Blade | sekitar 150 baris | Pecah jadi partial atau komponen |
| Kedalaman `if` atau loop | 3 tingkat | Early return atau ekstrak |
| File JS | sekitar 150 baris | Pecah per fitur |

Ini patokan, bukan hukum. Kalau melewati batas, pastikan alasannya jelas, bukan malas memecah.

## 4. Tanggung jawab tiap lapisan

| Lapisan | Boleh | Tidak boleh |
|---|---|---|
| Route | Mendaftarkan URL, middleware, nama route | Logika apa pun |
| Controller | Menerima request, memanggil Action, mengembalikan view atau redirect | Query rumit, validasi manual, logika bisnis |
| Form Request | Validasi dan otorisasi input | Menyimpan data |
| Action | Satu aksi bisnis (mis. buat garansi, cari garansi) | Mengurus tampilan atau HTTP |
| Model | Relasi, cast, scope query, accessor sederhana | Logika bisnis panjang, kirim pesan, panggil layanan luar |
| Policy | Hak akses | Logika lain |
| Blade | Menampilkan data yang sudah siap | Query, logika bisnis, perhitungan tanggal rumit |
| Enum | Nilai tetap (status garansi, jenis kategori) | Logika bisnis |

Aturan emas: **Blade tidak boleh memanggil `Model::where(...)`.** Data disiapkan di Controller atau View Component.

## 5. Penamaan

- Class: `PascalCase`, kata benda (`Warranty`, `WarrantyController`). Action: kata kerja (`CreateWarranty`, `GenerateWarrantyCode`).
- Method dan variabel: `camelCase`. Nama harus menjelaskan isinya, bukan singkatan (`$warrantyEndDate`, bukan `$d`).
- Tabel dan kolom database: `snake_case`, tabel jamak (`warranties`, `purchase_date`).
- Route: huruf kecil dan tanda hubung (`/cek-garansi`, `/produk`). Nama route: `warranty.check`, `products.index`.
- Blade dan file JS: `kebab-case` (`product-card.blade.php`, `mobile-menu.js`).
- Kode dalam bahasa Inggris. Teks yang dilihat pengunjung dalam bahasa Indonesia.
- Boolean diawali `is`, `has`, `can` (`is_active`, `hasExpired()`).

## 6. Filament (admin)

- Satu resource satu folder. Pisahkan definisi form, tabel, dan halaman dalam class tersendiri. Ikuti struktur yang dipakai versi Filament yang terpasang. Kalau versinya menaruh form dan tabel dalam satu file Resource, ekstrak ke class sendiri begitu file melewati batas ukuran.
- Logika bisnis (mis. membuat kode garansi) **tidak** ditulis di dalam Resource. Panggil Action dari `app/Actions`.
- Label dan teks Indonesia ditaruh di satu tempat (file `lang` atau properti resource), bukan tersebar.
- Hak akses lewat Policy.

## 7. Aturan kode

### Wajib

- `declare(strict_types=1);` di file PHP baru.
- Tipe parameter dan tipe kembalian di semua method.
- Early return, bukan `if` bersarang.
- Validasi lewat Form Request, bukan `$request->validate()` di controller.
- Mass assignment dilindungi (`$fillable`), jangan `$guarded = []`.
- Nilai tetap lewat Enum atau konstanta, bukan angka atau string ajaib.
- Konfigurasi dari `config/`, bukan `env()` langsung di kode (kecuali di file config).
- Eager loading (`with()`) untuk mencegah N+1 query.
- Pesan error untuk pengguna tidak membocorkan detail teknis.

### Dilarang

- Logika bisnis di Blade, route, atau Model besar.
- Query di dalam loop.
- Kode hasil salin-tempel di dua tempat atau lebih. Ekstrak.
- Kode yang dikomentari lalu dibiarkan. Hapus (sudah ada Git).
- `dd()`, `dump()`, `var_dump()`, `console.log` tersisa di kode yang di-commit.
- Fungsi yang melakukan lebih dari satu hal.
- Menambah package tanpa persetujuan.
- `rand()` atau `mt_rand()` untuk hal yang menyangkut keamanan (kode garansi memakai `random_int`).

### Komentar

- Tulis **kenapa**, bukan **apa**. Kode yang jelas tidak perlu komentar penjelas baris.
- Komentar hanya untuk keputusan yang tidak jelas, batasan, atau jebakan.
- Hindari `TODO` yang tidak menjelaskan tindak lanjutnya. Jika perlu, sertakan konteks singkat dan catat tindak lanjut di media yang memang dipakai proyek.

## 8. Frontend

- Tailwind lewat kelas utilitas dan komponen Blade. Tidak ada atribut `style=""` inline.
- Warna, font, dan ukuran hanya dari token di `DESIGN.md`. Tidak ada hex yang ditulis langsung di komponen.
- Pola UI yang muncul tiga kali atau lebih dijadikan komponen Blade (`x-button`, `x-product-card`, `x-section-heading`).
- JS seminimal mungkin. Satu fitur satu file, `app.js` hanya mengimpor.
- Tidak ada library JS baru tanpa persetujuan.
- Semua gambar lewat komponen yang memastikan `alt`, `width`, `height`, dan `loading="lazy"` (kecuali gambar paling atas).

## 9. Keamanan dasar

- Semua input divalidasi di server.
- Form memakai CSRF (bawaan Laravel).
- Endpoint cek garansi punya rate limit.
- Kode garansi dibuat dengan `random_int`, dengan indeks unik di database.
- Data pelanggan tidak ditampilkan penuh ke publik (nama disamarkan).
- `.env` tidak masuk Git. Tidak ada kata sandi atau kunci di kode.
- `APP_DEBUG=false` di production.

## 10. Pengujian

Minimal ada tes otomatis untuk bagian yang risikonya paling besar:

| Yang diuji | Contoh |
|---|---|
| Pembuat kode garansi | Format benar, tidak memuat 0/O/1/I/L, unik |
| Pencarian garansi | Kode valid ketemu, kode salah tidak, huruf besar-kecil dan tanda hubung diabaikan |
| Data publik garansi | Tidak memuat nomor HP, alamat, atau nomor nota |
| Rate limit | Percobaan berulang diblokir |
| Hak akses admin | Pengguna biasa tidak bisa masuk `/admin` |
| Halaman publik | Setiap halaman mengembalikan status 200 |

Tes ditaruh di `tests/Feature` (alur) dan `tests/Unit` (logika murni), satu file per bagian.

## 11. Git

- Satu commit satu perubahan yang utuh. Jangan menggabung banyak hal dalam satu commit.
- Pesan commit jelas dan berbentuk perintah, contoh: `Add warranty code generator`.
- Satu cabang per fitur. Gabung ke cabang utama setelah tes lolos.
- Jalankan formatter (`./vendor/bin/pint`) sebelum commit.

## 12. Selesai kalau...

Sebelum menyatakan pekerjaan selesai:

1. Tidak ada file yang melewati batas ukuran tanpa alasan.
2. Tidak ada logika bisnis di Blade, route, atau Resource.
3. Tidak ada kode salinan ganda dan tidak ada sisa `dd()` atau `console.log`.
4. Tes yang relevan ditulis dan lolos.
5. Formatter sudah dijalankan.
6. Tampilan mengikuti `DESIGN.md`.
7. Tidak ada fitur atau package di luar `MVP.md`.

## 13. Kalau ragu

Pilih struktur yang paling gampang dicari orang lain tiga bulan lagi. Lebih baik banyak file kecil dengan nama jelas daripada satu file besar yang isinya campur aduk.

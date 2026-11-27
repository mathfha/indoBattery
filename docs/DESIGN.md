# DESIGN.md - INDOBATTERY

Panduan visual website toko aki INDOBATTERY (Banjarmasin). Baca file ini sebelum bikin atau mengubah tampilan apa pun. Kalau ada hal yang belum diatur di sini, tanya dulu. Jangan menambah warna, font, efek, atau package baru atas inisiatif sendiri.

## Arah beranda terbaru

Brief pemilik pada 25 November 2026 menjadi acuan khusus untuk route `/` dan menggantikan komposisi beranda di bagian 5 sampai 7. Beranda dibuat mobile-first sebagai pita panel selebar kontainer dengan jarak tipis, radius 24px, warna latar dan tata letak yang bervariasi. Urutan panel: hero dengan foto toko dari pemilik, pengantar, Produk, Cek Garansi, Tentang toko, Kata pelanggan, ajakan WhatsApp, lalu footer gelap. Beranda hanya memberi pengantar dan tautan ke halaman lain, tanpa katalog, form garansi, peta, testimoni, atau daftar layanan.

Gunakan copy, warna panel, tombol, dan placeholder kontak sesuai brief pemilik. Jangan tampilkan nomor WhatsApp, alamat, jam buka, atau cerita toko yang belum dikonfirmasi sebagai fakta. Selama pratinjau, data contoh disimpan terpusat di `config/indobattery.php` dan diberi pemberitahuan yang terlihat pada setiap halaman. Data tersebut bukan data produksi. Tautan WhatsApp menuju informasi kontak di footer selama nomor resmi belum tersedia. Jangan membuat ulasan contoh; halaman Ulasan tetap menampilkan keadaan kosong sampai tersedia ulasan asli dan izin publikasi. Panduan token, tipografi, aksesibilitas, dan performa di dokumen ini tetap berlaku jika tidak diganti oleh brief terbaru.

Dial beranda: ENERGY 3 / RHYTHM 3 / MOTION 1. Biru dan kuning mengikuti palet pemilik, judul besar memberi energi, komposisi pita yang berganti menjaga ritme, dan gerak dibatasi pada umpan balik kontrol.

Foto hero memakai gambar bagian dalam toko yang diberikan pemilik, dengan crop WebP terpisah untuk ponsel dan layar lebar. Halaman Profile menampilkan foto tampak depan toko, standar layanan, alur pengerjaan, foto fasilitas serta pengecekan, dan peta Google Maps dari tautan lokasi yang diberikan pemilik (sedangkan alamat lengkap, jam buka, dan kontak ditempatkan terpusat di footer). Peta hanya tampil di Profile, bukan Beranda. Pita Produk di Beranda menampilkan foto rak stok produk toko dan pita Profil menampilkan foto tampak depan toko.

Halaman `/produk` menggabungkan daftar layanan dengan kategori aki mobil, motor, dan industri. Layanan memakai daftar teks sederhana, sedangkan setiap kategori memakai ilustrasi SVG berbeda yang ditandai "FOTO DUMMY". Hindari nama atau spesifikasi produk yang belum dikonfirmasi.

## 1. Arah desain

**Siapa yang pakai:** orang Banjarmasin yang lagi butuh aki, hampir pasti lewat HP, sering buru-buru (aki soak, mobil nggak mau hidup).

**Tugas utamanya:** (1) tahu toko ini jual apa dan ada di mana, (2) chat WhatsApp, (3) cek garansi.

**Kesan yang dikejar:** tegas, jelas, dan bisa dipercaya, seperti toko otomotif yang rapi. Bukan mewah, bukan "startup".

**Satu ide visual:** biru tua yang kuat sebagai warna toko, kuning hanya untuk menyorot hal yang harus dilihat, foto asli toko dan produk sebagai bukti. Hierarki dibuat dari ukuran, berat font, dan jarak, bukan dari hiasan.

Referensi Battery Shop Indonesia hanya dipakai untuk memahami kebutuhan (hero, cek garansi, testimoni). Jangan salin layout, teks, aset, atau identitasnya.

## 2. Token

Tulis ulang ke konfigurasi Tailwind sesuai versi yang terpasang (v4: blok `@theme` di CSS, v3: `tailwind.config.js`). Jangan hardcode hex di komponen.

```css
@theme {
  --font-sans: "Inter", ui-sans-serif, system-ui, sans-serif;
  --font-heading: "Inter", ui-sans-serif, system-ui, sans-serif;

  --color-brand: #1D4ED8;          /* biru utama */
  --color-brand-dark: #1E40AF;     /* biru gelap */
  --color-brand-tint: #EFF6FF;     /* biru lembut hover/fokus */
  --color-brand-red: #B91C1C;      /* merah utama */
  --color-brand-red-dark: #991B1B; /* merah gelap untuk footer & band gelap */
  --color-accent: #F5BE2E;         /* kuning, penekanan */
  --color-accent-tint: #FEF9C3;    /* kuning tipis */
  --color-alert: #DC2626;          /* merah, pesan error & status habis */
  --color-ink: #0F172A;            /* teks utama */
  --color-ink-muted: #475569;      /* teks pendukung */
  --color-line: #E2E8F0;           /* border */
  --color-surface: #FFFFFF;        /* latar section & kartu putih bersih */
  --color-surface-alt: #F8FAFC;
  --color-ok: #15803D;             /* status Aktif */
  --color-ok-tint: #DCFCE7;
  --color-alert-tint: #FEE2E2;
  --color-whatsapp: #25D366;       /* hanya tombol WhatsApp */
}
```

### Aturan pemakaian warna

| Warna | Dipakai untuk | Tidak boleh |
|---|---|---|
| Biru `brand` & `brand-dark` | Judul halaman, band Cek Garansi, band pengantar, band ajakan WhatsApp, tombol utama | Dicampur gradasi ungu |
| Merah `brand-red` & `brand-red-dark` | Footer (`brand-red-dark`), band alur layanan, penomoran keunggulan, logo `INDO` | Menurunkan kontras teks (pakai putih atau kuning di atas merah gelap) |
| Kuning `accent` | Garis pemisah header/footer, sorotan hero, band ulasan, tombol di atas biru | Teks kuning tipis di atas latar putih |
| Putih `surface` & `surface-alt` | Latar konten/kartu agar nyaman dibaca di antara band biru, kuning, dan merah | Memakai warna pastel krem pucat |
| Hijau `ok` & `whatsapp` | Status Aktif (`ok`) dan tombol WhatsApp (`whatsapp`) saja | Elemen dekorasi |

Kontras yang harus terjaga: teks `ink` di atas putih dan kuning, teks putih di atas `brand`, teks kuning hanya di atas `brand` atau `brand-dark` dan hanya untuk ukuran besar atau tebal.

Tidak ada gradasi sebagai hiasan. Satu-satunya gradasi yang boleh: lapisan gelap di atas foto hero supaya teks terbaca (lihat bagian 6).

## 3. Tipografi

Satu keluarga font self-hosted (lisensi OFL-1.1, subset latin, total 4 file WOFF2 dengan `font-display: swap`): **Inter** (`400`, `500`, `700`, `800`). Preload hanya untuk bobot `700` dan `400`.

| Peran | Font & Bobot | Ukuran | Line height |
|---|---|---|---|
| H1 (satu per halaman) | Inter 700 | `clamp(2.25rem, 5.2vw, 3.75rem)` | 1.1 |
| H2 | Inter 700 | `clamp(1.75rem, 3.8vw, 2.5rem)` | 1.15 |
| H3 | Inter 700 | `1.5rem` | 1.25 |
| Isi | Inter 400 | `1.0625rem` (17px; boleh 18px bila perlu di HP) | 1.6 |
| Teks kecil | Inter 500 | `0.875rem` | 1.5 |
| Tombol | Inter 700 | `1rem` | 1.2 |
| Kode garansi (input & hasil) | Inter 500 | `1rem` | 1.4 |

- Perataan teks: kiri. Rata tengah hanya untuk hero dan satu band ajakan.
- Letter-spacing normal di semua elemen; satu-satunya tempat yang memakai tracking (`0.05em`), huruf kapital (`uppercase`), dan `font-variant-numeric: tabular-nums` adalah **kode garansi** (input dan hasil).
- Jangan memakai `text-transform: uppercase` untuk teks panjang, `text-shadow`, atau teks bergradasi.
- Lebar baris artikel dan paragraf maksimal sekitar 65 karakter.
- Judul dan nama produk pakai kalimat biasa, jangan Title Case Semua.

## 4. Layout dan spasi

- Basis spasi 4px. Pakai kelipatan: 8, 12, 16, 24, 32, 48, 64, 80.
- Container maksimal 1200px, padding samping 20px di HP, 24px di desktop.
- Jarak antar section: 48px di HP, 80px di desktop.
- Breakpoint: 640px dan 1024px. **Rancang HP dulu**, desktop menyusul.
- Dekat berarti berhubungan: jarak dalam satu kelompok lebih kecil daripada jarak antar kelompok. Pakai jarak sebelum pakai kotak.

### Bentuk

- Radius: 8px (tombol, input), 12px (kartu, foto). Lingkaran hanya untuk tombol WhatsApp.
- Border: 1px `line`.
- Bayangan: satu tingkat saja. Kartu diam `0 1px 2px rgba(15,23,42,.06)`. Kartu yang bisa diklik saat hover `0 6px 20px rgba(15,23,42,.10)`.
- Tidak ada efek kaca (glassmorphism), neon, glow, atau blob dekoratif.

## 5. Struktur Beranda (urutan dan bentuk tiap section)

Tiap section sengaja dibuat berbeda bentuknya. **Maksimal dua section memakai grid kartu.** Kalau semuanya kartu, halaman terasa dicetak dari satu template.

| # | Section | Bentuk |
|---|---|---|
| 1 | Hero | Foto penuh lebar dengan lapisan gelap, teks rata tengah |
| 2 | Kategori produk | Tiga blok besar berbasis foto, judul di atas foto, seluruh blok bisa diklik |
| 3 | Layanan | Daftar dua kolom: judul dan satu kalimat, tanpa kotak, tanpa ikon berlatar warna |
| 4 | Cek Garansi | Band biru penuh lebar: judul, kolom input besar, tombol |
| 5 | Lokasi | Dua kolom: peta di kiri, alamat, jam buka, telepon, tombol "Buka Maps" di kanan |
| 6 | Ulasan | Satu ulasan besar di atas, dua ulasan kecil di bawah |
| 7 | Ajakan WhatsApp | Band kuning penuh lebar, teks `ink`, tombol hijau WhatsApp |
| 8 | Footer | Biru gelap, logo, alamat, kontak, tautan menu |

Halaman lain mengikuti prinsip yang sama: satu fokus per layar, satu aksi utama per alur.

## 6. Hero

- Foto toko atau teknisi asli (selama dev pakai foto dummy).
- Lapisan gelap: `rgba(15, 23, 42, 0.55)` rata, atau gradasi tipis dari bawah ke atas. Tujuannya supaya teks putih terbaca, bukan hiasan.
- Isi: H1 (nama toko atau kalimat yang memuat kata kunci seperti "Jual aki mobil dan motor di Banjarmasin"), satu kalimat penjelas, dua tombol (Cek Garansi dan Lihat Produk).
- Nama kota tampil sebagai teks biasa di dalam kalimat atau alamat, bukan label pil di atas judul.
- Satu kata atau frasa boleh disorot kuning, hanya satu.
- Tinggi sekitar 80% layar di desktop. Di HP, jangan penuh satu layar kalau isi pentingnya jadi terdorong ke bawah.
- Foto: 16:9 untuk desktop, 4:5 untuk HP (dipotong terpisah). Format WebP, maksimal sekitar 300 KB.

**Tekstur hero & pita warna:** Di atas dasar warna `brand`, `brand-dark`, `brand-red`, `accent`, atau di atas foto hero dan lapisan gelap, tampilkan pola garis kontur topografi SVG statis melalui komponen `hero-pattern`. Tugasnya memberi kedalaman tanpa menambah elemen UI baru atau mengganggu teks. Ketebalan garis `1,25px` dan `2px` tiap garis ke-4 dengan opasitas `18-26%` pada varian `solid` (`surface`), `14-20%` pada varian `photo` (`surface`), serta `12-18%` pada varian kuning `accent` (`ink`), dengan mask tipis yang memudarkan garis ke arah teks dan tombol. Pola bersifat statis sepenuhnya (tanpa animasi dan tanpa parallax). Untuk section berlatar terang (`surface` dan `surface-alt`), gunakan tekstur berbeda berupa arsiran diagonal 45° CSS sangat tipis (`16px`, garis `ink` `3,8%`) agar kontras teks tetap tinggi dan ritme antar section tetap terasa.

## 7. Komponen

### Tombol
- **Utama:** latar `brand`, teks putih, tinggi 48px, radius 8px, bobot 700. Hover `brand-dark`.
- **Sekunder:** garis `brand` 2px, teks `brand`, latar transparan.
- **Di atas latar biru atau foto gelap:** utama berlatar `accent` dengan teks `ink`, sekunder berlatar transparan dengan garis putih.
- **WhatsApp:** latar `whatsapp`, teks `ink` atau putih sesuai kontras, ikon WhatsApp di kiri.
- Area sentuh minimal 44x44px. Tombol utama di HP selebar kontainer.
- Fokus keyboard: outline 2px `brand` dengan jarak 2px (di atas latar biru, pakai `accent`). Fokus harus selalu kelihatan.

### Navbar
- Putih, menempel di atas (sticky), tinggi 72px, border bawah 1px `line`.
- Logo kiri, enam menu (Beranda, Profile, Layanan/Produk, Cek Garansi, Blog, Ulasan), tombol "Chat WhatsApp" kanan.
- Menu aktif: teks `brand` dengan garis bawah 2px `accent`.
- HP: ikon hamburger membuka panel dari samping, bisa dipakai dengan keyboard, tombol tutup jelas.

### Kartu produk
- Foto 1:1 dengan `object-contain` di atas latar `surface-alt` (supaya aki dengan bentuk berbeda tetap utuh), nama, merek, tombol "Tanya via WhatsApp".
- Tanpa harga, tanpa label diskon.
- Pesan WhatsApp terisi otomatis memuat nama aki.

### Ulasan
- Nama, komentar (keluhan, pengecekan/tindakan, hasil), jenis layanan, konteks kendaraan/aki, dan foto bukti pemasangan (kalau ada).
- Tanpa bintang rating, tanpa angka total ulasan, kecuali klien menyediakan data asli.

### Input dan form Cek Garansi
- Tinggi 48px, border 1px `line`, radius 8px, label selalu kelihatan (bukan hanya placeholder).
- Fokus: border `brand` dan ring tipis `brand-tint`.
- Format kode contoh di bawah kolom: `IB-7K4M-X9PQ`.

### Status garansi
- **Aktif:** teks `ok` di atas `ok-tint`, ditambah kata "Aktif".
- **Habis:** teks `alert` di atas `alert-tint`, ditambah kata "Habis".
- Jangan mengandalkan warna saja: selalu ada teks status.
- Hanya status ini yang boleh berbentuk lencana (badge).

## 8. Status yang harus ada

| Kondisi | Tampilan |
|---|---|
| Memuat (cek garansi) | Tombol nonaktif dan teks "Mencari..." |
| Hasil ditemukan | Kartu hasil: nama disamarkan, merek aki, tanggal beli, tanggal berakhir, status |
| Tidak ditemukan | Pesan netral "Kode tidak ditemukan" dan tombol "Tanya via WhatsApp" |
| Input salah format | Pesan di bawah kolom, teks `alert` dan ikon, bukan warna saja |
| Terlalu banyak percobaan | "Terlalu banyak percobaan. Coba lagi beberapa menit lagi." |
| Kategori kosong | "Belum ada produk di kategori ini. Tanya langsung lewat WhatsApp." |
| Halaman 404 | Pesan singkat, tautan ke Beranda dan Produk |

## 9. Gambar dan ikon

**Gambar**
- Foto asli toko, produk, dan teknisi dari klien. Selama dev, pakai kotak placeholder bertuliskan jelas **"FOTO DUMMY"**, bukan stok orang tersenyum atau gambar AI yang meniru foto asli.
- Rasio konsisten: produk 1:1, hero 16:9 (HP 4:5), bukti ulasan 4:3.
- WebP kualitas sekitar 80. Produk di bawah 80 KB, hero di bawah 300 KB. Lazy load kecuali gambar paling atas.
- Semua gambar punya teks alt yang menjelaskan isinya (contoh: "Aki mobil Yuasa NS60", "Teknisi memasang aki di Banjarmasin").

**Ikon**
- Satu set: Heroicons outline 24px (sudah dipakai Filament). Ketebalan garis seragam.
- Ikon hanya dipakai kalau membawa arti (telepon, lokasi, centang, WhatsApp).
- Tidak ada emoji sebagai ikon. Tidak ada ikon di dalam kotak atau lingkaran berwarna sebagai hiasan.

## 10. Gerak

- Transisi hover, fokus, dan buka-tutup menu: 150-200ms, hanya warna dan bayangan.
- Tidak ada animasi saat halaman dimuat, tidak ada parallax. Gerak terus-menerus hanya dipakai untuk marquee logo merek di pita **Pengantar** Beranda dan `/produk`, dan berhenti saat hover/fokus atau saat `prefers-reduced-motion` aktif.
- Hormati `prefers-reduced-motion`: matikan semua transisi non-esensial.
- Gerak hanya boleh menjelaskan perubahan keadaan (menu terbuka, tombol ditekan, hasil muncul).

## 11. Nada tulisan

- Bahasa Indonesia yang santai tapi jelas. Kalimat pendek. Bicara ke pembeli langsung.
- Hindari kata klise: terdepan, inovatif, solusi terbaik, revolusioner, terpercaya se-Indonesia, nomor 1.
- **Jangan menulis klaim yang tidak dikonfirmasi klien.** Contoh: "100% original", lama garansi, tahun berdiri, jumlah pelanggan, merek yang dijual. Kalau belum ada datanya, pakai penanda `[ISI DARI KLIEN]`.
- Tidak ada angka statistik, logo klien, rating, atau testimoni buatan.
- Tombol memakai kata kerja: "Tanya via WhatsApp", "Cek Garansi", "Lihat Produk", "Buka Maps".

## 12. Aksesibilitas dan performa

- Kontras teks minimal 4,5:1 (3:1 untuk teks besar).
- Semua kontrol bisa dipakai dengan keyboard dan punya label.
- Satu H1 per halaman, urutan heading tidak loncat.
- Jangan sampai ada teks yang terpotong atau menumpuk di lebar 360px.
- Target: Lighthouse mobile untuk performa dan SEO di atas 90.
- Tombol WhatsApp melayang: lingkaran 56px di pojok kanan bawah, jarak 16px dari tepi. Beri ruang di bawah konten supaya tidak menutupi footer dan tombol lain.

## 13. Halaman admin (Filament)

Pakai tampilan bawaan Filament, jangan didesain ulang. Cukup:
- Warna utama panel diatur ke `brand` (#1D4ED8).
- Logo dan favicon toko dipasang.
- Label menu dan kolom memakai bahasa Indonesia.

## 14. Daftar larangan

Dilarang kecuali klien atau desain yang disetujui meminta:

- Gradasi ungu atau biru-ungu, efek kaca, neon, glow, blob dekoratif
- Label pil kecil di atas judul (eyebrow), nomor, pola, atau bentuk dekoratif tanpa arti (kecuali pola garis kontur di hero dan pita berwarna)
- Ikon di kotak berwarna, emoji sebagai ikon
- Banyak kartu bentuk sama berulang di setiap section
- Foto orang tersenyum generik, ilustrasi 3D, gambar stok yang terasa palsu
- Angka statistik, bintang rating, logo mitra, atau testimoni yang tidak asli
- Semua teks rata tengah
- Parallax atau animasi muncul-saat-scroll di semua elemen (kecuali marquee logo merek di **Pengantar** dan `/produk`)

## 15. Uji sebelum commit tiap halaman

Cek di lebar 360px, 768px, dan 1280px:

1. Apa hal terpenting di layar ini? Apakah langsung kelihatan tanpa hiasan?
2. Apakah hanya memakai token di bagian 2 dan 3?
3. Setiap elemen dekoratif: apa tugasnya? Kalau dihapus dan halamannya tetap jelas atau malah lebih jelas, hapus.
4. Apakah bentuk section berbeda-beda, atau semuanya kartu yang sama?
5. Apakah semua teks dan klaim berasal dari klien atau jelas berlabel dummy?
6. Apakah status kosong, memuat, dan error sudah ada?
7. Apakah fokus keyboard kelihatan dan gambar punya alt?
8. Apakah pola di hero mengganggu keterbacaan teks?

Kalau satu pun gagal, perbaiki hal yang paling berdampak dulu, lalu ulangi.

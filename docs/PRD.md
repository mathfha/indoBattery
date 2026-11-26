PRD Website INDOBATTERY
Versi 0.1 · 25 November 2026 · Draf untuk didiskusikan dengan klien
1. Ringkasan
Website company profile untuk toko aki INDOBATTERY di Banjarmasin. Satu toko, satu lokasi. Tujuan utamanya: muncul di Google untuk pencarian seperti “jual aki Banjarmasin”, memudahkan calon pembeli chat lewat WhatsApp, dan membiarkan pelanggan mengecek garansi sendiri di website.
2. Tujuan dan ukuran berhasil
Tujuan
Ukuran
Muncul di Google lokal
Semua halaman terindeks di Google Search Console, Google Business Profile terverifikasi, kata kunci utama dipantau tiap bulan
Dapat chat WhatsApp
Klik tombol WhatsApp tercatat di Google Analytics
Cek garansi mandiri
Pelanggan bisa cek status garansi tanpa menghubungi toko
Cepat di HP
Skor Lighthouse mobile untuk performa dan SEO di atas 90
Peringkat #1 tidak bisa dijanjikan karena Google yang menentukan. Yang dijanjikan adalah pekerjaan SEO dan laporannya. Hasilnya biasanya mulai terlihat 3-6 bulan.
3. Pengguna
• Calon pembeli: orang Banjarmasin yang lagi butuh aki, biasanya cari lewat HP dan mau cepat tanya stok.
• Pelanggan lama: mau cek garansi aki.
• Staf toko (beberapa orang): kelola produk, testimoni, dan data garansi lewat admin.
• Pemilik toko: memutuskan dan menyetujui desain.
4. Ruang lingkup
Termasuk: 6 halaman publik, desain custom, SEO dasar, tombol WhatsApp, Google Maps, halaman admin (produk, testimoni, garansi), Cek Garansi, setup domain, hosting, SSL, dan deploy.
Tidak termasuk (kecuali dibicarakan lagi): harga dan keranjang belanja, multi cabang, multi bahasa, form kontak, penulisan artikel lewat admin, pengelolaan Google Business Profile berkelanjutan, maintenance bulanan.
5. Halaman
URL
Halaman
Isi
/
Beranda
Hero, kategori produk, layanan, blok Cek Garansi, lokasi toko, ulasan, ajakan WhatsApp
/profile
Profile
Cerita toko, keunggulan, peta dan jam buka
/produk
Layanan/Produk
Katalog per kategori dan daftar layanan
/cek-garansi
Cek Garansi
Form pengecekan dan hasil
/blog
Blog
Daftar dan detail artikel
/ulasan
Ulasan
Testimoni pelanggan
Tombol WhatsApp melayang ada di semua halaman. Navbar mengarah ke halaman terpisah, bukan anchor #.
6. Fitur
Katalog produk
• Kategori: Aki Mobil, Aki Motor, Aki Industri (lihat pertanyaan terbuka no. 2).
• Tanpa harga dan tanpa keranjang.
• Tiap aki punya tombol “Tanya via WhatsApp” yang membuka chat dengan pesan terisi otomatis berisi nama aki.
• Dikelola dari admin: nama, merek, kategori, deskripsi singkat, foto, tampil atau sembunyikan, urutan.
Ulasan
• Admin menambah testimoni: nama, komentar, foto bukti (opsional), kategori, tampil atau sembunyikan.
Cek Garansi
Alur: pelanggan masukkan nomor garansi, sistem mencari, lalu menampilkan hasil. Kalau tidak ketemu, muncul pesan dan tombol WhatsApp.
Data yang tampil ke publik dibatasi: nama pelanggan disamarkan (contoh: “Budi S.”), jenis dan merek aki, tanggal beli, tanggal garansi berakhir, dan status Aktif atau Habis. Data lain tidak ditampilkan.
Keamanan: batasi percobaan per IP (rate limit), nomor garansi tidak boleh bisa ditebak berurutan, dan semua input divalidasi.
Input data: manual satu per satu lewat admin. Impor dari Excel bisa jadi tambahan nanti.
Nomor yang dipakai untuk pengecekan belum diputuskan (nomor nota, nomor seri aki, atau kode garansi). Ini harus jelas sebelum fitur dibangun.
Halaman admin
• Login aman, dipakai beberapa orang.
• Dua peran: Admin (semua akses, kelola akun) dan Staf (produk, testimoni, garansi).
• Modul: Produk, Testimoni, Garansi.
• Pengaturan umum (nomor WhatsApp, alamat, jam buka) tidak masuk admin dan diubah lewat developer.
Blog
Halaman blog tetap ada untuk SEO. Isi dan penulisnya masih didiskusikan dengan klien. Karena tidak masuk admin, artikel awal ditambahkan oleh developer. Kalau klien nanti mau menulis sendiri, modul Blog di admin jadi tambahan terpisah.
7. SEO
• Kata kunci utama: jual aki Banjarmasin, ganti aki mobil Banjarmasin, toko aki motor Banjarmasin, aki UPS dan genset Banjarmasin. Riset kata kunci dilakukan sebelum copywriting final.
• Satu H1 per halaman, title dan meta description unik, URL rapi, alt teks pada gambar.
• Schema LocalBusiness (nama, alamat, telepon, jam buka), sitemap.xml, robots.txt.
• Daftar ke Google Search Console dan pasang Google Analytics.
• Gambar format WebP dan lazy load.
• Google Business Profile: klien belum punya, jadi dibuat dan diverifikasi (biasanya lewat kode verifikasi ke alamat toko). Isi kategori, foto, jam buka, dan samakan nama, alamat, telepon dengan website. Untuk pencarian lokal, ini sama pentingnya dengan website.
• Minta pelanggan memberi ulasan Google.
8. Desain dan konten
• Desain dibuat di Google Stitch dan masih berubah. Klien yang menyetujui.
• Warna dominan biru dan kuning, merah hanya aksen kecil.
• Tampilan responsif untuk HP dan desktop.
• Logo dan foto produk dari klien. Selama pengembangan pakai foto dan teks dummy.
• Teks dan foto final disediakan klien.
9. Tech stack
Bagian
Pilihan
Alasan
Framework
Laravel (versi stabil terbaru)
Matang dan cocok untuk situs dengan database
Admin
Filament
CRUD admin cepat dibuat, ada hak akses per peran
Database
MySQL
Tersedia di hampir semua hosting
Frontend
Blade (render di server) + Tailwind CSS
HTML sudah jadi dari server, bagus untuk SEO dan ringan
Gambar
WebP
Loading cepat
Versi kode
Git + GitHub
Riwayat perubahan dan cadangan
Hosting
PHP 8.2 ke atas, MySQL, Composer, akses SSH
Paket Entry Hosting tanpa SSH, kemungkinan tidak cukup
Versi pasti Laravel, Filament, dan PHP dicek saat setup proyek.
Praktik yang diterapkan: validasi lewat Form Request, hak akses lewat policy, perlindungan CSRF bawaan Laravel, rate limit di form publik, file .env tidak masuk Git, HTTPS dipaksa, cache route dan config di production, serta backup database dan file berkala.
10. Struktur data (ringkas)
• users: nama, email, password, peran
• categories: nama, slug, urutan
• products: kategori, nama, merek, slug, deskripsi, foto, aktif, urutan
• testimonials: nama, komentar, foto, kategori, tampil
• warranties: nomor garansi (unik), nama pelanggan, produk atau merek aki, nomor seri (opsional), tanggal beli, tanggal garansi berakhir, catatan
• posts (blog): judul, slug, isi, gambar, tanggal terbit
11. Jadwal kasar
Kerja paruh waktu sekitar 4-5 minggu. Bergantung pada kelengkapan materi dari klien.
Minggu
Pekerjaan
1
Setup proyek, hosting, domain, finalisasi desain, riset kata kunci
2
Layout, Beranda, Profile, Produk
3
Admin, katalog, testimoni, Cek Garansi
4
Blog, Ulasan, SEO teknis, Google Business Profile, isi konten
5
Testing di HP dan browser, revisi, deploy, serah terima
12. Risiko
• Foto dan teks dari klien telat, jadwal bergeser.
• Sumber dan nomor data garansi belum jelas, fitur Cek Garansi bisa berubah.
• Klien berharap peringkat #1 cepat, perlu dijelaskan sejak awal bahwa SEO butuh waktu.
• Hosting tidak mendukung Laravel, perlu pindah paket.
• Scope melebar (blog di admin, harga, keranjang), dikerjakan sebagai tambahan terpisah.
• Data garansi salah input oleh staf, ditangani lewat validasi dan panduan singkat admin.
13. Pertanyaan terbuka
1.  Garansi dicek pakai apa (nomor nota, nomor seri, atau kode garansi), dan dari mana datanya?
2.  Kategori produk: tiga (Mobil, Motor, Industri) atau dua bagian?
3.  Siapa yang menulis blog dan seberapa sering? Perlu modul blog di admin atau tidak?
4.  Nomor WhatsApp, alamat lengkap, jam buka, dan link Google Maps toko.
5.  Domain dan hosting: apakah indobattery.id jadi dipakai, dan paket mana yang mendukung PHP, Composer, dan SSH?
6.  Paket menyebut copywriting, tapi teks disediakan klien. Batasnya perlu dipertegas, termasuk jumlah revisi.
7.  Google Business Profile dibuatkan sebagai bagian paket atau tambahan?

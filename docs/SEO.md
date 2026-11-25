---
spec: "2.0.0"
site:
  brand: "INDOBATTERY"
  domain: "indobattery.id"
  canonical: "https://indobattery.id"
  type: "local"
  locale: "id-ID"
keywords:
  primary: "jual aki Banjarmasin"
  secondary:
    - "ganti aki mobil Banjarmasin"
    - "toko aki motor Banjarmasin"
    - "aki UPS dan genset Banjarmasin"
    - "toko aki terdekat Banjarmasin"
  negative:
    - "aki bekas murahan"
    - "aki rekondisi ilegal"
    - "download nota aki"
    - "free download"
competitors: []
intent:
  transactional:
    priority: "critical"
    queries:
      - "toko aki banjarmasin terdekat"
      - "beli aki mobil banjarmasin antar pasang"
      - "ganti aki motor banjarmasin"
  informational:
    priority: "high"
    queries:
      - "cara cek garansi aki indobattery"
      - "tanda aki mobil mulai soak"
      - "pilihan aki genset banjarmasin"
  local:
    priority: "critical"
    queries:
      - "alamat toko aki indobattery banjarmasin"
      - "toko aki buka hari ini di banjarmasin"
pages:
  - id: "homepage"
    url: "/"
    status: "planned"
    priority: 1
    keyword: "jual aki Banjarmasin"
    title: "INDOBATTERY — Toko Aki Mobil, Motor & Industri Banjarmasin"
    description: "Pusat penjualan dan penggantian aki mobil, motor, dan industri di Banjarmasin dengan layanan konsultasi WhatsApp dan cek garansi mandiri."
  - id: "profile"
    url: "/profile"
    status: "planned"
    priority: 2
    keyword: "profil toko aki indobattery banjarmasin"
    title: "Profil & Lokasi Toko INDOBATTERY Banjarmasin"
    description: "Tentang toko aki INDOBATTERY Banjarmasin, komitmen keaslian produk resmi, jam operasional, dan lokasi toko."
  - id: "produk"
    url: "/produk"
    status: "planned"
    priority: 1
    keyword: "katalog aki mobil motor banjarmasin"
    title: "Katalog Produk & Layanan Aki — INDOBATTERY"
    description: "Katalog aki original bergaransi untuk mobil, motor, genset, dan industri di Banjarmasin."
  - id: "cek-garansi"
    url: "/cek-garansi"
    status: "planned"
    priority: 1
    keyword: "cek garansi aki online banjarmasin"
    title: "Cek Status Garansi Aki Online — INDOBATTERY"
    description: "Layanan mandiri pengecekan status garansi resmi pembelian aki di INDOBATTERY Banjarmasin."
  - id: "blog"
    url: "/blog"
    status: "planned"
    priority: 3
    keyword: "tips perawatan aki mobil motor"
    title: "Blog & Edukasi Perawatan Aki — INDOBATTERY"
    description: "Tips, edukasi merawat aki kendaraan, tanda aki soak, dan panduan memilih aki tepat."
  - id: "ulasan"
    url: "/ulasan"
    status: "planned"
    priority: 2
    keyword: "testimoni toko aki indobattery"
    title: "Testimoni & Ulasan Pelanggan — INDOBATTERY"
    description: "Ulasan jujur pelanggan mengenai produk dan layanan penggantian aki di INDOBATTERY Banjarmasin."
schema:
  types:
    - "LocalBusiness"
    - "AutomotiveBusiness"
    - "FAQPage"
    - "BreadcrumbList"
    - "Review"
crawl:
  sitemap: "/sitemap.xml"
  robots: "/robots.txt"
  llms_txt: "/llms.txt"
  allow_ai_bots: true
  disallow:
    - "/admin"
    - "/admin/*"
claims:
  prices: []
  forbidden:
    - "garansi peringkat 1 google"
    - "aki gratis"
    - "termurah se-indonesia"
    - "aki rekondisi"
provider:
  name: null
  endpoint: null
---

# SEO.md — INDOBATTERY (Banjarmasin)

## 1. Canonical Business & Product Facts
- **Bisnis:** Toko fisik spesialis penjualan dan penggantian aki kendaraan & industri di Banjarmasin, Kalimantan Selatan.
- **Kategori Produk:** Aki Mobil, Aki Motor, Aki Industri (UPS & Genset).
- **Model Transaksi:** Tanpa keranjang belanja online; pemesanan, tanya stok, dan konsultasi diarahkan langsung via WhatsApp resmi toko.
- **Fitur Unggulan:** Layanan mandiri Cek Garansi Aki secara online via website dengan perlindungan privasi data pelanggan (nama disamarkan).
- **Target Geografis:** Banjarmasin dan wilayah sekitarnya.

## 2. Page & AEO Rules (Panduan untuk AI Coding Agent & Copywriter)
- **Direct Answer (40–60 kata):** Awali setiap halaman utama dengan jawaban langsung yang jelas mengenai layanan, ketersediaan aki, dan cara pemesanan via WhatsApp.
- **Local Intent Dominance:** Sertakan informasi NAP (Name, Address, Phone / WhatsApp) yang konsisten di footer, halaman kontak/profil, dan skema JSON-LD.
- **Call-to-Action WhatsApp:** Setiap katalog produk wajib memiliki tombol "Tanya via WhatsApp" dengan teks pesan pre-filled otomatis menyebutkan nama dan tipe aki.
- **Perlindungan Privasi Cek Garansi:** Halaman `/cek-garansi` tidak boleh mengekspos data pribadi lengkap pelanggan (nama wajib disamarkan, misal: "Budi S.").
- **Struktur FAQ:** Sertakan blok FAQ dengan schema `FAQPage` JSON-LD di halaman Beranda dan Layanan (misal: jam operasional, jenis aki yang tersedia, syarat klaim garansi).

## 3. Do Not Claim (Klaim Terlarang)
- **Jangan pernah menjanjikan:** "Peringkat #1 di Google", "Harga termurah se-Indonesia", atau klaim bahwa aki disediakan secara gratis.
- **Jangan mencantumkan harga langsung** di katalog website publik tanpa konfirmasi dari pemilik toko (karena harga dan ketersediaan stok bergerak dinamis).
- **Jangan memuat ulasan atau testimoni palsu:** Semua testimoni di halaman `/ulasan` harus berasal dari masukan riil pelanggan.

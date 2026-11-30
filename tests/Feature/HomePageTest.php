<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_page_displays_the_store_information_and_real_navigation_targets(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('<html lang="id">', false)
            ->assertSee('site-header--overlay')
            ->assertSee('rel="preload"', false)
            ->assertSee('inter-latin-700', false)
            ->assertSee('inter-latin-400', false)
            ->assertDontSee('fonts.googleapis.com', false)
            ->assertSee('images/logo/indobattery-mark.svg')
            ->assertSee('brand-logo__mark')
            ->assertSee('bg-brand-red-dark')
            ->assertSee('bg-brand-dark')
            ->assertSee('bg-accent')
            ->assertSee('<h1', false)
            ->assertSee('Aki mobil soak di Banjarmasin?')
            ->assertSee('Kami siap datang 24 jam')
            ->assertSee('INDOBATTERY Banjarmasin menyediakan aki mobil, motor, dan industri')
            ->assertSee('100% original')
            ->assertDontSee('Cek digital + struk cetak')
            ->assertDontSee('Toko: Setiap hari, 09.00-18.00')
            ->assertSee('href="'.route('warranty').'"', false)
            ->assertSee('href="'.route('products').'"', false)
            ->assertSee('hero-actions__button', false)
            ->assertDontSee('<span>WhatsApp</span>', false)
            ->assertSee('Lihat Layanan &amp; Produk', false)
            ->assertSee('Setiap hari, 09.00-18.00 (Layanan tetap 24 jam)')
            ->assertSee('Berpengalaman puluhan tahun')
            ->assertDontSee('Berdiri sejak 10 Maret 2026')
            ->assertSee('Garansi resmi hingga 12 bulan')
            ->assertSee('terima tukar tambah aki lama')
            ->assertSee('Cek, pasang, dan antar aki 24 jam ke lokasi Anda di Banjarmasin.')
            ->assertDontSee('Pratinjau data contoh.')
            ->assertDontSee('demo-notice')
            ->assertDontSee('Informasi kontak pada halaman ini masih berupa data contoh.')
            ->assertDontSee('FOTO DUMMY')
            ->assertSee('images/storefront/hero-interior-mobile.webp')
            ->assertSee('images/storefront/hero-interior-desktop.webp')
            ->assertSee('images/storefront/intro-car-m3.webp')
            ->assertSee('images/storefront/intro-service.webp')
            ->assertSee('images/storefront/intro-print-check.webp')
            ->assertSee('images/storefront/intro-lounge.webp')
            ->assertSee('images/storefront/intro-technician.webp')
            ->assertSee('images/storefront/intro-install-mercedes.webp')
            ->assertSee('images/storefront/intro-charging.webp')
            ->assertSee('images/storefront/intro-install-bmw.webp')
            ->assertSee('images/storefront/intro-roadside-xpander.webp')
            ->assertSee('images/storefront/intro-night-veloz.webp')
            ->assertSee('images/storefront/intro-customer-warranty.webp')
            ->assertDontSee('images/storefront/intro-racks-fb.webp')
            ->assertDontSee('images/storefront/intro-racks-solite.webp')
            ->assertDontSee('images/storefront/intro-jumper.webp')
            ->assertDontSee('images/storefront/intro-water-check.webp')
            ->assertSee('data-photo-strip', false)
            ->assertSee('brand-marquee__track', false)
            ->assertSee('images/brands/dark/gs-astra.svg')
            ->assertSee('GS Astra')
            ->assertSee('Yuasa')
            ->assertSee('Delkor')
            ->assertSee('Faster')
            ->assertSee('alt="Bagian dalam toko INDOBATTERY dengan rak aki dan area pelayanan"', false)
            ->assertDontSee('images/dummy/battery-products.svg')
            ->assertSee('images/products/products-showcase-hd.webp')
            ->assertSee('images/storefront/storefront-exterior.webp')
            ->assertSee('alt="Tampak depan toko aki INDOBATTERY dengan rak aki dan spanduk toko"', false)
            ->assertSee('fetchpriority="high"', false)
            ->assertSee('preserveAspectRatio="xMidYMid slice"', false)
            ->assertSee('preserveAspectRatio="xMidYMin slice"', false)
            ->assertSee('vector-effect="non-scaling-stroke"', false)
            ->assertSee('stroke-surface/14', false)
            ->assertSee('stroke-surface/20', false)
            ->assertSee('stroke-surface/18', false)
            ->assertSee('stroke-surface/26', false)
            ->assertSee('stroke-ink/12', false)
            ->assertSee('stroke-ink/18', false)
            ->assertSee('Buka layanan &amp; produk', false)
            ->assertSee('Buka halaman Cek Garansi')
            ->assertSee('Chat WhatsApp')
            ->assertSee('id="profil"', false)
            ->assertSee('id="produk"', false)
            ->assertSee('id="keuntungan"', false)
            ->assertSee('id="layanan-unggulan"', false)
            ->assertSee('id="cek-garansi"', false)
            ->assertSee('id="ulasan"', false)
            ->assertSee('Keuntungan Memakai Produk &amp; Jasa Kami', false)
            ->assertSee('Gratis Pengecekan Kondisi Aki')
            ->assertSee('Gratis Storing')
            ->assertDontSee('Gratis Scan')
            ->assertSee('Mengapa pelanggan memilih INDOBATTERY?')
            ->assertSee('Teknisi Handal')
            ->assertSee('Cek Digital &amp; Struk Cetak', false)
            ->assertDontSee('Battery Shop Indonesia')
            ->assertSee('Jalan Raya Banjar Indah Permai')
            ->assertSee('+62 821 4881 6198')
            ->assertSee('https://wa.me/6282148816198')
            ->assertSee('https://web.facebook.com/people/Indo-Battery/61587146365523/')
            ->assertSee('https://www.instagram.com/indobattery')
            ->assertSee('https://www.tiktok.com/@indobattery?_r=1')
            ->assertSee('aria-label="Facebook INDOBATTERY"', false)
            ->assertSee('aria-label="WhatsApp INDOBATTERY"', false)
            ->assertSee('images/social/facebook.svg')
            ->assertSee('images/social/instagram.svg')
            ->assertSee('images/social/whatsapp.svg')
            ->assertSee('images/social/tiktok.svg')
            ->assertSee('images/payment/gpn.svg')
            ->assertSee('images/payment/mastercard.svg')
            ->assertSee('images/payment/visa.svg')
            ->assertSee('images/payment/qris.svg')
            ->assertDontSee('08xx-xxxx-xxxx')
            ->assertDontSee('Nomor contoh, belum dapat dihubungi.')
            ->assertSee('Ulasan asli pelanggan INDOBATTERY Banjarmasin dari Google Maps')
            ->assertSee('Inu Kencana Hadi')
            ->assertSee('adyatma dwi santoso')
            ->assertSee('NAJWA MAULIDA')
            ->assertSee('images/reviews/review-01.webp')
            ->assertSee('images/reviews/review-02.webp')
            ->assertSee('images/reviews/review-03.webp')
            ->assertSee('Lihat semua ulasan')
            ->assertSee('<blockquote', false)
            ->assertDontSee('<form', false)
            ->assertDontSee('floating-whatsapp', false)
            ->assertDontSee('iframe', false)
            ->assertDontSee('href="#"', false)
            ->assertDontSee('user-scalable=no');
    }

    public function test_mobile_menu_uses_a_native_dialog_and_named_controls(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('<dialog id="menu-ponsel"', false)
            ->assertSee('aria-label="Tutup menu"', false)
            ->assertSee('aria-controls="menu-ponsel"', false)
            ->assertDontSee('mobile-bottom-nav', false);
    }

    public function test_public_pages_show_labeled_example_content(): void
    {
        $this->get('/profile')
            ->assertOk()
            ->assertSee('site-header__backdrop')
            ->assertSee('Jalan Raya Banjar Indah Permai')
            ->assertSee('Berpengalaman puluhan tahun')
            ->assertSee('100% original')
            ->assertDontSee('Berdiri sejak 10 Maret 2026')
            ->assertDontSee('2026-03-10')
            ->assertSee('Setiap hari, 09.00-18.00 (Layanan tetap 24 jam)')
            ->assertSee('garansi resmi hingga 12 bulan')
            ->assertSee('tukar tambah aki lama')
            ->assertSee('images/service/battery-installation.webp')
            ->assertSee('alt="Mobil dengan kap mesin terbuka, kotak aki dan perlengkapan kerja di lantai"', false)
            ->assertSee('maps.google.com/maps?q=-3.3462001%2C114.6224417&amp;z=15&amp;output=embed', false)
            ->assertSee('title="Peta lokasi INDOBATTERY di Banjar Indah Permai, Banjarmasin"', false)
            ->assertDontSee('Buka petunjuk arah di Google Maps')
            ->assertSee('target="_blank"', false)
            ->assertSee('rel="noopener noreferrer"', false);

        $this->get('/produk')
            ->assertOk()
            ->assertSee('Layanan &amp; Produk', false)
            ->assertSee('Perawatan aki berkala')
            ->assertSee('Layanan antar pasang 24 jam')
            ->assertSee('Strum aki')
            ->assertSee('Jamper aki')
            ->assertSee('images/service/perawatan-aki.webp')
            ->assertSee('images/service/antar-pasang-24-jam.webp')
            ->assertSee('images/service/strum-aki.webp')
            ->assertSee('images/service/jamper-aki.webp')
            ->assertSee('Aki mobil')
            ->assertSee('Aki motor')
            ->assertSee('Aki industri')
            ->assertDontSee('Tanya via WhatsApp')
            ->assertSee('images/products/aki-mobil.webp')
            ->assertSee('images/products/aki-motor.webp')
            ->assertSee('images/products/aki-industri.webp')
            ->assertDontSee('images/dummy/batteries/motorcycle.svg')
            ->assertDontSee('FOTO DUMMY')
            ->assertDontSee('Aki mobil 12V 45Ah')
            ->assertSee('Merek aki yang tersedia')
            ->assertSee('brand-marquee__track')
            ->assertSee('GS Astra')
            ->assertSee('Delkor')
            ->assertSee('Faster')
            ->assertSee('Massiv XP')
            ->assertSee('G-Force')
            ->assertSee('Yuasa')
            ->assertSee('Amaron')
            ->assertSee('Varta')
            ->assertSee('Solite')
            ->assertSee('Furukawa');

        $this->get('/ulasan')
            ->assertOk()
            ->assertDontSee('ULASAN DUMMY (PRATINJAU)')
            ->assertSee('Inu Kencana Hadi')
            ->assertSee('adyatma dwi santoso')
            ->assertSee('Google Maps')
            ->assertDontSee('Keluhan:')
            ->assertDontSee('Hendra W. (Contoh)');

        $this->get('/cek-garansi')
            ->assertOk()
            ->assertSee('IB-6AF7AF-DA1234IB')
            ->assertSee('Masukkan kode garansi')
            ->assertDontSee('contact-panel');
    }

    public function test_warranty_preview_returns_the_sample_record_for_the_sample_code(): void
    {
        $this->post('/cek-garansi', ['code' => 'ib 6af7af-da1234ib'])
            ->assertOk()
            ->assertSee('Status garansi aki')
            ->assertSee('Pelanggan Contoh')
            ->assertSee('Merek Contoh')
            ->assertSee('Aktif');
    }

    public function test_warranty_preview_shows_a_neutral_not_found_state(): void
    {
        $this->post('/cek-garansi', ['code' => 'IB-ABCD-EFGH'])
            ->assertOk()
            ->assertSee('Kode tidak ditemukan')
            ->assertSee('Tanya via WhatsApp')
            ->assertDontSee('Pelanggan Contoh');
    }

    public function test_warranty_preview_validates_the_code_field(): void
    {
        $this->from('/cek-garansi')
            ->post('/cek-garansi', ['code' => str_repeat('x', 40)])
            ->assertRedirect('/cek-garansi')
            ->assertSessionHasErrors('code');
    }

    public function test_sitemap_and_local_seo_schema_are_present(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('AutoPartsStore')
            ->assertSee('Mo-Su 09:00-18:00')
            ->assertSee('+6282148816198')
            ->assertSee('Banjarmasin Selatan');

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<urlset', false)
            ->assertSee('/produk')
            ->assertSee('/cek-garansi');
    }

    public function test_hero_pattern_supports_solid_and_photo_variants_without_inline_styles(): void
    {
        $solidHtml = (string) $this->blade('<x-hero-pattern variant="solid" />');
        $photoHtml = (string) $this->blade('<x-hero-pattern variant="photo" />');
        $accentHtml = (string) $this->blade('<x-hero-pattern variant="accent" />');

        $this->assertStringContainsString('stroke-surface/18', $solidHtml);
        $this->assertStringContainsString('stroke-surface/26', $solidHtml);
        $this->assertStringNotContainsString('style=', $solidHtml);
        $this->assertSame(14, substr_count($solidHtml, '<path'));
        $this->assertLessThanOrEqual(15360, strlen($solidHtml));

        $this->assertStringContainsString('stroke-surface/14', $photoHtml);
        $this->assertStringContainsString('stroke-surface/20', $photoHtml);
        $this->assertStringNotContainsString('style=', $photoHtml);

        $this->assertStringContainsString('stroke-ink/12', $accentHtml);
        $this->assertStringContainsString('stroke-ink/18', $accentHtml);
        $this->assertStringNotContainsString('style=', $accentHtml);

        $homeHtml = (string) $this->get('/')->getContent();
        $this->assertSame(84, substr_count($homeHtml, 'vector-effect="non-scaling-stroke"'));
        $this->assertSame(6, substr_count($homeHtml, 'contour-pattern'));
        $this->assertSame(3, substr_count($homeHtml, 'light-hatch-pattern'));

        $this->get('/profile')->assertSee('contour-pattern', false);
        $this->get('/produk')->assertSee('contour-pattern', false);
        $this->get('/cek-garansi')->assertSee('contour-pattern', false);
        $this->get('/ulasan')->assertSee('contour-pattern', false);
    }

    public function test_build_asset_fallback_serves_compiled_css_and_blocks_unsafe_paths(): void
    {
        $manifest = json_decode((string) file_get_contents(public_path('build/manifest.json')), true);
        $cssFile = basename((string) ($manifest['resources/css/app.css']['file'] ?? ''));
        $this->assertNotSame('', $cssFile);

        $this->get('/build/assets/'.$cssFile)
            ->assertOk()
            ->assertHeader('Content-Type', 'text/css; charset=utf-8')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->get('/build/assets/..%2F..%2F.env')->assertNotFound();
        $this->get('/build/assets/index.php')->assertNotFound();
        $this->get('/build/assets/nonexistent.css')->assertNotFound();
    }
}

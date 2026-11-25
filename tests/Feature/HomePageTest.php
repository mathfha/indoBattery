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
            ->assertSee('<h1', false)
            ->assertSee('Jual aki mobil dan motor di')
            ->assertSee('Banjarmasin')
            ->assertSee('FOTO DUMMY')
            ->assertSee('images/dummy/hero-workshop.svg')
            ->assertSee('images/dummy/battery-products.svg')
            ->assertSee('images/dummy/storefront.svg')
            ->assertSee('fetchpriority="high"', false)
            ->assertSee('Buka halaman Produk')
            ->assertSee('Buka halaman Cek Garansi')
            ->assertSee('Chat WhatsApp')
            ->assertSee('id="profil"', false)
            ->assertSee('id="produk"', false)
            ->assertSee('id="cek-garansi"', false)
            ->assertSee('id="ulasan"', false)
            ->assertSee('[ISI DARI KLIEN]')
            ->assertDontSee('<form', false)
            ->assertDontSee('<blockquote', false)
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
            ->assertSee('aria-controls="menu-ponsel"', false);
    }

    public function test_homepage_destinations_have_real_placeholder_pages_until_content_is_available(): void
    {
        foreach (['/profile', '/produk', '/cek-garansi', '/ulasan'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('Konten halaman ini akan ditambahkan setelah materi dari pemilik tersedia.');
        }
    }
}

<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class ProfilePageTest extends TestCase
{
    public function test_profile_page_displays_story_advantages_workflow_facilities_and_map(): void
    {
        $response = $this->get('/profile');

        $response
            ->assertOk()
            ->assertSee('Tentang INDOBATTERY')
            ->assertSee('Mengapa ganti aki di INDOBATTERY')
            ->assertSee('Cek aki digital dengan hasil cetak')
            ->assertSee('Tukar tambah aki bekas segala merek')
            ->assertSee('Cara kerja layanan di toko &amp; 24 jam', false)
            ->assertSee('Suasana toko &amp; standar pengecekan', false)
            ->assertSee('images/storefront/storefront-exterior.webp')
            ->assertSee('images/storefront/intro-lounge.webp')
            ->assertSee('images/storefront/intro-print-check.webp')
            ->assertSee('images/service/battery-installation.webp')
            ->assertSee('Lokasi toko')
            ->assertDontSee('Buka petunjuk arah di Google Maps')
            ->assertDontSee('Area antar pasang gratis')
            ->assertDontSee('Metode pembayaran')
            ->assertDontSee('Layanan &amp; ketentuan', false);
    }
}

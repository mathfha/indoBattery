<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class ReviewPageTest extends TestCase
{
    public function test_reviews_page_displays_filters_vehicle_context_proof_photos_and_cta(): void
    {
        $response = $this->get('/ulasan');

        $response
            ->assertOk()
            ->assertSee('ULASAN DUMMY (PRATINJAU)')
            ->assertSee('Semua layanan')
            ->assertSee('Antar pasang 24 jam')
            ->assertSee('Ganti aki di toko')
            ->assertSee('Perawatan &amp; jamper', false)
            ->assertSee('Niaga &amp; industri', false)
            ->assertSee('Toyota Avanza')
            ->assertSee('GS Astra Hybrid / MF')
            ->assertSee('images/storefront/intro-technician.webp')
            ->assertSee('images/storefront/intro-print-check.webp')
            ->assertSee('Sudah pernah ganti atau cek aki di INDOBATTERY?')
            ->assertSee('Kirim ulasan via WhatsApp');
    }

    public function test_reviews_page_supports_category_query_filter(): void
    {
        $response = $this->get('/ulasan?kategori=niaga-industri');

        $response
            ->assertOk()
            ->assertSee('href="'.route('reviews', ['kategori' => 'niaga-industri']).'"', false)
            ->assertSee('aria-current="true"', false)
            ->assertSee('Rahmat S. (Contoh)');
    }
}

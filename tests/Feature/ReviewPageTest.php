<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class ReviewPageTest extends TestCase
{
    public function test_reviews_page_displays_filters_google_maps_reviews_and_cta(): void
    {
        $response = $this->get('/ulasan');

        $response
            ->assertOk()
            ->assertDontSee('ULASAN DUMMY (PRATINJAU)')
            ->assertSee('Semua layanan')
            ->assertSee('Antar pasang 24 jam')
            ->assertSee('Cek &amp; konsultasi aki', false)
            ->assertSee('Inu Kencana Hadi')
            ->assertSee('NAJWA MAULIDA')
            ->assertSee('saksik tv')
            ->assertSee('adyatma dwi santoso')
            ->assertSee('Seftila Nawalia')
            ->assertSee('rizky fadhillah')
            ->assertSee('Google Maps')
            ->assertDontSee('Keluhan:')
            ->assertSee('Sudah pernah ganti atau cek aki di INDOBATTERY?')
            ->assertSee('Kirim ulasan via WhatsApp');
    }

    public function test_reviews_page_supports_category_query_filter(): void
    {
        $response = $this->get('/ulasan?kategori=konsultasi');

        $response
            ->assertOk()
            ->assertSee('href="'.route('reviews', ['kategori' => 'konsultasi']).'"', false)
            ->assertSee('aria-current="true"', false)
            ->assertSee('NAJWA MAULIDA')
            ->assertSee('Seftila Nawalia');
    }
}

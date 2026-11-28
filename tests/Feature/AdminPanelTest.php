<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Filament\Widgets\SalesChartWidget;
use App\Filament\Widgets\StoreStatsOverview;
use App\Filament\Widgets\TopBrandsChartWidget;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\ReviewSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')
            ->assertRedirect('/admin/login');

        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('INDOBATTERY');
    }

    public function test_authorized_admin_can_access_dashboard_print_test_and_reviews_crud_pages(): void
    {
        $this->seed(ReviewSeeder::class);

        $admin = User::factory()->create([
            'name' => 'Admin INDOBATTERY',
            'email' => 'idb@rifki.com',
            'role' => User::ROLE_ADMIN,
        ]);

        $guestUser = User::factory()->create([
            'email' => 'pembeli@example.com',
        ]);

        $review = Review::query()->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertDontSee('FilamentInfoWidget');

        Livewire::actingAs($admin)
            ->test(StoreStatsOverview::class)
            ->assertOk()
            ->assertSee('Omzet Bulan Ini')
            ->assertSee('Laba Kotor Bulan Ini')
            ->assertSee('Total Stok Aki')
            ->assertSee('Garansi Aktif');

        Livewire::actingAs($admin)
            ->test(SalesChartWidget::class)
            ->assertOk()
            ->assertSee('Omzet & Laba Kotor');

        Livewire::actingAs($admin)
            ->test(TopBrandsChartWidget::class)
            ->assertOk()
            ->assertSee('Penjualan Aki per Merek (Unit Terjual)');

        $this->actingAs($admin)
            ->get('/admin/reviews')
            ->assertOk()
            ->assertSee('Ulasan Pelanggan')
            ->assertSee($review->author);

        $teknisi = User::factory()->create([
            'email' => 'teknisi-test@adminIDB.com',
            'role' => User::ROLE_TEKNISI,
        ]);

        $this->actingAs($teknisi)->get('/admin/invoices')->assertOk()->assertSee('Invoice &amp; Garansi', false);
        $this->actingAs($teknisi)->get('/admin/invoices/create')->assertOk()->assertDontSee('Harga Modal (Rp)');
        $this->actingAs($teknisi)->get('/admin')->assertRedirect('/admin/invoices');
        $this->actingAs($teknisi)->get('/admin/warranties')->assertRedirect('/admin/invoices');
        $this->actingAs($teknisi)->get('/admin/products')->assertForbidden();
        $this->actingAs($teknisi)->get('/admin/brands')->assertForbidden();
        $this->actingAs($teknisi)->get('/admin/stock-movements')->assertForbidden();
        $this->actingAs($teknisi)->get('/admin/reviews')->assertForbidden();

        $this->actingAs($admin)
            ->get('/admin/reviews/create')
            ->assertOk()
            ->assertSee('Nama Pelanggan');

        $this->actingAs($admin)
            ->get('/admin/reviews/'.$review->id.'/edit')
            ->assertOk()
            ->assertSee($review->author);

        $this->actingAs($guestUser)
            ->get('/admin')
            ->assertForbidden();

        $this->actingAs($guestUser)
            ->get('/admin/reviews')
            ->assertForbidden();
    }

    public function test_database_reviews_drive_home_and_reviews_page_for_create_edit_and_delete(): void
    {
        $review = Review::query()->create([
            'author' => 'Budi Santoso',
            'rating' => 5,
            'area' => 'Google Maps',
            'category' => 'antar-pasang',
            'service' => 'Ulasan Google Maps · Antar pasang ke rumah',
            'comment' => 'Aki cepat datang dan dipasang rapi.',
            'image' => null,
            'image_alt' => null,
            'sort_order' => 1,
            'is_published' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Aki cepat datang dan dipasang rapi.');

        $this->get('/ulasan')
            ->assertOk()
            ->assertSee('Budi Santoso');

        $review->update([
            'comment' => 'Komentar ulasan sudah diperbarui admin.',
            'rating' => 4,
        ]);

        $this->get('/ulasan')
            ->assertOk()
            ->assertSee('Komentar ulasan sudah diperbarui admin.')
            ->assertSee('Rating 4 dari 5 bintang');

        $review->delete();

        $this->get('/ulasan')
            ->assertOk()
            ->assertDontSee('Budi Santoso');
    }
}

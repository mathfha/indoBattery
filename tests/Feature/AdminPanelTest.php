<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Filament\Resources\Invoices\Pages\CreateInvoice;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Models\Warranty;
use Database\Seeders\ReviewSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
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
            ->assertRedirect('/admin/invoices');

        $invoicesPage = $this->actingAs($admin)
            ->get('/admin/invoices')
            ->assertOk()
            ->assertSee('Invoice &amp; Garansi', false)
            ->assertSee('Daftar Aki')
            ->assertSee('Ulasan Pelanggan')
            ->assertDontSee('Barang Masuk &amp; Keluar', false)
            ->assertDontSee('Merek &amp; Harga', false);

        $this->assertStringNotContainsString('>Dashboard<', (string) $invoicesPage->getContent());

        $this->actingAs($admin)
            ->get('/admin/reviews')
            ->assertOk()
            ->assertSee('Ulasan Pelanggan')
            ->assertSee($review->author);

        $teknisi = User::factory()->create([
            'email' => 'teknisi-test@adminIDB.com',
            'role' => User::ROLE_TEKNISI,
        ]);

        $this->actingAs($teknisi)->get('/admin/invoices')->assertOk()->assertSee('Garansi Aki')->assertDontSee('Rp ');
        $this->actingAs($teknisi)->get('/admin/invoices/create')->assertOk()
            ->assertDontSee('Harga Modal (Rp)')
            ->assertDontSee('Harga Satuan (Rp)')
            ->assertDontSee('Total (Rp)');
        $this->actingAs($teknisi)->get('/admin')->assertRedirect('/admin/invoices');
        $this->actingAs($teknisi)->get('/admin/warranties')->assertRedirect('/admin/invoices');
        $this->actingAs($teknisi)->get('/admin/products')->assertForbidden();
        $this->actingAs($teknisi)->get('/admin/reviews')->assertForbidden();
        $this->actingAs($admin)->get('/admin/brands')->assertNotFound();
        $this->actingAs($admin)->get('/admin/stock-movements')->assertNotFound();

        $this->actingAs($admin)
            ->get('/admin/reviews/create')
            ->assertOk()
            ->assertSee('Nama Pelanggan');

        $this->actingAs($admin)
            ->get('/admin/reviews/'.$review->id.'/edit')
            ->assertNotFound();

        $this->actingAs($admin)
            ->get('/admin/reviews/'.$review->getRouteKey().'/edit')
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

    public function test_teknisi_must_select_product_and_cannot_input_unit_price_manually(): void
    {
        $product = Product::query()->create([
            'sku' => 'LOCK-PRICE-01',
            'name' => 'GS Astra NS60',
            'brand' => 'GS Astra',
            'category' => 'Aki mobil',
            'cost_price' => 700000,
            'selling_price' => 950000,
            'default_warranty_months' => 12,
            'stock' => 5,
            'is_active' => true,
        ]);

        $teknisi = User::factory()->create(['role' => User::ROLE_TEKNISI]);

        Livewire::actingAs($teknisi)
            ->test(CreateInvoice::class)
            ->assertFormFieldIsHidden('unit_price')
            ->assertFormFieldIsHidden('cost_price')
            ->assertFormFieldIsDisabled('product_name')
            ->assertFormFieldIsDisabled('brand')
            ->fillForm([
                'customer_name' => 'Pelanggan Teknisi',
                'product_id' => $product->id,
                'qty' => 1,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $warranty = Warranty::query()->where('customer_name', 'Pelanggan Teknisi')->firstOrFail();
        $this->assertSame(950000, $warranty->unit_price);

        $this->actingAs($teknisi);
        $this->expectException(ValidationException::class);

        Warranty::query()->create([
            'customer_name' => 'Tanpa Barang',
            'product_name' => 'Custom',
            'brand' => 'GS Astra',
            'qty' => 1,
            'unit_price' => 500000,
            'purchase_date' => today(),
            'expiry_date' => today()->addMonths(12),
        ]);
    }
}

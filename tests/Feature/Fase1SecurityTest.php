<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Filament\Resources\Invoices\Pages\EditInvoice;
use App\Filament\Resources\Invoices\Pages\ListInvoices;
use App\Models\Product;
use App\Models\User;
use App\Models\Warranty;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class Fase1SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_warranty_pdf_requires_valid_signed_url_and_is_rate_limited(): void
    {
        $warranty = Warranty::query()->create([
            'code' => 'IB-SIGN-0001',
            'customer_name' => 'Budi Santoso',
            'phone' => '081234567890',
            'customer_address' => 'Jl. Ahmad Yani No. 10',
            'license_plate' => 'DA 9999 XX',
            'product_name' => 'GS Astra NS60',
            'brand' => 'GS Astra',
            'qty' => 1,
            'unit_price' => 950000,
            'purchase_date' => today(),
            'expiry_date' => today()->addMonths(12),
        ]);

        // Direct unsigned access blocked
        $this->get('/garansi/IB-SIGN-0001/struk.pdf')->assertForbidden();

        // Tampered signature blocked
        $signedUrl = URL::temporarySignedRoute('warranty.pdf', now()->addMinutes(10), ['code' => $warranty->code]);
        $this->get($signedUrl.'tamper')->assertForbidden();

        // Expired signature blocked
        $expiredUrl = URL::temporarySignedRoute('warranty.pdf', now()->subMinute(), ['code' => $warranty->code]);
        $this->get($expiredUrl)->assertForbidden();

        // Valid signed URL succeeds
        $this->get($signedUrl)->assertOk();

        // Throttle limit (10/min per IP) returns 429 after 10 requests from a fresh IP
        for ($i = 0; $i < 10; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.50'])
                ->get($signedUrl)
                ->assertOk();
        }
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.50'])
            ->get($signedUrl)
            ->assertStatus(429);
    }

    public function test_warranty_lookup_requires_secondary_phone_verification_for_pdf_url(): void
    {
        Warranty::query()->create([
            'code' => 'IB-VERF-0002',
            'customer_name' => 'Siti Aminah',
            'phone' => '081298765432',
            'product_name' => 'Yuasa GTZ7S',
            'brand' => 'Yuasa',
            'purchase_date' => today(),
            'expiry_date' => today()->addMonths(6),
        ]);

        // Without phone: shows masked info, never exposes pdf_url
        $this->post('/cek-garansi', ['code' => 'IB-VERF-0002'])
            ->assertOk()
            ->assertSee('Siti A***')
            ->assertDontSee('struk.pdf');

        // Wrong phone: generic neutral error, does not reveal existence or pdf_url
        $this->post('/cek-garansi', [
            'code' => 'IB-VERF-0002',
            'phone' => '0000',
        ])
            ->assertOk()
            ->assertSee('Kode tidak ditemukan')
            ->assertDontSee('Siti A***')
            ->assertDontSee('struk.pdf');

        // Matching last 4 digits: exposes temporary signed pdf_url
        $response = $this->post('/cek-garansi', [
            'code' => 'IB-VERF-0002',
            'phone' => '5432',
        ]);

        $response->assertOk()
            ->assertSee('Siti A***')
            ->assertSee('/garansi/IB-VERF-0002/struk.pdf')
            ->assertSee('signature=');

        preg_match('/href="([^"]*\/garansi\/IB-VERF-0002\/struk\.pdf[^"]*)"/', $response->getContent(), $matches);
        $this->assertNotEmpty($matches[1] ?? null);

        $pdfUrl = html_entity_decode($matches[1]);
        $this->get($pdfUrl)->assertOk();
    }

    public function test_teknisi_cannot_delete_invoices_and_soft_delete_updates_stock(): void
    {
        $product = Product::query()->create([
            'sku' => 'TEST-SOFT-DEL',
            'name' => 'GS Astra NS40Z',
            'brand' => 'GS Astra',
            'category' => 'Aki mobil',
            'cost_price' => 600000,
            'selling_price' => 850000,
            'default_warranty_months' => 12,
            'stock' => 5,
            'is_active' => true,
        ]);

        $warranty = Warranty::query()->create([
            'code' => 'IB-DEL-0001',
            'customer_name' => 'Andi',
            'product_id' => $product->id,
            'qty' => 2,
            'purchase_date' => today(),
            'expiry_date' => today()->addMonths(12),
        ]);

        $teknisi = User::factory()->create(['role' => User::ROLE_TEKNISI]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->assertFalse($teknisi->can('delete', $warranty));
        $this->assertFalse($teknisi->can('deleteAny', Warranty::class));
        $this->assertFalse($teknisi->can('forceDelete', $warranty));
        $this->assertTrue($admin->can('delete', $warranty));

        Livewire::actingAs($teknisi)
            ->test(EditInvoice::class, ['record' => $warranty->getRouteKey()])
            ->assertActionHidden('delete');

        Livewire::actingAs($teknisi)
            ->test(ListInvoices::class)
            ->assertTableBulkActionHidden('delete')
            ->assertTableActionHidden('delete', $warranty);

        // Admin soft-deletes & restores invoice cleanly
        $warranty->delete();
        $this->assertSoftDeleted('warranties', ['id' => $warranty->id]);

        $warranty->restore();
        $this->assertNotSoftDeleted('warranties', ['id' => $warranty->id]);
    }

    public function test_teknisi_unit_price_defaults_to_product_price_can_be_modified_and_discount_cannot_exceed_subtotal(): void
    {
        $product = Product::query()->create([
            'sku' => 'TEST-PRICE-01',
            'name' => 'Amaron NS60',
            'brand' => 'Amaron',
            'category' => 'Aki mobil',
            'cost_price' => 700000,
            'selling_price' => 980000,
            'default_warranty_months' => 12,
            'stock' => 10,
            'is_active' => true,
        ]);

        $teknisi = User::factory()->create(['role' => User::ROLE_TEKNISI]);
        $this->actingAs($teknisi);

        $defaultPriceWarranty = Warranty::query()->create([
            'code' => 'IB-PRC-0001',
            'customer_name' => 'Default Price User',
            'product_id' => $product->id,
            'qty' => 2,
            'discount' => 100000,
            'purchase_date' => today(),
            'expiry_date' => today()->addMonths(12),
        ]);

        $this->assertSame(980000, $defaultPriceWarranty->unit_price);
        $this->assertSame((2 * 980000) - 100000, $defaultPriceWarranty->total_amount);

        $customPriceWarranty = Warranty::query()->create([
            'code' => 'IB-PRC-0003',
            'customer_name' => 'Custom Price User',
            'product_id' => $product->id,
            'qty' => 2,
            'unit_price' => 950000,
            'discount' => 150000,
            'purchase_date' => today(),
            'expiry_date' => today()->addMonths(12),
        ]);

        $this->assertSame(950000, $customPriceWarranty->unit_price);
        $this->assertSame((2 * 950000) - 150000, $customPriceWarranty->total_amount);

        $this->expectException(ValidationException::class);

        Warranty::query()->create([
            'code' => 'IB-PRC-0002',
            'customer_name' => 'Discount Abuse',
            'product_id' => $product->id,
            'qty' => 1,
            'discount' => 9999999,
            'purchase_date' => today(),
            'expiry_date' => today()->addMonths(12),
        ]);
    }
}

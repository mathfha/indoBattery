<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Filament\Resources\Invoices\Pages\CreateInvoice;
use App\Models\Product;
use App\Models\User;
use App\Models\Warranty;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class Fase2SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_hardcoded_admin_email_override_is_removed_and_default_role_is_user(): void
    {
        $userWithoutAdminRole = User::factory()->create([
            'email' => 'idb@rifki.com',
            'role' => User::ROLE_TEKNISI,
        ]);

        $this->assertFalse($userWithoutAdminRole->isAdmin());
        $this->assertTrue($userWithoutAdminRole->isTeknisi());

        // Factory & DB default role is 'user', which cannot access the Filament panel
        $defaultUser = User::factory()->create();
        $this->assertSame('user', $defaultUser->fresh()->role);
        $this->assertFalse($defaultUser->isAdmin());
        $this->assertFalse($defaultUser->isTeknisi());

        $this->actingAs($defaultUser)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_cost_price_does_not_leak_in_html_or_livewire_snapshot_for_teknisi(): void
    {
        $product = Product::query()->create([
            'sku' => 'LEAK-TEST-01',
            'name' => 'Delkor DIN80',
            'brand' => 'Delkor',
            'category' => 'Aki mobil',
            'cost_price' => 1122334,
            'selling_price' => 1650000,
            'default_warranty_months' => 12,
            'stock' => 5,
            'is_active' => true,
        ]);

        $warranty = Warranty::query()->create([
            'code' => 'IB-LEAK-0001',
            'customer_name' => 'Pelanggan Leak Test',
            'product_id' => $product->id,
            'qty' => 1,
            'purchase_date' => today(),
            'expiry_date' => today()->addMonths(12),
        ]);

        $teknisi = User::factory()->create(['role' => User::ROLE_TEKNISI]);

        // Numeric sequential ID enumeration must return 404
        $this->actingAs($teknisi)
            ->get('/admin/invoices/'.$warranty->id)
            ->assertNotFound();

        $editHtml = $this->actingAs($teknisi)
            ->get('/admin/invoices/'.$warranty->getRouteKey().'/edit')
            ->assertOk()
            ->getContent();

        $this->assertStringNotContainsString('1122334', $editHtml);
        $this->assertStringNotContainsString('1650000', $editHtml);
        $this->assertStringNotContainsString('1.650.000', $editHtml);
        $this->assertStringNotContainsString('cost_price', $editHtml);
        $this->assertStringNotContainsString('unit_price', $editHtml);

        $viewHtml = $this->actingAs($teknisi)
            ->get('/admin/invoices/'.$warranty->getRouteKey())
            ->assertOk()
            ->getContent();

        $this->assertStringNotContainsString('1122334', $viewHtml);
        $this->assertStringNotContainsString('1650000', $viewHtml);
        $this->assertStringNotContainsString('1.650.000', $viewHtml);
        $this->assertStringNotContainsString('cost_price', $viewHtml);
        $this->assertStringNotContainsString('unit_price', $viewHtml);

        // Selecting a product in CreateInvoice as teknisi should not populate cost_price or unit_price in form state
        Livewire::actingAs($teknisi)
            ->test(CreateInvoice::class)
            ->fillForm(['product_id' => $product->id])
            ->assertSet('data.cost_price', null)
            ->assertSet('data.unit_price', null);
    }

    public function test_cost_price_refreshes_when_product_id_changes_on_warranty(): void
    {
        $productA = Product::query()->create([
            'sku' => 'PROD-A',
            'name' => 'Produk A',
            'brand' => 'GS Astra',
            'category' => 'Aki mobil',
            'cost_price' => 600000,
            'selling_price' => 850000,
            'default_warranty_months' => 12,
            'stock' => 5,
            'is_active' => true,
        ]);

        $productB = Product::query()->create([
            'sku' => 'PROD-B',
            'name' => 'Produk B',
            'brand' => 'Delkor',
            'category' => 'Aki mobil',
            'cost_price' => 1250000,
            'selling_price' => 1600000,
            'default_warranty_months' => 12,
            'stock' => 5,
            'is_active' => true,
        ]);

        $warranty = Warranty::query()->create([
            'code' => 'IB-COST-0001',
            'customer_name' => 'Cost Refresh Test',
            'product_id' => $productA->id,
            'qty' => 1,
            'purchase_date' => today(),
            'expiry_date' => today()->addMonths(12),
        ]);

        $this->assertSame(600000, $warranty->cost_price);

        $warranty->update(['product_id' => $productB->id]);

        $this->assertSame(1250000, $warranty->fresh()->cost_price);
    }
}

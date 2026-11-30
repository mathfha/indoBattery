<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Warranty;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryAndInvoiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_movements_and_invoice_sales_update_product_stock_automatically(): void
    {
        $product = Product::query()->create([
            'sku' => 'NS60-GS',
            'name' => 'GS Astra NS60 12V 45Ah',
            'brand' => 'GS Astra',
            'category' => 'Aki mobil',
            'selling_price' => 950000,
            'default_warranty_months' => 12,
            'stock' => 5,
            'is_active' => true,
        ]);

        // Barang masuk +4 => stok 9
        StockMovement::query()->create([
            'product_id' => $product->id,
            'type' => StockMovement::TYPE_IN,
            'qty' => 4,
            'notes' => 'Stok masuk supplier',
        ]);
        $this->assertSame(9, $product->fresh()->stock);

        // Barang keluar manual -1 => stok 8
        StockMovement::query()->create([
            'product_id' => $product->id,
            'type' => StockMovement::TYPE_OUT,
            'qty' => 1,
            'notes' => 'Penyesuaian',
        ]);
        $this->assertSame(8, $product->fresh()->stock);

        // Penjualan lewat Invoice (tanpa input harga manual) qty 2 => total 2*950000 - 100000 = 1800000 (stok tidak ikut berkurang)
        $warranty = Warranty::query()->create([
            'customer_name' => 'Hendra',
            'phone' => '08123456789',
            'product_id' => $product->id,
            'qty' => 2,
            'discount' => 100000,
            'warranty_months' => 12,
            'purchase_date' => today(),
            'expiry_date' => today()->addMonths(12),
        ]);

        $this->assertSame('GS Astra NS60 12V 45Ah', $warranty->product_name);
        $this->assertSame('GS Astra', $warranty->brand);
        $this->assertSame(950000, $warranty->unit_price);
        $this->assertSame(1800000, $warranty->total_amount);
        $this->assertSame(8, $product->fresh()->stock);

        // Ubah qty invoice menjadi 3 => total terhitung ulang, stok tetap
        $warranty->update(['qty' => 3]);
        $this->assertSame((3 * 950000) - 100000, $warranty->fresh()->total_amount);
        $this->assertSame(8, $product->fresh()->stock);

        // Hapus invoice => soft deleted, stok tetap
        $warranty->delete();
        $this->assertSame(8, $product->fresh()->stock);
    }

    public function test_admin_can_access_products_and_stock_movements_pages(): void
    {
        $admin = User::factory()->create([
            'email' => 'idb@rifki.com',
            'role' => User::ROLE_ADMIN,
        ]);
        $guest = User::factory()->create(['email' => 'guest@example.com']);

        Product::query()->create([
            'name' => 'Yuasa GTZ7S',
            'brand' => 'Yuasa',
            'category' => 'Aki motor',
            'selling_price' => 320000,
            'default_warranty_months' => 6,
            'stock' => 10,
        ]);

        $this->actingAs($admin)->get('/admin/products')
            ->assertOk()
            ->assertSee('Yuasa GTZ7S')
            ->assertDontSee('+ Masuk')
            ->assertDontSee('- Keluar');
        $this->actingAs($admin)->get('/admin/products/create')
            ->assertOk()
            ->assertSee('Harga Modal per Aki')
            ->assertDontSee('Stok Awal');

        $this->actingAs($guest)->get('/admin/products')->assertForbidden();
    }

    public function test_brand_default_cost_and_selling_prices_auto_fill_products_and_invoices(): void
    {
        Brand::query()->create([
            'name' => 'Amaron',
            'default_cost_price' => 750000,
            'default_selling_price' => 980000,
            'is_active' => true,
        ]);

        // Tambah barang dengan merek Amaron tanpa isi harga modal/jual manual
        $product = Product::query()->create([
            'name' => 'Amaron Hi-Life NS60',
            'brand' => 'Amaron',
            'category' => 'Aki mobil',
            'stock' => 4,
        ]);

        $this->assertSame(750000, $product->cost_price);
        $this->assertSame(980000, $product->selling_price);

        // Buat invoice memilih barang tersebut -> harga modal & jual terisi otomatis
        $warranty = Warranty::query()->create([
            'customer_name' => 'Surya',
            'product_id' => $product->id,
            'qty' => 1,
            'warranty_months' => 12,
            'purchase_date' => today(),
            'expiry_date' => today()->addMonths(12),
        ]);

        $this->assertSame(750000, $warranty->cost_price);
        $this->assertSame(980000, $warranty->unit_price);
        $this->assertSame(980000, $warranty->total_amount);
        $this->assertSame(4, $product->fresh()->stock);

        $admin = User::factory()->create([
            'email' => 'idb@rifki.com',
            'role' => User::ROLE_ADMIN,
        ]);
        $this->actingAs($admin)->get('/admin/invoices')->assertOk()->assertSee('Invoice &amp; Garansi', false)->assertSee($warranty->code);
        $this->actingAs($admin)->get('/admin/invoices/create')->assertOk()->assertSee('Data Pembeli');
        $this->actingAs($admin)->get('/admin/invoices/'.$warranty->id)->assertNotFound();
        $this->actingAs($admin)->get('/admin/invoices/'.$warranty->getRouteKey())->assertOk()->assertSee('Powering Your Journey')->assertSee('INVOICE &amp; GARANSI', false)->assertSee($warranty->code);
    }

    public function test_adding_a_custom_brand_keeps_all_default_brands_in_dropdown_options(): void
    {
        Brand::query()->create([
            'name' => 'SPAREPART',
            'default_cost_price' => 50000,
            'default_selling_price' => 85000,
            'is_active' => true,
        ]);

        Brand::query()->create([
            'name' => 'Varta',
            'default_cost_price' => 0,
            'default_selling_price' => 0,
            'is_active' => false,
        ]);

        $options = Brand::optionsForSelect();

        $this->assertArrayHasKey('SPAREPART', $options);
        $this->assertArrayHasKey('GS Astra', $options);
        $this->assertArrayHasKey('Delkor', $options);
        $this->assertArrayHasKey('Yuasa', $options);
        $this->assertArrayNotHasKey('Varta', $options);
    }
}

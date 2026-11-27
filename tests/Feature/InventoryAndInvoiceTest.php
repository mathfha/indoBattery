<?php

declare(strict_types=1);

namespace Tests\Feature;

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

        // Penjualan lewat Invoice (tanpa input harga manual) qty 2 => stok 6, total 2*950000 - 100000 = 1800000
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
        $this->assertSame(6, $product->fresh()->stock);

        // Ubah qty invoice menjadi 3 => stok 5
        $warranty->update(['qty' => 3]);
        $this->assertSame(5, $product->fresh()->stock);

        // Hapus invoice => stok kembali 8
        $warranty->delete();
        $this->assertSame(8, $product->fresh()->stock);
    }

    public function test_admin_can_access_products_and_stock_movements_pages(): void
    {
        $admin = User::factory()->create(['email' => 'idb@rifki.com']);
        $guest = User::factory()->create(['email' => 'guest@example.com']);

        Product::query()->create([
            'name' => 'Yuasa GTZ7S',
            'brand' => 'Yuasa',
            'category' => 'Aki motor',
            'selling_price' => 320000,
            'default_warranty_months' => 6,
            'stock' => 10,
        ]);

        $this->actingAs($admin)->get('/admin/products')->assertOk()->assertSee('Yuasa GTZ7S');
        $this->actingAs($admin)->get('/admin/products/create')->assertOk()->assertSee('Harga Jual Satuan');
        $this->actingAs($admin)->get('/admin/stock-movements')->assertOk()->assertSee('Stok Masuk &amp; Keluar', false);
        $this->actingAs($admin)->get('/admin/stock-movements/create')->assertOk()->assertSee('Jenis Mutasi');

        $this->actingAs($guest)->get('/admin/products')->assertForbidden();
        $this->actingAs($guest)->get('/admin/stock-movements')->assertForbidden();
    }
}

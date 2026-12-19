<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Filament\Resources\Invoices\Pages\CreateInvoice;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Models\Brand;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Warranty;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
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
            ->assertSee('Harga Modal (Rp)')
            ->assertSee('Harga Jual (Rp)')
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

    public function test_owner_can_add_non_battery_items_in_products_and_invoice_only_selects_from_catalog(): void
    {
        $admin = User::factory()->create([
            'email' => 'idb@rifki.com',
            'role' => User::ROLE_ADMIN,
        ]);

        // Owner tambah barang non-aki (tanpa merek) beserta harga modal & harga jual di Daftar Aki & Barang
        Livewire::actingAs($admin)
            ->test(CreateProduct::class)
            ->fillForm([
                'category' => Product::CATEGORY_ACCESSORY,
                'name' => 'Terminal Aki Kuningan',
                'brand' => null,
                'cost_price' => 31234,
                'selling_price' => 75000,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $terminal = Product::query()->where('name', 'Terminal Aki Kuningan')->firstOrFail();
        $this->assertNull($terminal->brand);
        $this->assertSame(Product::CATEGORY_ACCESSORY, $terminal->category);
        $this->assertSame(31234, $terminal->cost_price);
        $this->assertSame(75000, $terminal->selling_price);
        $this->assertSame(0, $terminal->default_warranty_months);

        $mainBattery = Product::query()->create([
            'sku' => 'NS60-MAIN',
            'name' => 'GS Astra NS60 12V 45Ah',
            'brand' => 'GS Astra',
            'category' => 'Aki mobil',
            'cost_price' => 700000,
            'selling_price' => 950000,
            'default_warranty_months' => 12,
            'stock' => 5,
            'is_active' => true,
        ]);

        $extraProduct = Product::query()->create([
            'sku' => 'AIR-AKI-1L',
            'name' => 'Air Aki Zuur 1L',
            'brand' => 'Yuasa',
            'category' => Product::CATEGORY_ACCESSORY,
            'cost_price' => 14321,
            'selling_price' => 25000,
            'default_warranty_months' => 0,
            'stock' => 20,
            'is_active' => true,
        ]);

        $warranty = Warranty::query()->create([
            'customer_name' => 'Budi Santoso',
            'phone' => '081234567890',
            'product_id' => $mainBattery->id,
            'qty' => 1,
            'discount' => 50000,
            'warranty_months' => 12,
            'purchase_date' => today(),
            'expiry_date' => today()->addMonths(12),
        ]);

        // Tambah barang tambahan dari Daftar Aki & Barang (2 x 25.000 = 50.000)
        $catalogItem = $warranty->items()->create([
            'product_id' => $extraProduct->id,
            'qty' => 2,
        ]);

        // Tambah barang non-aki tanpa merek dari Daftar Aki & Barang (1 x 75.000 - 10.000 = 65.000)
        $terminalItem = $warranty->items()->create([
            'product_id' => $terminal->id,
            'qty' => 1,
            'discount' => 10000,
        ]);

        $warranty->refresh()->load('items');

        $this->assertSame('Air Aki Zuur 1L', $catalogItem->product_name);
        $this->assertSame(14321, $catalogItem->cost_price);
        $this->assertSame(50000, $catalogItem->total_amount);

        $this->assertSame('Terminal Aki Kuningan', $terminalItem->product_name);
        $this->assertNull($terminalItem->brand);
        $this->assertSame(31234, $terminalItem->cost_price);
        $this->assertSame(75000, $terminalItem->unit_price);
        $this->assertSame(65000, $terminalItem->total_amount);

        // Grand total: (950.000 - 50.000) + 50.000 + 65.000 = 1.015.000
        $this->assertSame(900000, $warranty->mainItemTotalAmount());
        $this->assertSame(1015000, $warranty->total_amount);
        $this->assertSame(4, $warranty->totalQty());
        // Profit: (950k-700k)*1 + (25k-14321)*2 + (75k-31234)*1 = 250000 + 21358 + 43766 = 315124
        $this->assertSame(315124, $warranty->totalProfit());

        // Admin view & PDF menampilkan semua barang + grand total
        $this->actingAs($admin)->get('/admin/invoices')
            ->assertOk()
            ->assertSee('+2 barang lain')
            ->assertSee('Rp 1.015.000');

        $this->actingAs($admin)->get('/admin/invoices/'.$warranty->getRouteKey())
            ->assertOk()
            ->assertSee('GS Astra NS60 12V 45Ah')
            ->assertSee('Air Aki Zuur 1L')
            ->assertSee('Terminal Aki Kuningan')
            ->assertSee('Rp 900.000')
            ->assertSee('Rp 1.015.000');

        $pdfHtml = view('pdf.warranty-receipt', [
            'warranty' => $warranty,
            'store' => config('indobattery.store'),
        ])->render();
        $this->assertStringContainsString('Air Aki Zuur 1L', $pdfHtml);
        $this->assertStringContainsString('Terminal Aki Kuningan', $pdfHtml);
        $this->assertStringContainsString('Rp 1.015.000', $pdfHtml);

        // Teknisi tidak boleh akses Daftar Aki & Barang dan tidak boleh melihat cost_price di Invoice
        $teknisi = User::factory()->create(['role' => User::ROLE_TEKNISI]);
        $this->actingAs($teknisi)->get('/admin/products')->assertForbidden();
        $this->actingAs($teknisi)->get('/admin/products/create')->assertForbidden();

        $editHtml = $this->actingAs($teknisi)
            ->get('/admin/invoices/'.$warranty->getRouteKey().'/edit')
            ->assertOk()
            ->getContent();
        $this->assertStringNotContainsString('cost_price', (string) $editHtml);
        $this->assertStringNotContainsString('31234', (string) $editHtml);
        $this->assertStringNotContainsString('31.234', (string) $editHtml);
        $this->assertStringNotContainsString('14321', (string) $editHtml);
        $this->assertStringNotContainsString('14.321', (string) $editHtml);

        // Cek garansi publik tetap hanya menampilkan aki utama
        $this->post('/cek-garansi', ['code' => $warranty->code])
            ->assertOk()
            ->assertSee('GS Astra NS60 12V 45Ah')
            ->assertDontSee('Terminal Aki Kuningan');

        // Hapus satu barang tambahan -> grand total terhitung ulang otomatis
        $terminalItem->delete();
        $this->assertSame(950000, $warranty->fresh()->total_amount);

        // Menambah item invoice tanpa memilih dari Daftar Aki & Barang ditolak
        $this->expectException(ValidationException::class);
        $warranty->items()->create([
            'product_name' => 'Barang Liar',
            'qty' => 1,
            'unit_price' => 50000,
        ]);
    }

    public function test_invoice_discount_validation_uses_indonesian_message_and_disables_presets_above_subtotal(): void
    {
        $product = Product::query()->create([
            'sku' => 'AKI-MTR-150',
            'name' => 'Yuasa YTZ5S',
            'brand' => 'Yuasa',
            'category' => 'Aki motor',
            'cost_price' => 110000,
            'selling_price' => 150000,
            'default_warranty_months' => 3,
            'stock' => 10,
            'is_active' => true,
        ]);

        $admin = User::factory()->create([
            'email' => 'idb@rifki.com',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->assertNotSame(
            'validation.max.numeric',
            __('validation.max.numeric', ['attribute' => 'Potongan', 'max' => 150000], 'id'),
        );

        Livewire::actingAs($admin)
            ->test(CreateInvoice::class)
            ->fillForm([
                'customer_name' => 'Test Validasi Potongan',
                'product_id' => $product->id,
                'qty' => 1,
                'unit_price' => 150000,
            ])
            ->assertActionEnabled(TestAction::make('discount_preset_100000')->schemaComponent('discount'))
            ->assertActionDisabled(TestAction::make('discount_preset_200000')->schemaComponent('discount'))
            ->assertActionDisabled(TestAction::make('discount_preset_300000')->schemaComponent('discount'))
            ->fillForm([
                'discount' => 200000,
            ])
            ->call('create')
            ->assertHasFormErrors(['discount' => 'max'])
            ->assertSee('Potongan tidak boleh melebihi subtotal harga.')
            ->assertDontSee('validation.max.numeric');
    }
}

<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use App\Models\Warranty;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WarrantyPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_lookup_active_and_expired_warranties_from_database(): void
    {
        Warranty::query()->create([
            'code' => 'IB-9A2B-3C4D',
            'customer_name' => 'Budi Santoso',
            'product_name' => 'GS Astra NS60 12V 45Ah',
            'brand' => 'GS Astra',
            'purchase_date' => now()->subMonths(2),
            'expiry_date' => now()->addMonths(10),
        ]);

        Warranty::query()->create([
            'code' => 'IB-1111-2222',
            'customer_name' => 'Andi Wijaya',
            'product_name' => 'Yuasa GTZ7S',
            'brand' => 'Yuasa',
            'purchase_date' => now()->subMonths(14),
            'expiry_date' => now()->subDays(5),
        ]);

        $this->post('/cek-garansi', ['code' => 'ib 9a2b 3c4d'])
            ->assertOk()
            ->assertSee('IB-9A2B-3C4D')
            ->assertSee('Budi S***')
            ->assertSee('GS Astra NS60 12V 45Ah')
            ->assertSee('Aktif');

        $this->post('/cek-garansi', ['code' => 'IB-1111-2222'])
            ->assertOk()
            ->assertSee('IB-1111-2222')
            ->assertSee('Andi W***')
            ->assertSee('Habis')
            ->assertSee('Garansi ini sudah tidak berlaku');

        $this->post('/cek-garansi', ['code' => 'IB-0000-9999'])
            ->assertOk()
            ->assertSee('Kode tidak ditemukan')
            ->assertSee('Tanya via WhatsApp');
    }

    public function test_admin_can_access_warranty_crud_pages_and_products_page_has_whatsapp_links(): void
    {
        $admin = User::factory()->create([
            'email' => 'idb@rifki.com',
            'role' => User::ROLE_ADMIN,
        ]);

        $warranty = Warranty::query()->create([
            'code' => 'IB-TEST-1234',
            'customer_name' => 'Rifki',
            'phone' => '081234567890',
            'customer_address' => 'Jl. Banjar Indah Permai',
            'license_plate' => 'da 1234 ab',
            'mileage' => '45.000',
            'product_name' => 'Delkor DIN66',
            'brand' => 'Delkor',
            'qty' => 1,
            'unit_price' => 950000,
            'discount' => 150000,
            'warranty_months' => 12,
            'purchase_date' => today(),
            'expiry_date' => today()->addMonths(12),
        ]);

        $this->assertSame(800000, $warranty->total_amount);
        $this->assertSame('DA 1234 AB', $warranty->license_plate);

        $this->actingAs($admin)
            ->get('/admin/invoices')
            ->assertOk()
            ->assertSee('Invoice &amp; Garansi', false)
            ->assertDontSee('Garansi Aki')
            ->assertSee('IB-TEST-1234')
            ->assertSee('DA 1234 AB')
            ->assertSee('Rp 800.000')
            ->assertSee('Aktif')
            ->assertSee('Share PDF ke WA');
        $this->actingAs($admin)
            ->get('/admin/invoices/create')
            ->assertOk()
            ->assertSee('Data Pembeli')
            ->assertSee('Detail Barang');
        $this->actingAs($admin)
            ->get('/admin/invoices/'.$warranty->id.'/edit')
            ->assertNotFound();
        $this->actingAs($admin)
            ->get('/admin/invoices/'.$warranty->getRouteKey().'/edit')
            ->assertOk()
            ->assertSee('IB-TEST-1234')
            ->assertSee('Share PDF ke WA');

        $this->get('/garansi/IB-TEST-1234/struk.pdf')
            ->assertForbidden();

        $pdfResponse = $this->get($warranty->pdfUrl());
        $pdfResponse->assertOk();
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());

        $this->assertStringNotContainsString('/struk.pdf', $warranty->whatsappMessageTemplate(false));
        $this->assertStringContainsString('Kunjungi website resmi kami: https://indobattery.id/', $warranty->whatsappMessageTemplate(false));
        $waUrl = $warranty->whatsappReceiptUrl();
        $this->assertStringStartsWith('https://wa.me/6281234567890?text=', $waUrl);
        $this->assertStringContainsString('IB-TEST-1234', urldecode($waUrl));
        $this->assertStringContainsString('/garansi/IB-TEST-1234/struk.pdf', urldecode($waUrl));
        $this->assertStringContainsString('Kunjungi website resmi kami: https://indobattery.id/', urldecode($waUrl));

        $this->get('/produk')
            ->assertOk()
            ->assertDontSee('Tanya via WhatsApp')
            ->assertSee('Chat WhatsApp');
    }
}

<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Filament\Resources\Reviews\Pages\CreateReview;
use App\Models\Product;
use App\Models\Review;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Warranty;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class Fase3SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_warranty_rejects_qty_exceeding_stock_and_rolls_back_transaction(): void
    {
        $product = Product::query()->create([
            'sku' => 'STK-LOW-01',
            'name' => 'Yuasa YTX9-BS',
            'brand' => 'Yuasa',
            'category' => 'Aki motor',
            'cost_price' => 300000,
            'selling_price' => 450000,
            'default_warranty_months' => 6,
            'stock' => 2,
            'is_active' => true,
        ]);

        $exceptionThrown = false;
        try {
            Warranty::query()->create([
                'code' => 'IB-OVER-0001',
                'customer_name' => 'Oversell Customer',
                'product_id' => $product->id,
                'qty' => 5,
                'purchase_date' => today(),
                'expiry_date' => today()->addMonths(6),
            ]);
        } catch (ValidationException $e) {
            $exceptionThrown = true;
            $this->assertArrayHasKey('qty', $e->errors());
        }

        $this->assertTrue($exceptionThrown);
        $this->assertSame(2, $product->fresh()->stock);
        $this->assertDatabaseMissing('warranties', ['code' => 'IB-OVER-0001']);
        $this->assertSame(0, StockMovement::query()->count());
    }

    public function test_manual_stock_movement_out_rejects_qty_exceeding_stock(): void
    {
        $product = Product::query()->create([
            'sku' => 'STK-LOW-02',
            'name' => 'GS Astra GTZ5S',
            'brand' => 'GS Astra',
            'category' => 'Aki motor',
            'selling_price' => 250000,
            'stock' => 1,
            'is_active' => true,
        ]);

        $exceptionThrown = false;
        try {
            StockMovement::query()->create([
                'product_id' => $product->id,
                'type' => StockMovement::TYPE_OUT,
                'qty' => 3,
                'notes' => 'Pengeluaran berlebih',
            ]);
        } catch (ValidationException) {
            $exceptionThrown = true;
        }

        $this->assertTrue($exceptionThrown);
        $this->assertSame(1, $product->fresh()->stock);
        $this->assertSame(0, StockMovement::query()->count());
    }

    public function test_review_upload_rejects_svg_and_delete_blocks_path_traversal(): void
    {
        Storage::fake('public_reviews');

        Storage::disk('public_reviews')->put('outside.txt', 'keep-me');
        Storage::disk('public_reviews')->put('reviews/valid.webp', 'img-bytes');

        // Path traversal or non-reviews/ paths must NEVER be deleted
        $traversalReview = Review::query()->create([
            'author' => 'Traversal Attempt',
            'rating' => 5,
            'category' => 'antar-pasang',
            'service' => 'Ulasan Google Maps',
            'comment' => 'Test comment',
            'image' => 'reviews/../outside.txt',
            'is_published' => false,
        ]);
        $traversalReview->delete();
        Storage::disk('public_reviews')->assertExists('outside.txt');

        $outsideReview = Review::query()->create([
            'author' => 'Outside Path',
            'rating' => 5,
            'category' => 'antar-pasang',
            'service' => 'Ulasan Google Maps',
            'comment' => 'Test comment',
            'image' => 'storefront/hero.webp',
            'is_published' => false,
        ]);
        Storage::disk('public_reviews')->put('storefront/hero.webp', 'keep-me');
        $outsideReview->delete();
        Storage::disk('public_reviews')->assertExists('storefront/hero.webp');

        // Valid reviews/ image IS deleted safely
        $validReview = Review::query()->create([
            'author' => 'Valid Review',
            'rating' => 5,
            'category' => 'antar-pasang',
            'service' => 'Ulasan Google Maps',
            'comment' => 'Test comment',
            'image' => 'reviews/valid.webp',
            'is_published' => false,
        ]);
        $validReview->delete();
        Storage::disk('public_reviews')->assertMissing('reviews/valid.webp');

        // SVG upload is rejected by ReviewForm FileUpload validation
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $svgFile = UploadedFile::fake()->create('xss.svg', 1, 'image/svg+xml');

        Livewire::actingAs($admin)
            ->test(CreateReview::class)
            ->fillForm([
                'author' => 'SVG Attacker',
                'rating' => 5,
                'category' => 'antar-pasang',
                'service' => 'Ulasan Google Maps',
                'comment' => 'Testing SVG rejection',
                'image' => $svgFile,
            ])
            ->call('create')
            ->assertHasFormErrors(['image']);
    }
}

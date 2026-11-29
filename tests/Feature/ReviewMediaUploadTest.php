<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Filament\Resources\Reviews\Pages\EditReview;
use App\Models\Review;
use App\Models\ReviewMedia;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ReviewMediaUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_uploaded_review_image_persists_in_database_and_serves_when_missing_from_web_root(): void
    {
        Storage::fake('public_reviews');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $review = Review::query()->create([
            'author' => 'adyatma dwi santoso',
            'rating' => 5,
            'area' => 'Google Maps',
            'category' => 'antar-pasang',
            'service' => 'Ulasan Google Maps · Antar pasang ke rumah',
            'comment' => 'Pelayanan bagus bisa dipanggil ke rumah dan fast respond',
            'image' => 'reviews/review-02.webp',
            'is_published' => true,
        ]);

        $uploadedPhoto = UploadedFile::fake()->image('motor-aki.jpg', 640, 480);

        Livewire::actingAs($admin)
            ->test(EditReview::class, ['record' => $review->uuid])
            ->fillForm([
                'image' => $uploadedPhoto,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $fresh = $review->fresh();
        $this->assertNotNull($fresh);
        $this->assertStringStartsWith('reviews/', (string) $fresh->image);
        $this->assertDatabaseHas('review_media', [
            'path' => $fresh->image,
            'mime_type' => 'image/jpeg',
        ]);

        // Simulate split public_html or container redeploy where public_reviews lacks the file.
        Storage::disk('public_reviews')->delete((string) $fresh->image);
        Storage::disk('public_reviews')->assertMissing((string) $fresh->image);

        $filename = basename((string) $fresh->image);
        $this->get('/images/reviews/'.$filename)
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        // Re-opening EditReview restores the local disk copy from DB for Filament preview.
        Livewire::actingAs($admin)
            ->test(EditReview::class, ['record' => $review->uuid])
            ->assertOk();

        Storage::disk('public_reviews')->assertExists((string) $fresh->image);

        // Deleting the review cleans up both disk and database mirror.
        $fresh->delete();
        $this->assertDatabaseMissing('review_media', ['path' => $fresh->image]);
        Storage::disk('public_reviews')->assertMissing((string) $fresh->image);
    }

    public function test_review_media_route_serves_existing_disk_images_and_blocks_unsafe_requests(): void
    {
        Storage::fake('public_reviews');

        $fakePng = UploadedFile::fake()->image('legacy.png', 100, 100);
        Storage::disk('public_reviews')->put('reviews/legacy-upload.png', $fakePng->getContent());

        $this->get('/images/reviews/legacy-upload.png')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        // Reject unsafe SVG/HTML files even if placed on disk or in DB.
        Storage::disk('public_reviews')->put('reviews/bad.svg', '<svg><script>alert(1)</script></svg>');
        ReviewMedia::query()->create([
            'path' => 'reviews/bad-db.html',
            'mime_type' => 'text/html',
            'size' => 15,
            'data_base64' => base64_encode('<h1>xss</h1>'),
        ]);

        $this->get('/images/reviews/bad.svg')->assertNotFound();
        $this->get('/images/reviews/bad-db.html')->assertNotFound();
        $this->get('/images/reviews/..%2Foutside.txt')->assertNotFound();
    }
}

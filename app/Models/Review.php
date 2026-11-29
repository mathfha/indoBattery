<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasUuidRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class Review extends Model
{
    use HasUuidRouteKey;
    /**
     * @var list<string>
     */
    protected $fillable = [
        'uuid',
        'author',
        'rating',
        'area',
        'category',
        'service',
        'comment',
        'image',
        'image_alt',
        'sort_order',
        'is_published',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Review $review): void {
            if (empty($review->uuid)) {
                $review->uuid = (string) \Illuminate\Support\Str::uuid();
            }
        });

        static::saving(function (Review $review): void {
            if (trim((string) $review->area) === '') {
                $review->area = 'Google Maps';
            }
        });

        static::updating(function (Review $review): void {
            if (! $review->isDirty('image')) {
                return;
            }

            $oldImage = $review->getOriginal('image');
            if (is_string($oldImage) && $oldImage !== '' && $oldImage !== $review->image) {
                static::deleteStoredImage($oldImage);
            }
        });

        static::saved(function (Review $review): void {
            if (is_string($review->image) && $review->image !== '') {
                static::persistUploadedMedia($review->image);
            }
        });

        static::deleted(function (Review $review): void {
            if (is_string($review->image) && $review->image !== '') {
                static::deleteStoredImage($review->image);
            }
        });
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function publishedForDisplay(): array
    {
        if (! Schema::hasTable('reviews')) {
            return config('indobattery.reviews', []);
        }

        return static::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(static fn (Review $review): array => $review->toCardArray())
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    public function toCardArray(): array
    {
        return [
            'id' => $this->id,
            'author' => $this->author,
            'rating' => $this->rating,
            'area' => $this->area,
            'category' => $this->category,
            'service' => $this->service,
            'vehicle' => null,
            'battery' => null,
            'comment' => $this->comment,
            'image' => static::resolveImagePath($this->image),
            'image_alt' => $this->image_alt ?: $this->service,
        ];
    }

    public static function resolveImagePath(?string $image): ?string
    {
        if (! is_string($image) || $image === '') {
            return null;
        }

        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://') || str_starts_with($image, 'images/') || str_starts_with($image, '/')) {
            return $image;
        }

        return 'images/'.ltrim($image, '/');
    }

    public static function normalizeReviewsDiskPath(?string $path): ?string
    {
        if (! is_string($path) || $path === '') {
            return null;
        }

        $diskPath = str_starts_with($path, 'images/')
            ? substr($path, strlen('images/'))
            : ltrim($path, '/');

        if ($diskPath === '' || ! str_starts_with($diskPath, 'reviews/') || str_contains($diskPath, '..')) {
            return null;
        }

        return $diskPath;
    }

    /**
     * Persist uploaded review image bytes in database so files survive redeploy or split public_html roots.
     */
    public static function persistUploadedMedia(?string $image): void
    {
        $diskPath = static::normalizeReviewsDiskPath($image);
        if ($diskPath === null || ! Schema::hasTable('review_media')) {
            return;
        }

        try {
            $disk = Storage::disk('public_reviews');
            if (! $disk->exists($diskPath)) {
                return;
            }

            $bytes = $disk->get($diskPath);
            if (! is_string($bytes) || $bytes === '') {
                return;
            }

            $mime = ReviewMedia::detectSafeImageMime($bytes);
            if ($mime === null) {
                return;
            }

            ReviewMedia::query()->updateOrCreate(
                ['path' => $diskPath],
                [
                    'mime_type' => $mime,
                    'size' => strlen($bytes),
                    'data_base64' => base64_encode($bytes),
                ],
            );
        } catch (\Throwable) {
            // Do not block review save if mirror sync fails transiently.
        }
    }

    /**
     * Restore a database-backed review photo onto the local disk when missing (e.g. after redeploy).
     */
    public static function restoreMissingLocalMedia(?string $image): void
    {
        $diskPath = static::normalizeReviewsDiskPath($image);
        if ($diskPath === null) {
            return;
        }

        try {
            $disk = Storage::disk('public_reviews');
            if ($disk->exists($diskPath) || ! Schema::hasTable('review_media')) {
                return;
            }

            $media = ReviewMedia::query()->where('path', $diskPath)->first();
            if ($media === null) {
                return;
            }

            $bytes = base64_decode($media->data_base64, true);
            if (! is_string($bytes) || $bytes === '') {
                return;
            }

            $disk->put($diskPath, $bytes, ['visibility' => 'public']);
        } catch (\Throwable) {
            // Keep form hydration resilient even on read-only disks.
        }
    }

    protected static function deleteStoredImage(string $path): void
    {
        $diskPath = static::normalizeReviewsDiskPath($path);
        if ($diskPath === null) {
            return;
        }

        try {
            if (Storage::disk('public_reviews')->exists($diskPath)) {
                Storage::disk('public_reviews')->delete($diskPath);
            }
        } catch (\Throwable) {
            // Silently ignore Flysystem errors during cleanup.
        }

        try {
            if (Schema::hasTable('review_media')) {
                ReviewMedia::query()->where('path', $diskPath)->delete();
            }
        } catch (\Throwable) {
            // Silently ignore DB cleanup errors.
        }
    }
}

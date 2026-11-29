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

    protected static function deleteStoredImage(string $path): void
    {
        $diskPath = str_starts_with($path, 'images/')
            ? substr($path, strlen('images/'))
            : ltrim($path, '/');

        if ($diskPath === '' || ! str_starts_with($diskPath, 'reviews/') || str_contains($diskPath, '..')) {
            return;
        }

        try {
            if (Storage::disk('public_reviews')->exists($diskPath)) {
                Storage::disk('public_reviews')->delete($diskPath);
            }
        } catch (\Throwable) {
            // Silently ignore Flysystem errors during cleanup.
        }
    }
}

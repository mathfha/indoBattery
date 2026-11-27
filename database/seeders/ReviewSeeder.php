<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('indobattery.reviews', []) as $index => $item) {
            $image = $item['image'] ?? null;
            if (is_string($image) && str_starts_with($image, 'images/')) {
                $image = substr($image, strlen('images/'));
            }

            Review::query()->updateOrCreate(
                [
                    'author' => $item['author'],
                    'comment' => $item['comment'],
                ],
                [
                    'rating' => (int) ($item['rating'] ?? 5),
                    'area' => $item['area'] ?? 'Google Maps',
                    'category' => $item['category'] ?? 'antar-pasang',
                    'service' => $item['service'] ?? 'Ulasan Google Maps',
                    'image' => $image,
                    'image_alt' => $item['image_alt'] ?? null,
                    'sort_order' => $index + 1,
                    'is_published' => true,
                ]
            );
        }
    }
}

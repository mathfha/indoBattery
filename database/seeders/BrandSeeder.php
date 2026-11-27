<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('indobattery.brands', []) as $brand) {
            Brand::query()->firstOrCreate(
                ['name' => $brand['name']],
                [
                    'default_cost_price' => 0,
                    'default_selling_price' => 0,
                    'is_active' => true,
                ]
            );
        }
    }
}

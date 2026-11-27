<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Brand extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'default_cost_price',
        'default_selling_price',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'default_cost_price' => 'integer',
            'default_selling_price' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function optionsForSelect(): array
    {
        if (Schema::hasTable('brands')) {
            $dbBrands = static::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->pluck('name', 'name')
                ->all();

            if ($dbBrands !== []) {
                return $dbBrands;
            }
        }

        return collect(config('indobattery.brands', []))
            ->pluck('name', 'name')
            ->all();
    }

    /**
     * @return array{cost_price: int, selling_price: int}
     */
    public static function pricingForBrand(string $brandName): array
    {
        $brand = Schema::hasTable('brands')
            ? static::query()->where('name', $brandName)->first()
            : null;

        if ($brand !== null) {
            return [
                'cost_price' => (int) $brand->default_cost_price,
                'selling_price' => (int) $brand->default_selling_price,
            ];
        }

        return [
            'cost_price' => 0,
            'selling_price' => 0,
        ];
    }
}

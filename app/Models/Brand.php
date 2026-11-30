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
        $defaultBrands = collect(config('indobattery.brands', []))
            ->pluck('name', 'name')
            ->all();

        if (! Schema::hasTable('brands')) {
            ksort($defaultBrands, SORT_NATURAL | SORT_FLAG_CASE);

            return $defaultBrands;
        }

        $inactiveKeys = static::query()
            ->where('is_active', false)
            ->pluck('name')
            ->map(static fn (string $name): string => mb_strtolower(trim($name)))
            ->all();

        $merged = [];
        foreach ($defaultBrands as $name) {
            $normalized = mb_strtolower(trim((string) $name));
            if ($normalized !== '' && ! in_array($normalized, $inactiveKeys, true)) {
                $merged[$normalized] = (string) $name;
            }
        }

        $dbBrands = static::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->pluck('name')
            ->all();

        foreach ($dbBrands as $name) {
            $trimmed = trim((string) $name);
            if ($trimmed !== '') {
                $merged[mb_strtolower($trimmed)] = $trimmed;
            }
        }

        $options = array_combine($merged, $merged) ?: [];
        ksort($options, SORT_NATURAL | SORT_FLAG_CASE);

        return $options;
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

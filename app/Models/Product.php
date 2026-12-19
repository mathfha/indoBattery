<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasUuidRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasUuidRouteKey;

    public const CATEGORY_ACCESSORY = 'Barang & Aksesoris';

    public const CATEGORY_SERVICE = 'Jasa / Lainnya';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'uuid',
        'sku',
        'name',
        'brand',
        'category',
        'cost_price',
        'selling_price',
        'default_warranty_months',
        'stock',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cost_price' => 'integer',
            'selling_price' => 'integer',
            'default_warranty_months' => 'integer',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product): void {
            if (empty($product->uuid)) {
                $product->uuid = (string) Str::uuid();
            }

            if (! static::isBatteryCategory($product->category) && $product->default_warranty_months === null) {
                $product->default_warranty_months = 0;
            }
        });

        static::saving(function (Product $product): void {
            if (filled($product->brand) && ((int) $product->cost_price <= 0 || (int) $product->selling_price <= 0)) {
                $pricing = Brand::pricingForBrand((string) $product->brand);
                if ((int) $product->cost_price <= 0 && $pricing['cost_price'] > 0) {
                    $product->cost_price = $pricing['cost_price'];
                }
                if ((int) $product->selling_price <= 0 && $pricing['selling_price'] > 0) {
                    $product->selling_price = $pricing['selling_price'];
                }
            }
        });
    }

    /**
     * @return list<string>
     */
    public static function batteryCategories(): array
    {
        $configured = collect(config('indobattery.categories', []))
            ->pluck('name')
            ->filter(static fn (mixed $name): bool => is_string($name) && trim($name) !== '')
            ->values()
            ->all();

        return $configured !== []
            ? $configured
            : ['Aki mobil', 'Aki motor', 'Aki industri'];
    }

    /**
     * @return array<string, string>
     */
    public static function categoryOptions(): array
    {
        $options = [];

        foreach (static::batteryCategories() as $category) {
            $options[$category] = $category;
        }

        $options[self::CATEGORY_ACCESSORY] = self::CATEGORY_ACCESSORY;
        $options[self::CATEGORY_SERVICE] = self::CATEGORY_SERVICE;

        return $options;
    }

    public static function isBatteryCategory(?string $category): bool
    {
        if (! is_string($category) || trim($category) === '') {
            return true;
        }

        return in_array($category, static::batteryCategories(), true);
    }

    /**
     * @return array<int, string>
     */
    public static function activeOptionsForSelect(): array
    {
        return static::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->sortBy(static fn (Product $p): array => [
                static::isBatteryCategory($p->category) ? 0 : 1,
                mb_strtolower($p->name),
            ])
            ->mapWithKeys(static function (Product $p): array {
                $tag = static::isBatteryCategory($p->category) ? '' : " [{$p->category}]";

                return [
                    $p->id => "{$p->name}{$tag} (Rp ".number_format($p->selling_price, 0, ',', '.').')',
                ];
            })
            ->all();
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function warranties(): HasMany
    {
        return $this->hasMany(Warranty::class);
    }
}

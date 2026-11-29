<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasUuidRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasUuidRouteKey;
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
                $product->uuid = (string) \Illuminate\Support\Str::uuid();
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

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function warranties(): HasMany
    {
        return $this->hasMany(Warranty::class);
    }
}

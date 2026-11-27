<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class StockMovement extends Model
{
    public const TYPE_IN = 'in';

    public const TYPE_OUT = 'out';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'product_id',
        'warranty_id',
        'type',
        'qty',
        'notes',
        'moved_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'moved_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (StockMovement $movement): void {
            DB::transaction(function () use ($movement): void {
                if ($movement->type === self::TYPE_IN) {
                    Product::query()->whereKey($movement->product_id)->increment('stock', $movement->qty);
                } else {
                    Product::query()->whereKey($movement->product_id)->decrement('stock', $movement->qty);
                }
            });
        });

        static::deleted(function (StockMovement $movement): void {
            DB::transaction(function () use ($movement): void {
                if ($movement->type === self::TYPE_IN) {
                    Product::query()->whereKey($movement->product_id)->decrement('stock', $movement->qty);
                } else {
                    Product::query()->whereKey($movement->product_id)->increment('stock', $movement->qty);
                }
            });
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function warranty(): BelongsTo
    {
        return $this->belongsTo(Warranty::class);
    }
}

<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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

    public function save(array $options = []): bool
    {
        return DB::transaction(fn (): bool => parent::save($options));
    }

    public function delete(): ?bool
    {
        return DB::transaction(fn (): ?bool => parent::delete());
    }

    protected static function booted(): void
    {
        static::creating(function (StockMovement $movement): void {
            if ($movement->type !== self::TYPE_IN) {
                $product = Product::query()->lockForUpdate()->find($movement->product_id);
                if ($product !== null && $product->stock < $movement->qty) {
                    throw ValidationException::withMessages([
                        'qty' => "Stok tidak cukup. Tersedia: {$product->stock}, dibutuhkan: {$movement->qty}.",
                    ]);
                }
            }
        });

        static::created(function (StockMovement $movement): void {
            DB::transaction(function () use ($movement): void {
                $product = Product::query()->lockForUpdate()->find($movement->product_id);
                if ($product === null) {
                    return;
                }

                if ($movement->type === self::TYPE_IN) {
                    $product->increment('stock', $movement->qty);
                } else {
                    if ($product->stock < $movement->qty) {
                        throw ValidationException::withMessages([
                            'qty' => "Stok tidak cukup. Tersedia: {$product->stock}, dibutuhkan: {$movement->qty}.",
                        ]);
                    }
                    $product->decrement('stock', $movement->qty);
                }
            });
        });

        static::deleted(function (StockMovement $movement): void {
            DB::transaction(function () use ($movement): void {
                $product = Product::query()->lockForUpdate()->find($movement->product_id);
                if ($product === null) {
                    return;
                }

                if ($movement->type === self::TYPE_IN) {
                    $product->decrement('stock', $movement->qty);
                } else {
                    $product->increment('stock', $movement->qty);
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

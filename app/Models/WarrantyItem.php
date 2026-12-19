<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WarrantyItem extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'warranty_id',
        'product_id',
        'product_name',
        'brand',
        'qty',
        'cost_price',
        'unit_price',
        'discount',
        'total_amount',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'warranty_id' => 'integer',
            'product_id' => 'integer',
            'qty' => 'integer',
            'cost_price' => 'integer',
            'unit_price' => 'integer',
            'discount' => 'integer',
            'total_amount' => 'integer',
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
        static::saving(function (WarrantyItem $item): void {
            if ($item->product_id === null) {
                throw ValidationException::withMessages([
                    'product_id' => 'Wajib memilih barang dari Daftar Aki & Barang.',
                ]);
            }

            $product = Product::query()->find($item->product_id);
            if ($product === null) {
                throw ValidationException::withMessages([
                    'product_id' => 'Barang yang dipilih tidak ditemukan di Daftar Aki & Barang.',
                ]);
            }

            $item->product_name = $product->name;
            $item->brand = $product->brand;

            if (! $item->exists || $item->isDirty('product_id') || (int) $item->getOriginal('cost_price') <= 0) {
                $item->cost_price = max(0, (int) $product->cost_price);
            } else {
                $item->cost_price = max(0, (int) $item->getOriginal('cost_price'));
            }

            if ((int) ($item->unit_price ?? 0) <= 0) {
                $item->unit_price = $product->selling_price;
            }

            $qty = max(1, (int) ($item->qty ?? 1));
            $unitPrice = max(0, (int) ($item->unit_price ?? 0));
            $discount = max(0, (int) ($item->discount ?? 0));
            $subtotal = $qty * $unitPrice;

            if ($discount > $subtotal) {
                throw ValidationException::withMessages([
                    'discount' => 'Potongan barang tambahan tidak boleh melebihi subtotal harga.',
                ]);
            }

            $item->qty = $qty;
            $item->unit_price = $unitPrice;
            $item->discount = $discount;
            $item->total_amount = max(0, $subtotal - $discount);
        });

        static::saved(function (WarrantyItem $item): void {
            $item->warranty?->syncTotalAmount();
        });

        static::deleted(function (WarrantyItem $item): void {
            $item->warranty?->syncTotalAmount();
        });
    }

    public function warranty(): BelongsTo
    {
        return $this->belongsTo(Warranty::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}

<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Warranty extends Model
{
    use SoftDeletes {
        restore as protected performSoftRestore;
    }

    public function save(array $options = []): bool
    {
        return DB::transaction(fn (): bool => parent::save($options));
    }

    public function delete(): ?bool
    {
        return DB::transaction(fn (): ?bool => parent::delete());
    }

    public function restore(): bool
    {
        return (bool) DB::transaction(fn (): mixed => $this->performSoftRestore());
    }

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'normalized_code',
        'customer_name',
        'phone',
        'customer_address',
        'vehicle',
        'license_plate',
        'mileage',
        'product_id',
        'product_name',
        'brand',
        'qty',
        'cost_price',
        'unit_price',
        'discount',
        'total_amount',
        'warranty_months',
        'purchase_date',
        'expiry_date',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'product_id' => 'integer',
            'qty' => 'integer',
            'cost_price' => 'integer',
            'unit_price' => 'integer',
            'discount' => 'integer',
            'total_amount' => 'integer',
            'warranty_months' => 'integer',
            'purchase_date' => 'date',
            'expiry_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Warranty $warranty): void {
            if ($warranty->exists && $warranty->isDirty('code')) {
                $warranty->code = (string) $warranty->getOriginal('code');
            }

            if (trim((string) $warranty->code) === '') {
                $warranty->code = static::generateUniqueCode();
            }

            $warranty->code = strtoupper(trim((string) $warranty->code));
            $warranty->normalized_code = static::normalizeCode($warranty->code);

            if (filled($warranty->license_plate)) {
                $warranty->license_plate = strtoupper(trim((string) $warranty->license_plate));
            }

            if ($warranty->product_id !== null) {
                $product = Product::query()->find($warranty->product_id);
                if ($product !== null) {
                    if (trim((string) $warranty->product_name) === '') {
                        $warranty->product_name = $product->name;
                    }
                    if (trim((string) $warranty->brand) === '') {
                        $warranty->brand = $product->brand;
                    }

                    if ($warranty->isDirty('product_id') || (int) ($warranty->cost_price ?? 0) <= 0) {
                        $warranty->cost_price = $product->cost_price;
                    }

                    // For non-admin: enforce product selling_price
                    $user = auth()->user();
                    if ($user instanceof User && ! $user->isAdmin()) {
                        $warranty->unit_price = $product->selling_price;
                    } elseif ((int) ($warranty->unit_price ?? 0) <= 0) {
                        $warranty->unit_price = $product->selling_price;
                    }
                }
            } elseif (filled($warranty->brand)) {
                $pricing = Brand::pricingForBrand((string) $warranty->brand);
                if ((int) ($warranty->cost_price ?? 0) <= 0 && $pricing['cost_price'] > 0) {
                    $warranty->cost_price = $pricing['cost_price'];
                }
                $user = auth()->user();
                if ($user instanceof User && ! $user->isAdmin() && $pricing['selling_price'] > 0) {
                    $warranty->unit_price = $pricing['selling_price'];
                } elseif ((int) ($warranty->unit_price ?? 0) <= 0 && $pricing['selling_price'] > 0) {
                    $warranty->unit_price = $pricing['selling_price'];
                }
            }

            $qty = max(1, (int) ($warranty->qty ?? 1));
            $unitPrice = max(0, (int) ($warranty->unit_price ?? 0));
            $discount = max(0, (int) ($warranty->discount ?? 0));
            $subtotal = $qty * $unitPrice;

            if ($discount > $subtotal) {
                throw ValidationException::withMessages([
                    'discount' => 'Potongan tidak boleh melebihi subtotal harga.',
                ]);
            }

            $warranty->qty = $qty;
            $warranty->unit_price = $unitPrice;
            $warranty->discount = $discount;
            $warranty->total_amount = max(0, $subtotal - $discount);
            $warranty->warranty_months = (int) ($warranty->warranty_months ?? 12);
        });

        static::created(function (Warranty $warranty): void {
            $warranty->syncStockMovement();
        });

        static::updated(function (Warranty $warranty): void {
            if ($warranty->wasChanged(['product_id', 'qty'])) {
                $warranty->syncStockMovement();
            }
        });

        static::deleting(function (Warranty $warranty): void {
            DB::transaction(function () use ($warranty): void {
                $movements = StockMovement::query()
                    ->where('warranty_id', $warranty->id)
                    ->get();

                foreach ($movements as $movement) {
                    Product::query()->lockForUpdate()->find($movement->product_id);
                    $movement->delete();
                }
            });
        });

        static::restored(function (Warranty $warranty): void {
            $warranty->syncStockMovement();
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function syncStockMovement(): void
    {
        DB::transaction(function (): void {
            StockMovement::query()
                ->where('warranty_id', $this->id)
                ->get()
                ->each
                ->delete();

            if ($this->product_id === null) {
                return;
            }

            $qty = max(1, $this->qty);
            $product = Product::query()->lockForUpdate()->find($this->product_id);

            if ($product === null) {
                return;
            }

            if ($product->stock < $qty) {
                throw ValidationException::withMessages([
                    'qty' => "Stok tidak cukup. Tersedia: {$product->stock}, dibutuhkan: {$qty}.",
                ]);
            }

            StockMovement::query()->create([
                'product_id' => $this->product_id,
                'warranty_id' => $this->id,
                'type' => StockMovement::TYPE_OUT,
                'qty' => $qty,
                'notes' => "Penjualan Invoice {$this->code}",
                'moved_at' => now(),
            ]);
        });
    }

    public static function normalizeCode(string $code): string
    {
        return strtoupper(preg_replace('/[\s-]+/', '', $code) ?? '');
    }

    public static function generateUniqueCode(): string
    {
        do {
            $part1 = strtoupper(Str::random(4));
            $part2 = strtoupper(Str::random(4));
            $code = "IB-{$part1}-{$part2}";
            $normalized = static::normalizeCode($code);
        } while (Schema::hasTable('warranties') && static::withTrashed()->where('normalized_code', $normalized)->exists());

        return $code;
    }

    public static function findByCode(string $rawCode): ?self
    {
        if (! Schema::hasTable('warranties')) {
            return null;
        }

        $normalized = static::normalizeCode($rawCode);
        if ($normalized === '') {
            return null;
        }

        return static::query()->where('normalized_code', $normalized)->first();
    }

    public function isActive(): bool
    {
        return $this->expiry_date !== null && ! $this->expiry_date->copy()->endOfDay()->isPast();
    }

    public function statusLabel(): string
    {
        return $this->isActive() ? 'Aktif' : 'Habis';
    }

    public function maskedCustomerName(): string
    {
        $parts = preg_split('/\s+/', trim($this->customer_name)) ?: [];
        if ($parts === []) {
            return '-';
        }

        return collect($parts)
            ->map(static function (string $part, int $index): string {
                $len = mb_strlen($part);
                if ($len <= 2) {
                    return mb_substr($part, 0, 1).'*';
                }

                if ($index === 0) {
                    return $part;
                }

                return mb_substr($part, 0, 1).str_repeat('*', min(3, $len - 1));
            })
            ->implode(' ');
    }

    public function pdfUrl(): string
    {
        return URL::temporarySignedRoute(
            'warranty.pdf',
            now()->addMinutes(10),
            ['code' => $this->code],
        );
    }

    public function normalizedWhatsappPhone(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone) ?? '';
        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (! str_starts_with($digits, '62')) {
            return '62'.$digits;
        }

        return $digits;
    }

    public function whatsappMessageTemplate(bool $includePdfLink = false): string
    {
        $purchaseDate = $this->purchase_date?->translatedFormat('d M Y') ?? '-';
        $expiryDate = $this->expiry_date?->translatedFormat('d M Y') ?? '-';
        $vehicleLine = filled($this->vehicle) ? "\n- Kendaraan: {$this->vehicle}" : '';

        $lines = [
            "Halo Bapak/Ibu *{$this->customer_name}*,",
            'Terima kasih telah berbelanja di *INDOBATTERY Banjarmasin*.',
            '',
            'Berikut detail garansi resmi aki Anda:',
            "- Kode Garansi: *{$this->code}*",
            "- Produk: {$this->product_name} ({$this->brand}){$vehicleLine}",
            "- Tanggal Beli: {$purchaseDate}",
            "- Berlaku Sampai: *{$expiryDate}*",
        ];

        if ($includePdfLink) {
            $lines[] = '';
            $lines[] = 'Download Struk Garansi PDF:';
            $lines[] = $this->pdfUrl();
        }

        $lines[] = '';
        $lines[] = 'Cek Status Garansi Online:';
        $lines[] = route('warranty');
        $lines[] = '';
        $lines[] = 'Simpan pesan + struk PDF ini sebagai bukti garansi resmi Anda.';

        return implode("\n", $lines);
    }

    public function whatsappReceiptUrl(): string
    {
        $phone = $this->normalizedWhatsappPhone();
        $query = '?text='.rawurlencode($this->whatsappMessageTemplate(true));

        return $phone !== null
            ? "https://wa.me/{$phone}{$query}"
            : "https://wa.me/{$query}";
    }
}

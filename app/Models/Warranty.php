<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasUuidRouteKey;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Warranty extends Model
{
    use HasUuidRouteKey;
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
        'uuid',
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
        static::creating(function (Warranty $warranty): void {
            if (empty($warranty->uuid)) {
                $warranty->uuid = (string) Str::uuid();
            }
        });

        static::saving(function (Warranty $warranty): void {
            if ($warranty->exists && $warranty->isDirty('code')) {
                $warranty->code = (string) $warranty->getOriginal('code');
            }

            if (trim((string) $warranty->code) === '') {
                $warranty->code = static::generateUniqueCode(
                    $warranty->purchase_date,
                    $warranty->expiry_date,
                    $warranty->license_plate,
                    $warranty->exists ? $warranty->getKey() : null,
                );
            }

            $warranty->code = strtoupper(trim((string) $warranty->code));
            $warranty->normalized_code = static::normalizeCode($warranty->code);

            if (filled($warranty->license_plate)) {
                $warranty->license_plate = strtoupper(trim((string) $warranty->license_plate));
            }

            $user = auth()->user();

            if ($user instanceof User && ! $user->isAdmin() && $warranty->product_id === null) {
                throw ValidationException::withMessages([
                    'product_id' => 'Teknisi wajib memilih barang dari Daftar Aki & Barang.',
                ]);
            }

            if ($warranty->product_id !== null) {
                $product = Product::query()->find($warranty->product_id);
                if ($product !== null) {
                    if ($user instanceof User && ! $user->isAdmin()) {
                        $warranty->product_name = $product->name;
                        $warranty->brand = $product->brand;
                    } else {
                        if (trim((string) $warranty->product_name) === '') {
                            $warranty->product_name = $product->name;
                        }
                        if (trim((string) $warranty->brand) === '') {
                            $warranty->brand = $product->brand;
                        }
                    }

                    if ((int) ($warranty->unit_price ?? 0) <= 0) {
                        $warranty->unit_price = $product->selling_price;
                    }

                    if ($warranty->isDirty('product_id') || (int) ($warranty->cost_price ?? 0) <= 0) {
                        $warranty->cost_price = $product->cost_price;
                    }
                }
            } elseif (filled($warranty->brand)) {
                $pricing = Brand::pricingForBrand((string) $warranty->brand);
                if ((int) ($warranty->cost_price ?? 0) <= 0 && $pricing['cost_price'] > 0) {
                    $warranty->cost_price = $pricing['cost_price'];
                }
                if ((int) ($warranty->unit_price ?? 0) <= 0 && $pricing['selling_price'] > 0) {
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
            $additionalTotal = ($warranty->exists && Schema::hasTable('warranty_items'))
                ? (int) $warranty->items()->sum('total_amount')
                : 0;
            $warranty->total_amount = max(0, $subtotal - $discount) + $additionalTotal;
            $warranty->warranty_months = (int) ($warranty->warranty_months ?? 12);
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(WarrantyItem::class);
    }

    public function mainItemTotalAmount(): int
    {
        return max(0, (max(1, (int) $this->qty) * max(0, (int) $this->unit_price)) - max(0, (int) $this->discount));
    }

    public function additionalItemsTotalAmount(): int
    {
        if (! Schema::hasTable('warranty_items')) {
            return 0;
        }

        if ($this->relationLoaded('items')) {
            return (int) $this->items->sum('total_amount');
        }

        return (int) $this->items()->sum('total_amount');
    }

    public function syncTotalAmount(): void
    {
        if (! $this->exists) {
            return;
        }

        $total = $this->mainItemTotalAmount() + (int) $this->items()->sum('total_amount');
        static::query()->whereKey($this->getKey())->update(['total_amount' => $total]);
        $this->total_amount = $total;
    }

    public function totalQty(): int
    {
        $extraQty = $this->relationLoaded('items')
            ? (int) $this->items->sum('qty')
            : (Schema::hasTable('warranty_items') ? (int) $this->items()->sum('qty') : 0);

        return max(1, (int) $this->qty) + $extraQty;
    }

    public function totalProfit(): int
    {
        $mainProfit = ((int) $this->unit_price - (int) $this->cost_price) * max(1, (int) $this->qty);
        $items = $this->relationLoaded('items')
            ? $this->items
            : (Schema::hasTable('warranty_items') ? $this->items()->get() : collect());

        $extraProfit = (int) $items->sum(
            static fn (WarrantyItem $item): int => ((int) $item->unit_price - (int) $item->cost_price) * max(1, (int) $item->qty),
        );

        return $mainProfit + $extraProfit;
    }

    public static function normalizeCode(string $code): string
    {
        return strtoupper(preg_replace('/[\s-]+/', '', $code) ?? '');
    }

    public static function encodeCompactDate(CarbonInterface|string|null $date = null, ?CarbonInterface $fallback = null): string
    {
        $resolvedFallback = $fallback ?? today();

        if ($date instanceof CarbonInterface) {
            $carbon = $date;
        } elseif (is_string($date) && trim($date) !== '') {
            try {
                $carbon = Carbon::parse($date);
            } catch (\Throwable) {
                $carbon = $resolvedFallback;
            }
        } else {
            $carbon = $resolvedFallback;
        }

        $yearOffset = $carbon->year - 2020;
        $yearCode = ($yearOffset >= 0 && $yearOffset <= 35)
            ? strtoupper(base_convert((string) $yearOffset, 10, 36))
            : $carbon->format('y');
        $monthCode = strtoupper(base_convert((string) $carbon->month, 10, 36));
        $dayCode = strtoupper(base_convert((string) $carbon->day, 10, 36));

        return "{$yearCode}{$monthCode}{$dayCode}";
    }

    public static function generateUniqueCode(
        CarbonInterface|string|null $purchaseDate = null,
        CarbonInterface|string|null $expiryDate = null,
        ?string $licensePlate = null,
        ?int $ignoreId = null,
    ): string {
        $start = static::encodeCompactDate($purchaseDate, today());
        $end = static::encodeCompactDate($expiryDate, today()->addMonths(12));
        $cleanPlate = substr(strtoupper(preg_replace('/[^A-Za-z0-9]+/', '', (string) $licensePlate) ?? ''), 0, 10);

        $attempt = 1;
        do {
            if ($cleanPlate !== '') {
                $suffix = $attempt === 1 ? '' : "-{$attempt}";
                $code = "IB-{$start}{$end}-{$cleanPlate}{$suffix}";
            } else {
                $random = strtoupper(Str::random(4));
                $code = "IB-{$start}{$end}-{$random}";
            }

            $normalized = static::normalizeCode($code);
            $attempt++;
        } while (
            Schema::hasTable('warranties')
            && static::withTrashed()
                ->where('normalized_code', $normalized)
                ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
                ->exists()
        );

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
            $this->isActive()
                ? '- Status Garansi: *Aktif*'
                : '- Status Garansi: *Sudah Tidak Berlaku*',
        ];

        if ($includePdfLink) {
            $lines[] = '';
            $lines[] = 'Download Struk Garansi PDF:';
            $lines[] = $this->pdfUrl();
        }

        $lines[] = '';
        $lines[] = 'Cek Status Garansi Online (kode otomatis terisi):';
        $lines[] = route('warranty', ['code' => $this->code]);
        $lines[] = '';
        $lines[] = 'Atau salin kode garansi di atas lalu tempel di halaman Cek Garansi.';
        $lines[] = '';
        $lines[] = 'Kunjungi website resmi kami: https://indobattery.id/';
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

    public function whatsappWarrantyUrl(): string
    {
        $phone = $this->normalizedWhatsappPhone();
        $query = '?text='.rawurlencode($this->whatsappMessageTemplate(false));

        return $phone !== null
            ? "https://wa.me/{$phone}{$query}"
            : "https://wa.me/{$query}";
    }
}

<?php

declare(strict_types=1);

namespace App\Filament\Resources\Warranties\Schemas;

use App\Models\Brand;
use App\Models\Product;
use App\Models\Warranty;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class WarrantyForm
{
    public static function configure(Schema $schema): Schema
    {
        $recalculateTotal = static function (Get $get, Set $set): void {
            $qty = max(1, (int) $get('qty'));
            $price = max(0, (int) $get('unit_price'));
            $discount = max(0, (int) $get('discount'));
            $set('total_amount', max(0, ($qty * $price) - $discount));
        };

        $recalculateExpiry = static function (Get $get, Set $set): void {
            $purchase = $get('purchase_date');
            $months = (int) ($get('warranty_months') ?? 12);
            if ($purchase && $months > 0) {
                $set('expiry_date', Carbon::parse($purchase)->addMonths($months)->toDateString());
            }
        };

        return $schema
            ->components([
                Section::make('Data Pembeli & Kendaraan')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('customer_name')
                            ->label('Nama Pembeli')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->label('No. HP / WhatsApp')
                            ->tel()
                            ->placeholder('08...')
                            ->maxLength(40),
                        TextInput::make('license_plate')
                            ->label('No. Polisi')
                            ->placeholder('DA 1234 XX')
                            ->maxLength(40),
                        TextInput::make('vehicle')
                            ->label('Merk Kendaraan')
                            ->placeholder('Contoh: Toyota Avanza / Honda Vario')
                            ->maxLength(255),
                    ]),

                Section::make('Detail Barang & Harga (Invoice)')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('product_id')
                            ->label('Pilih Barang (Otomatis Isi Harga)')
                            ->options(static fn (): array => Product::query()
                                ->where('is_active', true)
                                ->orderBy('name')
                                ->get()
                                ->mapWithKeys(static fn (Product $p): array => [
                                    $p->id => "{$p->name} — Rp ".number_format($p->selling_price, 0, ',', '.'),
                                ])
                                ->all())
                            ->searchable()
                            ->required(static fn (): bool => ! (auth()->user()?->isAdmin() ?? false))
                            ->live()
                            ->afterStateUpdated(static function ($state, Get $get, Set $set) use ($recalculateTotal, $recalculateExpiry): void {
                                if (! $state) {
                                    return;
                                }

                                $product = Product::query()->find($state);
                                if ($product === null) {
                                    return;
                                }

                                $set('product_name', $product->name);
                                $set('brand', $product->brand);
                                if (auth()->user()?->isAdmin()) {
                                    $set('cost_price', $product->cost_price);
                                }
                                $set('unit_price', $product->selling_price);
                                $set('warranty_months', $product->default_warranty_months);
                                $recalculateTotal($get, $set);
                                $recalculateExpiry($get, $set);
                            })
                            ->helperText('Pilih aki dari Daftar Aki agar harga terisi otomatis saat disimpan.')
                            ->columnSpanFull(),
                        TextInput::make('product_name')
                            ->label('Nama Barang / Tipe Aki')
                            ->placeholder('Otomatis terisi saat pilih barang di atas')
                            ->disabled(static fn (): bool => ! (auth()->user()?->isAdmin() ?? false))
                            ->dehydrated()
                            ->required()
                            ->maxLength(255),
                        Select::make('brand')
                            ->label('Merek Aki')
                            ->options(static fn (): array => Brand::optionsForSelect())
                            ->searchable()
                            ->disabled(static fn (): bool => ! (auth()->user()?->isAdmin() ?? false))
                            ->dehydrated()
                            ->required()
                            ->live()
                            ->afterStateUpdated(static function ($state, Get $get, Set $set) use ($recalculateTotal): void {
                                if (! $state || $get('product_id')) {
                                    return;
                                }

                                $pricing = Brand::pricingForBrand((string) $state);
                                if ($pricing['cost_price'] > 0 && (int) $get('cost_price') <= 0 && auth()->user()?->isAdmin()) {
                                    $set('cost_price', $pricing['cost_price']);
                                }
                                if ($pricing['selling_price'] > 0 && (int) $get('unit_price') <= 0) {
                                    $set('unit_price', $pricing['selling_price']);
                                    $recalculateTotal($get, $set);
                                }
                            }),
                        TextInput::make('qty')
                            ->label('QTY')
                            ->numeric()
                            ->inputMode('numeric')
                            ->minValue(1)
                            ->default(1)
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated($recalculateTotal),
                        ...((auth()->user()?->isAdmin() ?? false) ? [
                            TextInput::make('cost_price')
                                ->label('Harga Modal (Rp)')
                                ->numeric()
                                ->inputMode('numeric')
                                ->minValue(0)
                                ->default(0)
                                ->prefix('Rp'),
                        ] : []),
                        TextInput::make('unit_price')
                            ->label('Harga Satuan (Rp)')
                            ->numeric()
                            ->inputMode('numeric')
                            ->minValue(0)
                            ->default(0)
                            ->prefix('Rp')
                            ->disabled(static fn (): bool => ! (auth()->user()?->isAdmin() ?? false))
                            ->dehydrated()
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated($recalculateTotal),
                        TextInput::make('discount')
                            ->label('Potongan / Tukar Tambah (Opsional)')
                            ->numeric()
                            ->inputMode('numeric')
                            ->minValue(0)
                            ->maxValue(static fn (Get $get): int => max(0, max(1, (int) $get('qty')) * max(0, (int) $get('unit_price'))))
                            ->default(0)
                            ->placeholder('0')
                            ->nullable()
                            ->dehydrateStateUsing(static fn ($state): int => max(0, (int) ($state ?? 0)))
                            ->prefix('Rp')
                            ->live(onBlur: true)
                            ->afterStateUpdated($recalculateTotal),
                        TextInput::make('total_amount')
                            ->label('Total (Rp)')
                            ->numeric()
                            ->inputMode('numeric')
                            ->prefix('Rp')
                            ->default(0)
                            ->readOnly()
                            ->columnSpanFull(),
                        Textarea::make('notes')
                            ->label('Catatan Teknisi')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),

                Section::make('Garansi Resmi')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('code')
                            ->label('Kode Garansi')
                            ->default(static fn (): string => Warranty::generateUniqueCode())
                            ->disabled()
                            ->dehydrated()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(32)
                            ->helperText('Otomatis dibuat sistem dan terkunci.')
                            ->extraInputAttributes(['style' => 'font-family: ui-monospace, monospace; text-transform: uppercase;']),
                        Select::make('warranty_months')
                            ->label('Pilihan Garansi')
                            ->options([
                                12 => 'Aki Kering — Garansi 1 Tahun (12 bulan)',
                                6 => 'Aki Basah — Garansi 6 Bulan',
                            ])
                            ->default(12)
                            ->required()
                            ->live()
                            ->afterStateUpdated($recalculateExpiry),
                        DatePicker::make('purchase_date')
                            ->label('Tanggal Invoice / Beli')
                            ->default(today())
                            ->required()
                            ->live()
                            ->afterStateUpdated($recalculateExpiry),
                        DatePicker::make('expiry_date')
                            ->label('Berlaku Sampai')
                            ->default(today()->addMonths(12))
                            ->required(),
                    ]),
            ]);
    }
}

<?php

declare(strict_types=1);

namespace App\Filament\Resources\Warranties\Schemas;

use App\Filament\Support\MoneyTextInput;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Warranty;
use Carbon\Carbon;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class WarrantyForm
{
    /**
     * @var list<int>
     */
    public const DISCOUNT_PRESETS = [
        25000,
        50000,
        100000,
        150000,
        200000,
        300000,
    ];

    /**
     * Strip cost price field from Livewire form data for non-owner users.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function stripPriceFieldsForNonAdmin(array $data): array
    {
        if (! (auth()->user()?->isAdmin() ?? false)) {
            unset($data['cost_price']);

            if (isset($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $key => $item) {
                    if (is_array($item)) {
                        unset($data['items'][$key]['cost_price']);
                    }
                }
            }
        }

        return $data;
    }

    public static function configure(Schema $schema): Schema
    {
        $isAdmin = static fn (): bool => auth()->user()?->isAdmin() ?? false;
        $computeAdditionalItemsTotal = static function (mixed $items): int {
            if (! is_array($items)) {
                return 0;
            }

            $sum = 0;
            foreach ($items as $item) {
                if (! is_array($item)) {
                    continue;
                }

                $itemQty = max(1, (int) ($item['qty'] ?? 1));
                $itemPrice = MoneyTextInput::parse($item['unit_price'] ?? 0);
                $itemDiscount = MoneyTextInput::parse($item['discount'] ?? 0);
                $sum += max(0, ($itemQty * $itemPrice) - $itemDiscount);
            }

            return $sum;
        };

        $recalculateTotal = static function (Get $get, Set $set) use ($computeAdditionalItemsTotal): void {
            $qty = max(1, (int) $get('qty'));
            $price = MoneyTextInput::parse($get('unit_price'));
            $discount = MoneyTextInput::parse($get('discount'));
            $additionalTotal = $computeAdditionalItemsTotal($get('items'));

            if ($price <= 0 && $discount <= 0 && $additionalTotal <= 0) {
                $set('total_amount', null);

                return;
            }

            $total = max(0, ($qty * $price) - $discount) + $additionalTotal;
            $set('total_amount', number_format($total, 0, ',', '.'));
        };

        $recalculateItemRow = static function (Get $get, Set $set) use ($computeAdditionalItemsTotal): void {
            $itemQty = max(1, (int) $get('qty'));
            $itemPrice = MoneyTextInput::parse($get('unit_price'));
            $itemDiscount = MoneyTextInput::parse($get('discount'));
            $itemTotal = max(0, ($itemQty * $itemPrice) - $itemDiscount);

            $set('total_amount', $itemPrice > 0 || $itemDiscount > 0 ? number_format($itemTotal, 0, ',', '.') : null);

            $mainQty = max(1, (int) $get('../../qty'));
            $mainPrice = MoneyTextInput::parse($get('../../unit_price'));
            $mainDiscount = MoneyTextInput::parse($get('../../discount'));
            $additionalTotal = $computeAdditionalItemsTotal($get('../../items'));

            if ($mainPrice <= 0 && $mainDiscount <= 0 && $additionalTotal <= 0) {
                $set('../../total_amount', null);

                return;
            }

            $grandTotal = max(0, ($mainQty * $mainPrice) - $mainDiscount) + $additionalTotal;
            $set('../../total_amount', number_format($grandTotal, 0, ',', '.'));
        };

        $syncWarrantyCode = static function (Get $get, Set $set, ?Warranty $record = null): void {
            if ($record !== null) {
                return;
            }

            $set('code', Warranty::generateUniqueCode(
                $get('purchase_date'),
                $get('expiry_date'),
                $get('license_plate'),
            ));
        };

        $recalculateExpiry = static function (Get $get, Set $set, ?Warranty $record = null) use ($syncWarrantyCode): void {
            $purchase = $get('purchase_date');
            $months = (int) ($get('warranty_months') ?? 12);
            if ($purchase && $months > 0) {
                $set('expiry_date', Carbon::parse($purchase)->addMonths($months)->toDateString());
            }

            $syncWarrantyCode($get, $set, $record);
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
                            ->maxLength(40)
                            ->live(onBlur: true)
                            ->afterStateUpdated($syncWarrantyCode),
                        TextInput::make('vehicle')
                            ->label('Merk Kendaraan')
                            ->placeholder('Contoh: Toyota Avanza / Honda Vario')
                            ->maxLength(255),
                        TextInput::make('customer_address')
                            ->label('Alamat Pelanggan')
                            ->placeholder('Contoh: Jl. Ahmad Yani Km. 5, Banjarmasin')
                            ->maxLength(255)
                            ->columnSpanFull(),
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
                                    $p->id => "{$p->name} (Rp ".number_format($p->selling_price, 0, ',', '.').')',
                                ])
                                ->all())
                            ->searchable()
                            ->required(static fn (): bool => ! $isAdmin())
                            ->live()
                            ->afterStateUpdated(static function ($state, Get $get, Set $set, ?Warranty $record = null) use ($isAdmin, $recalculateTotal, $recalculateExpiry): void {
                                if (! $state) {
                                    return;
                                }

                                $product = Product::query()->find($state);
                                if ($product === null) {
                                    return;
                                }

                                $set('product_name', $product->name);
                                $set('brand', $product->brand);
                                if ($isAdmin()) {
                                    $set('cost_price', MoneyTextInput::format($product->cost_price));
                                }
                                $set('unit_price', MoneyTextInput::format($product->selling_price));
                                $recalculateTotal($get, $set);
                                $set('warranty_months', $product->default_warranty_months);
                                $recalculateExpiry($get, $set, $record);
                            })
                            ->helperText('Pilih aki dari Daftar Aki agar harga satuan terisi otomatis (tetap bisa diubah manual).')
                            ->columnSpanFull(),
                        TextInput::make('product_name')
                            ->label('Nama Barang / Tipe Aki')
                            ->placeholder('Otomatis terisi saat pilih barang di atas')
                            ->disabled(static fn (): bool => ! $isAdmin())
                            ->dehydrated()
                            ->required()
                            ->maxLength(255),
                        Select::make('brand')
                            ->label('Merek Aki')
                            ->options(static fn (): array => Brand::optionsForSelect())
                            ->searchable()
                            ->disabled(static fn (): bool => ! $isAdmin())
                            ->dehydrated()
                            ->required()
                            ->live()
                            ->afterStateUpdated(static function ($state, Get $get, Set $set) use ($isAdmin, $recalculateTotal): void {
                                if (! $state || $get('product_id') || ! $isAdmin()) {
                                    return;
                                }

                                $pricing = Brand::pricingForBrand((string) $state);
                                if ($pricing['cost_price'] > 0 && MoneyTextInput::parse($get('cost_price')) <= 0) {
                                    $set('cost_price', MoneyTextInput::format($pricing['cost_price']));
                                }
                                if ($pricing['selling_price'] > 0 && MoneyTextInput::parse($get('unit_price')) <= 0) {
                                    $set('unit_price', MoneyTextInput::format($pricing['selling_price']));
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
                        ...($isAdmin() ? [
                            MoneyTextInput::make('cost_price', 'Harga Modal (Rp)')
                                ->placeholder('Contoh: 700.000'),
                        ] : []),
                        MoneyTextInput::make('unit_price', 'Harga Satuan (Rp)')
                            ->placeholder('Contoh: 850.000')
                            ->dehydrateStateUsing(static fn (mixed $state): int => MoneyTextInput::parse($state))
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated($recalculateTotal),
                        MoneyTextInput::make('discount', 'Potongan / Tukar Tambah (Opsional)')
                            ->maxValue(static fn (Get $get): int => max(0, max(1, (int) $get('qty')) * MoneyTextInput::parse($get('unit_price'))))
                            ->placeholder('Pilih nominal di bawah atau ketik manual')
                            ->nullable()
                            ->dehydrateStateUsing(static fn (mixed $state): int => MoneyTextInput::parse($state))
                            ->live(onBlur: true)
                            ->afterStateUpdated($recalculateTotal)
                            ->belowContent(
                                Schema::start(self::discountPresetActions($recalculateTotal))
                                    ->extraAttributes(['style' => 'gap: 0.375rem;'])
                            ),
                        MoneyTextInput::make('total_amount', 'Total (Rp)')
                            ->placeholder('Otomatis terhitung')
                            ->formatStateUsing(static function (mixed $state, Get $get): ?string {
                                if (blank($state)) {
                                    return null;
                                }

                                $amount = MoneyTextInput::parse($state);
                                if ($amount <= 0 && MoneyTextInput::parse($get('unit_price')) <= 0) {
                                    return null;
                                }

                                return number_format($amount, 0, ',', '.');
                            })
                            ->dehydrateStateUsing(static fn (mixed $state): int => MoneyTextInput::parse($state))
                            ->readOnly()
                            ->columnSpan(static fn (): int|string => $isAdmin() ? 'full' : 1),
                        Textarea::make('notes')
                            ->label('Catatan Teknisi')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),

                Section::make('Barang Tambahan (Opsional · Tanpa Garansi)')
                    ->description('Tambahkan barang lain (aki tambahan, terminal, air aki, jasa pasang, dll.) ke invoice yang sama. Garansi tetap hanya berlaku untuk aki utama di atas.')
                    ->columnSpanFull()
                    ->collapsible()
                    ->schema([
                        Repeater::make('items')
                            ->label('')
                            ->relationship('items')
                            ->defaultItems(0)
                            ->addActionLabel('+ Tambah Barang Lain')
                            ->reorderable(false)
                            ->columns(2)
                            ->live()
                            ->afterStateUpdated($recalculateTotal)
                            ->mutateRelationshipDataBeforeFillUsing(static fn (array $data): array => self::stripPriceFieldsForNonAdmin($data))
                            ->mutateRelationshipDataBeforeCreateUsing(static fn (array $data): array => self::stripPriceFieldsForNonAdmin($data))
                            ->mutateRelationshipDataBeforeSaveUsing(static fn (array $data): array => self::stripPriceFieldsForNonAdmin($data))
                            ->schema([
                                Select::make('product_id')
                                    ->label('Pilih dari Daftar Produk (Opsional)')
                                    ->options(static fn (): array => Product::query()
                                        ->where('is_active', true)
                                        ->orderBy('name')
                                        ->get()
                                        ->mapWithKeys(static fn (Product $p): array => [
                                            $p->id => "{$p->name} (Rp ".number_format($p->selling_price, 0, ',', '.').')',
                                        ])
                                        ->all())
                                    ->searchable()
                                    ->nullable()
                                    ->live()
                                    ->afterStateUpdated(static function ($state, Get $get, Set $set) use ($isAdmin, $recalculateItemRow): void {
                                        if (! $state) {
                                            return;
                                        }

                                        $product = Product::query()->find($state);
                                        if ($product === null) {
                                            return;
                                        }

                                        $set('product_name', $product->name);
                                        $set('brand', $product->brand);
                                        if ($isAdmin()) {
                                            $set('cost_price', MoneyTextInput::format($product->cost_price));
                                        }
                                        $set('unit_price', MoneyTextInput::format($product->selling_price));
                                        $recalculateItemRow($get, $set);
                                    })
                                    ->helperText('Kosongkan jika ingin mengetik nama barang/jasa secara manual.')
                                    ->columnSpanFull(),
                                TextInput::make('product_name')
                                    ->label('Nama Barang / Jasa')
                                    ->placeholder('Contoh: Terminal Aki / Air Aki / Jasa Pasang')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('brand')
                                    ->label('Merek (Opsional)')
                                    ->placeholder('Opsional')
                                    ->maxLength(100),
                                TextInput::make('qty')
                                    ->label('QTY')
                                    ->numeric()
                                    ->inputMode('numeric')
                                    ->minValue(1)
                                    ->default(1)
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated($recalculateItemRow),
                                ...($isAdmin() ? [
                                    MoneyTextInput::make('cost_price', 'Harga Modal (Rp)')
                                        ->placeholder('Opsional')
                                        ->nullable()
                                        ->dehydrateStateUsing(static fn (mixed $state): int => MoneyTextInput::parse($state)),
                                ] : []),
                                MoneyTextInput::make('unit_price', 'Harga Satuan (Rp)')
                                    ->placeholder('Contoh: 50.000')
                                    ->dehydrateStateUsing(static fn (mixed $state): int => MoneyTextInput::parse($state))
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated($recalculateItemRow),
                                MoneyTextInput::make('discount', 'Potongan (Opsional)')
                                    ->maxValue(static fn (Get $get): int => max(0, max(1, (int) $get('qty')) * MoneyTextInput::parse($get('unit_price'))))
                                    ->placeholder('0')
                                    ->nullable()
                                    ->dehydrateStateUsing(static fn (mixed $state): int => MoneyTextInput::parse($state))
                                    ->live(onBlur: true)
                                    ->afterStateUpdated($recalculateItemRow),
                                MoneyTextInput::make('total_amount', 'Subtotal (Rp)')
                                    ->placeholder('Otomatis terhitung')
                                    ->dehydrateStateUsing(static fn (mixed $state): int => MoneyTextInput::parse($state))
                                    ->readOnly()
                                    ->columnSpanFull(),
                            ]),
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
                            ->helperText('Otomatis: IB-[Beli][Akhir]-[Plat] dan terkunci.')
                            ->extraInputAttributes(['style' => 'font-family: ui-monospace, monospace; text-transform: uppercase;']),
                        Select::make('warranty_months')
                            ->label('Pilihan Garansi')
                            ->options([
                                12 => 'Aki Kering (Garansi 1 Tahun / 12 bulan)',
                                6 => 'Aki Basah (Garansi 6 Bulan)',
                                3 => 'Aki Motor (Garansi 3 Bulan)',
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
                            ->required()
                            ->live()
                            ->afterStateUpdated($syncWarrantyCode),
                    ]),
            ]);
    }

    /**
     * @return list<Action>
     */
    private static function discountPresetActions(Closure $recalculateTotal): array
    {
        $actions = [];

        foreach (self::DISCOUNT_PRESETS as $preset) {
            $actions[] = Action::make('discount_preset_'.$preset)
                ->label('Rp '.number_format($preset, 0, ',', '.'))
                ->badge()
                ->color(static fn (Get $get): string => MoneyTextInput::parse($get('discount')) === $preset ? 'primary' : 'gray')
                ->action(static function (Get $get, Set $set) use ($preset, $recalculateTotal): void {
                    if (MoneyTextInput::parse($get('discount')) === $preset) {
                        $set('discount', null);
                    } else {
                        $set('discount', MoneyTextInput::format($preset));
                    }

                    $recalculateTotal($get, $set);
                });
        }

        $actions[] = Action::make('discount_clear')
            ->label('Reset')
            ->badge()
            ->color('danger')
            ->visible(static fn (Get $get): bool => MoneyTextInput::parse($get('discount')) > 0)
            ->action(static function (Get $get, Set $set) use ($recalculateTotal): void {
                $set('discount', null);
                $recalculateTotal($get, $set);
            });

        return $actions;
    }
}

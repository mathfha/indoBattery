<?php

declare(strict_types=1);

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Brand;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        $categoryOptions = collect(config('indobattery.categories', []))
            ->pluck('name', 'name')
            ->all();

        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Barang / Tipe Aki')
                    ->placeholder('Contoh: GS Astra NS60 12V 45Ah')
                    ->required()
                    ->maxLength(255),
                Select::make('brand')
                    ->label('Merek (Otomatis Isi Harga Modal & Jual)')
                    ->options(static fn (): array => Brand::optionsForSelect())
                    ->searchable()
                    ->required()
                    ->live()
                    ->createOptionForm([
                        TextInput::make('name')
                            ->label('Nama Merek Baru')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('default_cost_price')
                            ->label('Harga Modal Default (Rp)')
                            ->numeric()
                            ->inputMode('numeric')
                            ->minValue(0)
                            ->default(0)
                            ->prefix('Rp')
                            ->required(),
                        TextInput::make('default_selling_price')
                            ->label('Harga Jual Default (Rp)')
                            ->numeric()
                            ->inputMode('numeric')
                            ->minValue(0)
                            ->default(0)
                            ->prefix('Rp')
                            ->required(),
                    ])
                    ->createOptionUsing(static function (array $data): string {
                        $brand = Brand::query()->updateOrCreate(
                            ['name' => trim((string) $data['name'])],
                            [
                                'default_cost_price' => (int) ($data['default_cost_price'] ?? 0),
                                'default_selling_price' => (int) ($data['default_selling_price'] ?? 0),
                                'is_active' => true,
                            ]
                        );

                        return $brand->name;
                    })
                    ->afterStateUpdated(static function ($state, Set $set): void {
                        if (! $state) {
                            return;
                        }

                        $pricing = Brand::pricingForBrand((string) $state);
                        if ($pricing['cost_price'] > 0) {
                            $set('cost_price', $pricing['cost_price']);
                        }
                        if ($pricing['selling_price'] > 0) {
                            $set('selling_price', $pricing['selling_price']);
                        }
                    }),
                Select::make('category')
                    ->label('Kategori')
                    ->options($categoryOptions ?: [
                        'Aki mobil' => 'Aki mobil',
                        'Aki motor' => 'Aki motor',
                        'Aki industri' => 'Aki industri',
                    ])
                    ->default('Aki mobil')
                    ->required(),
                TextInput::make('cost_price')
                    ->label('Harga Modal per Aki (Rp)')
                    ->numeric()
                    ->inputMode('numeric')
                    ->minValue(0)
                    ->default(0)
                    ->prefix('Rp')
                    ->required(),
                TextInput::make('selling_price')
                    ->label('Harga Jual per Aki (Rp)')
                    ->numeric()
                    ->inputMode('numeric')
                    ->minValue(0)
                    ->default(0)
                    ->prefix('Rp')
                    ->required(),
                TextInput::make('stock')
                    ->label('Stok Awal / Saat Ini')
                    ->numeric()
                    ->inputMode('numeric')
                    ->default(0)
                    ->required()
                    ->disabledOn('edit')
                    ->helperText('Untuk tambah/kurangi stok setelah dibuat, gunakan tombol + Masuk / - Keluar di tabel atau menu Stok Masuk & Keluar.'),
                Toggle::make('is_active')
                    ->label('Aktif Dijual')
                    ->default(true),
            ]);
    }
}

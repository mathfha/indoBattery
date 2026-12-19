<?php

declare(strict_types=1);

namespace App\Filament\Resources\Products\Schemas;

use App\Filament\Support\MoneyTextInput;
use App\Models\Brand;
use App\Models\Product;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category')
                    ->label('Kategori')
                    ->options(static fn (): array => Product::categoryOptions())
                    ->default('Aki mobil')
                    ->required()
                    ->live(),
                TextInput::make('name')
                    ->label('Nama Barang / Tipe Aki')
                    ->placeholder('Contoh: GS Astra NS60 12V 45Ah / Terminal Aki / Air Aki')
                    ->required()
                    ->maxLength(255),
                Select::make('brand')
                    ->label('Merek (Otomatis Isi Harga Modal & Jual)')
                    ->options(static fn (): array => Brand::optionsForSelect())
                    ->searchable()
                    ->nullable()
                    ->required(static fn (Get $get): bool => Product::isBatteryCategory((string) $get('category')))
                    ->helperText('Wajib diisi untuk aki; opsional untuk barang tambahan / jasa.')
                    ->live()
                    ->createOptionForm([
                        TextInput::make('name')
                            ->label('Nama Merek Baru')
                            ->required()
                            ->maxLength(255),
                        MoneyTextInput::make('default_cost_price', 'Harga Modal Default (Rp)')
                            ->placeholder('Contoh: 700.000')
                            ->required(),
                        MoneyTextInput::make('default_selling_price', 'Harga Jual Default (Rp)')
                            ->placeholder('Contoh: 850.000')
                            ->required(),
                    ])
                    ->createOptionUsing(static function (array $data): string {
                        $brand = Brand::query()->updateOrCreate(
                            ['name' => trim((string) $data['name'])],
                            [
                                'default_cost_price' => MoneyTextInput::parse($data['default_cost_price'] ?? 0),
                                'default_selling_price' => MoneyTextInput::parse($data['default_selling_price'] ?? 0),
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
                            $set('cost_price', MoneyTextInput::format($pricing['cost_price']));
                        }
                        if ($pricing['selling_price'] > 0) {
                            $set('selling_price', MoneyTextInput::format($pricing['selling_price']));
                        }
                    }),
                MoneyTextInput::make('cost_price', 'Harga Modal (Rp)')
                    ->placeholder('Contoh: 700.000')
                    ->required(),
                MoneyTextInput::make('selling_price', 'Harga Jual (Rp)')
                    ->placeholder('Contoh: 850.000')
                    ->required(),
            ]);
    }
}

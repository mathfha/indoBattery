<?php

declare(strict_types=1);

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        $brandOptions = collect(config('indobattery.brands', []))
            ->pluck('name', 'name')
            ->all();

        $categoryOptions = collect(config('indobattery.categories', []))
            ->pluck('name', 'name')
            ->all();

        return $schema
            ->components([
                TextInput::make('sku')
                    ->label('Kode / SKU (Opsional)')
                    ->placeholder('Contoh: NS60-GS')
                    ->unique(ignoreRecord: true)
                    ->maxLength(64),
                TextInput::make('name')
                    ->label('Nama Barang / Tipe Aki')
                    ->placeholder('Contoh: GS Astra NS60 12V 45Ah')
                    ->required()
                    ->maxLength(255),
                Select::make('brand')
                    ->label('Merek')
                    ->options($brandOptions)
                    ->searchable()
                    ->required(),
                Select::make('category')
                    ->label('Kategori')
                    ->options($categoryOptions ?: [
                        'Aki mobil' => 'Aki mobil',
                        'Aki motor' => 'Aki motor',
                        'Aki industri' => 'Aki industri',
                    ])
                    ->default('Aki mobil')
                    ->required(),
                TextInput::make('selling_price')
                    ->label('Harga Jual Satuan (Rp)')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->prefix('Rp')
                    ->required(),
                Select::make('default_warranty_months')
                    ->label('Garansi Bawaan')
                    ->options([
                        12 => 'Garansi 12 bulan',
                        6 => 'Garansi 6 bulan',
                        3 => 'Garansi 3 bulan',
                    ])
                    ->default(12)
                    ->required(),
                TextInput::make('stock')
                    ->label('Stok Awal / Saat Ini')
                    ->numeric()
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

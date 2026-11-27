<?php

declare(strict_types=1);

namespace App\Filament\Resources\Brands\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Merek Aki')
                    ->placeholder('Contoh: GS Astra, Yuasa, Bosch')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255)
                    ->columnSpanFull(),
                TextInput::make('default_cost_price')
                    ->label('Harga Modal Default per Aki (Rp)')
                    ->numeric()
                    ->inputMode('numeric')
                    ->minValue(0)
                    ->default(0)
                    ->prefix('Rp')
                    ->required()
                    ->helperText('Otomatis terisi saat menambah barang/aki baru dengan merek ini.'),
                TextInput::make('default_selling_price')
                    ->label('Harga Jual Default per Aki (Rp)')
                    ->numeric()
                    ->inputMode('numeric')
                    ->minValue(0)
                    ->default(0)
                    ->prefix('Rp')
                    ->required()
                    ->helperText('Otomatis terisi saat menambah barang/aki atau membuat invoice dengan merek ini.'),
                Toggle::make('is_active')
                    ->label('Merek Aktif')
                    ->default(true),
            ]);
    }
}

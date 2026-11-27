<?php

declare(strict_types=1);

namespace App\Filament\Resources\StockMovements\Schemas;

use App\Models\Product;
use App\Models\StockMovement;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StockMovementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')
                    ->label('Barang / Tipe Aki')
                    ->options(static fn (): array => Product::query()
                        ->orderBy('name')
                        ->get()
                        ->mapWithKeys(static fn (Product $p): array => [
                            $p->id => "{$p->name} (Stok: {$p->stock})",
                        ])
                        ->all())
                    ->searchable()
                    ->required(),
                Select::make('type')
                    ->label('Jenis Mutasi')
                    ->options([
                        StockMovement::TYPE_IN => 'Barang Masuk (+)',
                        StockMovement::TYPE_OUT => 'Barang Keluar (-)',
                    ])
                    ->default(StockMovement::TYPE_IN)
                    ->required(),
                TextInput::make('qty')
                    ->label('Jumlah')
                    ->numeric()
                    ->inputMode('numeric')
                    ->minValue(1)
                    ->default(1)
                    ->required(),
                DateTimePicker::make('moved_at')
                    ->label('Waktu')
                    ->default(now())
                    ->required(),
                TextInput::make('notes')
                    ->label('Catatan')
                    ->placeholder('Contoh: Stok masuk dari distributor')
                    ->maxLength(255)
                    ->columnSpanFull(),
            ]);
    }
}

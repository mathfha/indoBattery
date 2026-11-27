<?php

declare(strict_types=1);

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use App\Models\StockMovement;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('sku')
                    ->label('SKU')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('name')
                    ->label('Nama Barang')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('brand')
                    ->label('Merek')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('cost_price')
                    ->label('Harga Modal')
                    ->formatStateUsing(static fn (int $state): string => 'Rp '.number_format($state, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('selling_price')
                    ->label('Harga Jual')
                    ->formatStateUsing(static fn (int $state): string => 'Rp '.number_format($state, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('stock')
                    ->label('Stok')
                    ->badge()
                    ->color(static fn (int $state): string => match (true) {
                        $state <= 0 => 'danger',
                        $state <= 3 => 'warning',
                        default => 'success',
                    })
                    ->sortable(),
                TextColumn::make('default_warranty_months')
                    ->label('Garansi')
                    ->formatStateUsing(static fn (int $state): string => "{$state} bln"),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->recordActions([
                Action::make('stock_in')
                    ->label('+ Masuk')
                    ->icon('heroicon-o-plus-circle')
                    ->color('success')
                    ->schema([
                        TextInput::make('qty')
                            ->label('Jumlah Barang Masuk')
                            ->numeric()
                            ->minValue(1)
                            ->default(1)
                            ->required(),
                        TextInput::make('notes')
                            ->label('Catatan')
                            ->placeholder('Contoh: Stok masuk dari supplier')
                            ->maxLength(255),
                    ])
                    ->action(function (Product $record, array $data): void {
                        StockMovement::query()->create([
                            'product_id' => $record->id,
                            'type' => StockMovement::TYPE_IN,
                            'qty' => (int) $data['qty'],
                            'notes' => $data['notes'] ?: 'Barang masuk',
                            'moved_at' => now(),
                        ]);
                    }),
                Action::make('stock_out')
                    ->label('- Keluar')
                    ->icon('heroicon-o-minus-circle')
                    ->color('warning')
                    ->schema([
                        TextInput::make('qty')
                            ->label('Jumlah Barang Keluar')
                            ->numeric()
                            ->minValue(1)
                            ->default(1)
                            ->required(),
                        TextInput::make('notes')
                            ->label('Catatan')
                            ->placeholder('Contoh: Penyesuaian / rusak')
                            ->maxLength(255),
                    ])
                    ->action(function (Product $record, array $data): void {
                        StockMovement::query()->create([
                            'product_id' => $record->id,
                            'type' => StockMovement::TYPE_OUT,
                            'qty' => (int) $data['qty'],
                            'notes' => $data['notes'] ?: 'Barang keluar manual',
                            'moved_at' => now(),
                        ]);
                    }),
                EditAction::make()->label('Edit'),
                DeleteAction::make()->label('Hapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus terpilih'),
                ]),
            ]);
    }
}

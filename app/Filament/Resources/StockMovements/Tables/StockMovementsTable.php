<?php

declare(strict_types=1);

namespace App\Filament\Resources\StockMovements\Tables;

use App\Models\StockMovement;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StockMovementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('moved_at')
                    ->label('Waktu')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('product.name')
                    ->label('Barang / Aki')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Jenis')
                    ->formatStateUsing(static fn (string $state): string => $state === StockMovement::TYPE_IN ? 'Masuk (+)' : 'Keluar (-)')
                    ->badge()
                    ->color(static fn (string $state): string => $state === StockMovement::TYPE_IN ? 'success' : 'danger'),
                TextColumn::make('qty')
                    ->label('Jumlah')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('warranty.code')
                    ->label('Invoice')
                    ->fontFamily('mono')
                    ->placeholder('-'),
                TextColumn::make('notes')
                    ->label('Catatan')
                    ->placeholder('-')
                    ->searchable(),
            ])
            ->recordActions([
                DeleteAction::make()->label('Hapus & Kembalikan Stok')->button()->outlined()->size('sm'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus terpilih'),
                ]),
            ]);
    }
}

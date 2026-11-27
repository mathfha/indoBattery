<?php

declare(strict_types=1);

namespace App\Filament\Resources\Warranties\Tables;

use App\Filament\Resources\Invoices\InvoiceResource;
use App\Models\Warranty;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class WarrantiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('expiry_date', 'desc')
            ->columns([
                TextColumn::make('code')
                    ->label('Kode Garansi')
                    ->fontFamily('mono')
                    ->weight('bold')
                    ->copyable()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer_name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('license_plate')
                    ->label('No. Polisi')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('product_name')
                    ->label('Tipe Aki')
                    ->searchable(),
                TextColumn::make('purchase_date')
                    ->label('Tgl Beli')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('expiry_date')
                    ->label('Berlaku s/d')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('remaining')
                    ->label('Sisa Masa')
                    ->state(static function (Warranty $record): string {
                        if (! $record->isActive()) {
                            return 'Lewat '.abs((int) today()->diffInDays($record->expiry_date, false)).' hari';
                        }

                        $days = max(0, (int) today()->diffInDays($record->expiry_date, false));

                        return "{$days} hari lagi";
                    }),
                TextColumn::make('status')
                    ->label('Status')
                    ->state(static fn (Warranty $record): string => $record->statusLabel())
                    ->badge()
                    ->color(static fn (string $state): string => $state === 'Aktif' ? 'success' : 'danger'),
            ])
            ->filters([
                TernaryFilter::make('active_status')
                    ->label('Status Garansi')
                    ->placeholder('Semua')
                    ->trueLabel('Masih Aktif')
                    ->falseLabel('Sudah Habis')
                    ->queries(
                        true: static fn (Builder $query): Builder => $query->whereDate('expiry_date', '>=', today()),
                        false: static fn (Builder $query): Builder => $query->whereDate('expiry_date', '<', today()),
                    ),
            ])
            ->recordActions([
                Action::make('view_invoice')
                    ->label('Lihat Invoice')
                    ->icon('heroicon-o-document-text')
                    ->color('gray')
                    ->url(static fn (Warranty $record): string => InvoiceResource::getUrl('view', ['record' => $record])),
                EditAction::make()->label('Edit / Klaim'),
            ]);
    }
}

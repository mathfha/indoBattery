<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Filament\Resources\Invoices\InvoiceResource;
use App\Models\Warranty;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestInvoicesWidget extends TableWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Penjualan / Invoice Terbaru';

    public function table(Table $table): Table
    {
        return $table
            ->query(Warranty::query()->latest('id')->limit(5))
            ->paginated(false)
            ->columns([
                TextColumn::make('purchase_date')
                    ->label('Tanggal')
                    ->date('d M Y'),
                TextColumn::make('code')
                    ->label('Kode')
                    ->fontFamily('mono')
                    ->weight('bold'),
                TextColumn::make('customer_name')
                    ->label('Pembeli'),
                TextColumn::make('product_name')
                    ->label('Nama Barang'),
                TextColumn::make('total_amount')
                    ->label('Total')
                    ->formatStateUsing(static fn (int $state): string => 'Rp '.number_format($state, 0, ',', '.')),
                TextColumn::make('status')
                    ->label('Garansi')
                    ->state(static fn (Warranty $record): string => $record->statusLabel())
                    ->badge()
                    ->color(static fn (string $state): string => $state === 'Aktif' ? 'success' : 'danger'),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('Lihat')
                    ->url(static fn (Warranty $record): string => InvoiceResource::getUrl('view', ['record' => $record])),
            ]);
    }
}

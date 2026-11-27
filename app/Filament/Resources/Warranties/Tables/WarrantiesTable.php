<?php

declare(strict_types=1);

namespace App\Filament\Resources\Warranties\Tables;

use App\Models\Warranty;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Js;

class WarrantiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('code')
                    ->label('Kode Garansi')
                    ->fontFamily('mono')
                    ->weight('bold')
                    ->copyable()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer_name')
                    ->label('Pembeli')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('license_plate')
                    ->label('No. Polisi')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('product_name')
                    ->label('Nama Barang')
                    ->searchable(),
                TextColumn::make('total_amount')
                    ->label('Total')
                    ->formatStateUsing(static fn (int $state): string => 'Rp '.number_format($state, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('warranty_months')
                    ->label('Garansi')
                    ->formatStateUsing(static fn (int $state): string => "{$state} bln")
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->state(static fn (Warranty $record): string => $record->statusLabel())
                    ->badge()
                    ->color(static fn (string $state): string => $state === 'Aktif' ? 'success' : 'danger'),
            ])
            ->recordActions([
                Action::make('share_whatsapp_pdf')
                    ->label('Share PDF ke WA')
                    ->icon('heroicon-o-share')
                    ->color('success')
                    ->extraAttributes(static fn (Warranty $record): array => [
                        'onclick' => sprintf(
                            'window.indobatteryShareWarrantyPdf(%s, %s, %s, %s)',
                            Js::from($record->pdfUrl()),
                            Js::from($record->code),
                            Js::from($record->whatsappMessageTemplate(false)),
                            Js::from($record->whatsappReceiptUrl()),
                        ),
                    ]),
                Action::make('download_pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('gray')
                    ->url(static fn (Warranty $record): string => $record->pdfUrl(), shouldOpenInNewTab: true),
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

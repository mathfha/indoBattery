<?php

declare(strict_types=1);

namespace App\Filament\Resources\Invoices;

use App\Filament\Resources\Invoices\Pages\CreateInvoice;
use App\Filament\Resources\Invoices\Pages\EditInvoice;
use App\Filament\Resources\Invoices\Pages\ListInvoices;
use App\Filament\Resources\Invoices\Pages\ViewInvoice;
use App\Filament\Resources\Warranties\Schemas\WarrantyForm;
use App\Models\Warranty;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Js;

class InvoiceResource extends Resource
{
    protected static ?string $model = Warranty::class;

    protected static ?string $recordRouteKeyName = 'uuid';

    protected static ?string $slug = 'invoices';

    protected static ?string $navigationLabel = 'Invoice & Garansi';

    protected static ?string $modelLabel = 'Invoice';

    protected static ?string $pluralModelLabel = 'Invoice & Garansi';

    protected static ?string $recordTitleAttribute = 'code';

    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('items');
    }

    public static function form(Schema $schema): Schema
    {
        return WarrantyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('purchase_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('code')
                    ->label('No. / Kode')
                    ->fontFamily('mono')
                    ->weight('bold')
                    ->copyable()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer_name')
                    ->label('Pembeli')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer_address')
                    ->label('Alamat')
                    ->placeholder('-')
                    ->limit(30)
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('license_plate')
                    ->label('No. Polisi')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('product_name')
                    ->label('Nama Barang')
                    ->description(static fn (Warranty $record): ?string => $record->items->isNotEmpty()
                        ? '+'.$record->items->count().' barang lain'
                        : null)
                    ->searchable(),
                TextColumn::make('qty')
                    ->label('QTY')
                    ->state(static fn (Warranty $record): int => $record->totalQty())
                    ->numeric(),
                TextColumn::make('total_amount')
                    ->label('Total')
                    ->formatStateUsing(static fn (int $state): string => 'Rp '.number_format($state, 0, ',', '.'))
                    ->sortable(),
                ...((auth()->user()?->isAdmin() ?? false) ? [
                    TextColumn::make('profit')
                        ->label('Laba')
                        ->state(static fn (Warranty $record): int => $record->totalProfit())
                        ->formatStateUsing(static fn (int $state): string => 'Rp '.number_format($state, 0, ',', '.'))
                        ->badge()
                        ->color(static fn (int $state): string => $state >= 0 ? 'success' : 'danger'),
                ] : []),
                TextColumn::make('warranty_status')
                    ->label('Garansi')
                    ->state(static fn (Warranty $record): string => $record->statusLabel())
                    ->description(static function (Warranty $record): string {
                        $days = (int) today()->diffInDays($record->expiry_date, false);

                        return $days >= 0
                            ? "{$days} hari lagi"
                            : 'Sudah tidak berlaku · lewat '.abs($days).' hari';
                    })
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
                ViewAction::make()
                    ->label('Lihat')
                    ->button()
                    ->outlined()
                    ->size('sm'),
                Action::make('share_whatsapp_pdf')
                    ->label('Share PDF ke WA')
                    ->icon('heroicon-o-share')
                    ->color('success')
                    ->button()
                    ->size('sm')
                    ->extraAttributes(static fn (Warranty $record): array => [
                        'onclick' => sprintf(
                            'window.indobatteryShareWarrantyPdf(%s, %s, %s, %s)',
                            Js::from($record->pdfUrl()),
                            Js::from($record->code),
                            Js::from($record->whatsappMessageTemplate(false)),
                            Js::from($record->whatsappReceiptUrl()),
                        ),
                    ]),
                ActionGroup::make([
                    Action::make('download_pdf')
                        ->label('Download PDF')
                        ->icon('heroicon-o-document-arrow-down')
                        ->color('gray')
                        ->url(static fn (Warranty $record): string => $record->pdfUrl(), shouldOpenInNewTab: true),
                    EditAction::make()->label('Edit'),
                    DeleteAction::make()->label('Hapus'),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus terpilih'),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInvoices::route('/'),
            'create' => CreateInvoice::route('/create'),
            'view' => ViewInvoice::route('/{record}'),
            'edit' => EditInvoice::route('/{record}/edit'),
        ];
    }
}

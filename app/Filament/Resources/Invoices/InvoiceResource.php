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
use Filament\Tables\Table;
use Illuminate\Support\Js;

class InvoiceResource extends Resource
{
    protected static ?string $model = Warranty::class;

    protected static ?string $slug = 'invoices';

    protected static ?string $navigationLabel = 'Invoice Penjualan';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Invoice';

    protected static ?string $pluralModelLabel = 'Invoice Penjualan';

    protected static ?string $recordTitleAttribute = 'code';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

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
                TextColumn::make('license_plate')
                    ->label('No. Polisi')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('product_name')
                    ->label('Nama Barang')
                    ->searchable(),
                TextColumn::make('qty')
                    ->label('QTY')
                    ->numeric(),
                TextColumn::make('total_amount')
                    ->label('Total')
                    ->formatStateUsing(static fn (int $state): string => 'Rp '.number_format($state, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('profit')
                    ->label('Laba')
                    ->state(static fn (Warranty $record): int => $record->total_amount - ($record->cost_price * max(1, $record->qty)))
                    ->formatStateUsing(static fn (int $state): string => 'Rp '.number_format($state, 0, ',', '.'))
                    ->badge()
                    ->color(static fn (int $state): string => $state >= 0 ? 'success' : 'danger'),
            ])
            ->recordActions([
                ViewAction::make()->label('Lihat'),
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

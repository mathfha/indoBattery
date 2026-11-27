<?php

declare(strict_types=1);

namespace App\Filament\Resources\Warranties\Schemas;

use App\Models\Warranty;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class WarrantyForm
{
    public static function configure(Schema $schema): Schema
    {
        $brandOptions = collect(config('indobattery.brands', []))
            ->pluck('name', 'name')
            ->all();

        return $schema
            ->components([
                TextInput::make('code')
                    ->label('Kode Garansi')
                    ->default(static fn (): string => Warranty::generateUniqueCode())
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(32)
                    ->extraInputAttributes(['style' => 'font-family: ui-monospace, monospace; text-transform: uppercase;'])
                    ->helperText('Otomatis dibuat (contoh: IB-7K4M-X9PQ). Pelanggan memasukkan kode ini di /cek-garansi.'),
                TextInput::make('customer_name')
                    ->label('Nama Pelanggan')
                    ->required()
                    ->maxLength(255),
                TextInput::make('phone')
                    ->label('No. HP / WhatsApp')
                    ->tel()
                    ->maxLength(40),
                TextInput::make('vehicle')
                    ->label('Kendaraan')
                    ->placeholder('Contoh: Toyota Avanza / Honda PCX')
                    ->maxLength(255),
                TextInput::make('product_name')
                    ->label('Tipe / Produk Aki')
                    ->placeholder('Contoh: GS Astra NS60 12V 45Ah')
                    ->required()
                    ->maxLength(255),
                Select::make('brand')
                    ->label('Merek Aki')
                    ->options($brandOptions)
                    ->searchable()
                    ->required(),
                DatePicker::make('purchase_date')
                    ->label('Tanggal Pembelian')
                    ->default(today())
                    ->required(),
                DatePicker::make('expiry_date')
                    ->label('Masa Berlaku Sampai')
                    ->default(today()->addMonths(12))
                    ->required(),
                Textarea::make('notes')
                    ->label('Catatan Teknisi')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}

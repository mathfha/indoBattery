<?php

declare(strict_types=1);

namespace App\Filament\Resources\Warranties\Schemas;

use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class WarrantyStatusForm
{
    public static function configure(Schema $schema): Schema
    {
        $recalculateExpiry = static function (Get $get, Set $set): void {
            $purchase = $get('purchase_date');
            $months = (int) ($get('warranty_months') ?? 12);
            if ($purchase && $months > 0) {
                $set('expiry_date', Carbon::parse($purchase)->addMonths($months)->toDateString());
            }
        };

        return $schema
            ->components([
                Section::make('Informasi Pelanggan & Aki')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('code')
                            ->label('Kode Garansi')
                            ->disabled()
                            ->extraInputAttributes(['style' => 'font-family: ui-monospace, monospace;']),
                        TextInput::make('customer_name')
                            ->label('Nama Pelanggan')
                            ->disabled(),
                        TextInput::make('product_name')
                            ->label('Tipe Aki')
                            ->disabled(),
                        TextInput::make('license_plate')
                            ->label('No. Polisi')
                            ->disabled(),
                    ]),

                Section::make('Masa Berlaku & Catatan Klaim Garansi')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('warranty_months')
                            ->label('Lama Garansi')
                            ->options([
                                12 => 'Aki Kering (Garansi 1 Tahun / 12 bulan)',
                                6 => 'Aki Basah (Garansi 6 Bulan)',
                            ])
                            ->required()
                            ->live()
                            ->afterStateUpdated($recalculateExpiry),
                        DatePicker::make('purchase_date')
                            ->label('Tanggal Beli')
                            ->required()
                            ->live()
                            ->afterStateUpdated($recalculateExpiry),
                        DatePicker::make('expiry_date')
                            ->label('Berlaku Sampai')
                            ->required(),
                        Textarea::make('notes')
                            ->label('Catatan Klaim / Pemeriksaan Garansi')
                            ->rows(3)
                            ->placeholder('Contoh: Klaim ganti baru / cek voltase normal')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}

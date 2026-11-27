<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;

class TestReceiptPrint extends Page
{
    protected static ?string $slug = 'test-cetak-struk';

    protected static ?string $title = 'Test Cetak Struk 58mm';

    protected static ?string $navigationLabel = 'Test Cetak Struk';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-printer';

    protected string $view = 'filament.pages.test-receipt-print';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'store' => config('indobattery.store'),
            'warrantyUrl' => route('warranty'),
            'defaultReceipt' => [
                'customer_name' => 'Pelanggan Test',
                'battery_type' => 'GS Astra NS60 12V 45Ah',
                'warranty_months' => '12 Bulan',
                'warranty_code' => 'IB-TEST-58MM',
                'printed_at' => now()->format('d/m/Y H:i'),
            ],
        ];
    }
}

<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Warranty;
use Filament\Widgets\ChartWidget;

class SalesChartWidget extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Grafik Penjualan & Laba (7 Hari Terakhir)';

    protected function getData(): array
    {
        $labels = [];
        $revenues = [];
        $profits = [];

        for ($daysAgo = 6; $daysAgo >= 0; $daysAgo--) {
            $date = today()->subDays($daysAgo);
            $dayInvoices = Warranty::query()->whereDate('purchase_date', $date)->get();

            $labels[] = $date->translatedFormat('d M');
            $revenues[] = (int) $dayInvoices->sum('total_amount');
            $profits[] = (int) $dayInvoices->sum(
                static fn (Warranty $w): int => $w->total_amount - ($w->cost_price * max(1, $w->qty))
            );
        }

        return [
            'datasets' => [
                [
                    'label' => 'Omzet (Rp)',
                    'data' => $revenues,
                    'backgroundColor' => '#1D4ED8',
                    'borderColor' => '#1D4ED8',
                ],
                [
                    'label' => 'Laba (Rp)',
                    'data' => $profits,
                    'backgroundColor' => '#F5BE2E',
                    'borderColor' => '#D9981E',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}

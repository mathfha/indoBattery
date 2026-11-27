<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Warranty;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

class SalesChartWidget extends ChartWidget
{
    protected static ?int $sort = 2;

    public static function canView(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected ?string $maxHeight = '280px';

    protected ?string $heading = 'Omzet & Laba Kotor (7 Hari Terakhir)';

    protected function getData(): array
    {
        $labels = [];
        $revenues = [];
        $profits = [];
        $barColors = [];
        $barBorders = [];

        for ($daysAgo = 6; $daysAgo >= 0; $daysAgo--) {
            $date = today()->subDays($daysAgo);
            $dayInvoices = Warranty::query()->whereDate('purchase_date', $date)->get();
            $isToday = $daysAgo === 0;

            $labels[] = $isToday
                ? $date->translatedFormat('d M').' (hari ini)'
                : $date->translatedFormat('d M');

            $revenues[] = (int) $dayInvoices->sum('total_amount');
            $profits[] = (int) $dayInvoices->sum(
                static fn (Warranty $w): int => $w->total_amount - ($w->cost_price * max(1, $w->qty))
            );

            $barColors[] = $isToday ? 'rgba(29, 78, 216, 0.35)' : '#1D4ED8';
            $barBorders[] = $isToday ? '#1D4ED8' : '#1E40AF';
        }

        return [
            'datasets' => [
                [
                    'type' => 'bar',
                    'label' => 'Omzet (Rp)',
                    'data' => $revenues,
                    'backgroundColor' => $barColors,
                    'borderColor' => $barBorders,
                    'borderWidth' => 1.5,
                    'yAxisID' => 'y',
                    'order' => 2,
                ],
                [
                    'type' => 'line',
                    'label' => 'Laba Kotor (Rp)',
                    'data' => $profits,
                    'backgroundColor' => '#D9981E',
                    'borderColor' => '#D9981E',
                    'borderWidth' => 2.5,
                    'pointRadius' => 4,
                    'tension' => 0.25,
                    'yAxisID' => 'y1',
                    'order' => 1,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array|RawJs|null
    {
        return RawJs::make(<<<'JS'
{
    interaction: {
        mode: 'index',
        intersect: false,
    },
    plugins: {
        tooltip: {
            callbacks: {
                label: (ctx) => `${ctx.dataset.label}: Rp ${Number(ctx.parsed.y || 0).toLocaleString('id-ID')}`,
            },
        },
    },
    scales: {
        y: {
            type: 'linear',
            position: 'left',
            beginAtZero: true,
            title: {
                display: true,
                text: 'Omzet',
            },
            ticks: {
                callback: (value) => {
                    const num = Number(value);
                    if (num === 0) return '0';
                    if (num >= 1000000) return `Rp ${(num / 1000000).toLocaleString('id-ID', { maximumFractionDigits: 1 })} jt`;
                    if (num >= 1000) return `Rp ${(num / 1000).toLocaleString('id-ID', { maximumFractionDigits: 0 })} rb`;
                    return `Rp ${num.toLocaleString('id-ID')}`;
                },
            },
        },
        y1: {
            type: 'linear',
            position: 'right',
            beginAtZero: true,
            grid: {
                drawOnChartArea: false,
            },
            title: {
                display: true,
                text: 'Laba Kotor',
            },
            ticks: {
                callback: (value) => {
                    const num = Number(value);
                    if (num === 0) return '0';
                    if (num >= 1000000) return `Rp ${(num / 1000000).toLocaleString('id-ID', { maximumFractionDigits: 1 })} jt`;
                    if (num >= 1000) return `Rp ${(num / 1000).toLocaleString('id-ID', { maximumFractionDigits: 0 })} rb`;
                    return `Rp ${num.toLocaleString('id-ID')}`;
                },
            },
        },
    },
}
JS);
    }
}

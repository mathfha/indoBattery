<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Warranty;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class TopBrandsChartWidget extends ChartWidget
{
    protected static ?int $sort = 3;

    public static function canView(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected ?string $maxHeight = '280px';

    protected ?string $heading = 'Penjualan Aki per Merek (Unit Terjual)';

    protected function getData(): array
    {
        $rows = Warranty::query()
            ->select('brand', DB::raw('SUM(qty) as total_qty'))
            ->groupBy('brand')
            ->orderByDesc('total_qty')
            ->limit(6)
            ->get();

        $labels = $rows->map(
            static fn ($row): string => "{$row->brand} (".(int) $row->total_qty.' unit)'
        )->all();

        return [
            'datasets' => [
                [
                    'label' => 'Unit Terjual',
                    'data' => $rows->pluck('total_qty')->map(static fn ($v): int => (int) $v)->all(),
                    'backgroundColor' => '#1D4ED8',
                    'borderColor' => '#1E40AF',
                    'borderWidth' => 1,
                    'borderRadius' => 4,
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
    indexAxis: 'y',
    plugins: {
        legend: {
            display: false,
        },
        tooltip: {
            callbacks: {
                label: (ctx) => `${Number(ctx.parsed.x || 0).toLocaleString('id-ID')} unit`,
            },
        },
    },
    scales: {
        x: {
            beginAtZero: true,
            ticks: {
                precision: 0,
            },
            title: {
                display: true,
                text: 'Unit Terjual',
            },
        },
    },
}
JS);
    }
}

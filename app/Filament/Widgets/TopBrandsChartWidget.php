<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Warranty;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class TopBrandsChartWidget extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $maxHeight = '260px';

    protected ?string $heading = 'Penjualan Aki per Merek';

    protected function getData(): array
    {
        $rows = Warranty::query()
            ->select('brand', DB::raw('SUM(qty) as total_qty'))
            ->groupBy('brand')
            ->orderByDesc('total_qty')
            ->limit(6)
            ->get();

        $palette = ['#1D4ED8', '#F5BE2E', '#15803D', '#DC2626', '#0F172A', '#475569'];

        return [
            'datasets' => [
                [
                    'label' => 'Unit Terjual',
                    'data' => $rows->pluck('total_qty')->map(static fn ($v): int => (int) $v)->all(),
                    'backgroundColor' => array_slice($palette, 0, max(1, $rows->count())),
                ],
            ],
            'labels' => $rows->pluck('brand')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}

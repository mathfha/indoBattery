<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use App\Models\Warranty;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StoreStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected function getStats(): array
    {
        $monthStart = now()->startOfMonth();
        $prevMonthStart = now()->subMonthNoOverflow()->startOfMonth();
        $prevMonthEnd = now()->subMonthNoOverflow()->endOfMonth();

        $monthlyInvoices = Warranty::query()
            ->whereDate('purchase_date', '>=', $monthStart)
            ->get();

        $prevMonthlyInvoices = Warranty::query()
            ->whereDate('purchase_date', '>=', $prevMonthStart)
            ->whereDate('purchase_date', '<=', $prevMonthEnd)
            ->get();

        $monthlyRevenue = (int) $monthlyInvoices->sum('total_amount');
        $prevMonthlyRevenue = (int) $prevMonthlyInvoices->sum('total_amount');

        $monthlyGrossProfit = (int) $monthlyInvoices->sum(
            static fn (Warranty $w): int => $w->total_amount - ($w->cost_price * max(1, $w->qty))
        );
        $prevMonthlyGrossProfit = (int) $prevMonthlyInvoices->sum(
            static fn (Warranty $w): int => $w->total_amount - ($w->cost_price * max(1, $w->qty))
        );

        $revenueComparison = $this->formatComparison($monthlyRevenue, $prevMonthlyRevenue);
        $profitComparison = $this->formatComparison($monthlyGrossProfit, $prevMonthlyGrossProfit);

        $totalStock = (int) Product::query()->where('is_active', true)->sum('stock');
        $lowStockCount = Product::query()->where('is_active', true)->where('stock', '<=', 3)->count();

        $totalWarranties = Warranty::query()->count();
        $activeWarranties = Warranty::query()->whereDate('expiry_date', '>=', today())->count();
        $expiredWarranties = max(0, $totalWarranties - $activeWarranties);

        return [
            Stat::make('Omzet Bulan Ini', 'Rp '.number_format($monthlyRevenue, 0, ',', '.'))
                ->description($monthlyInvoices->count().' transaksi · '.$revenueComparison)
                ->color('gray'),
            Stat::make('Laba Kotor Bulan Ini', 'Rp '.number_format($monthlyGrossProfit, 0, ',', '.'))
                ->description('Sesudah modal aki (belum operasional) · '.$profitComparison)
                ->color($monthlyGrossProfit < 0 ? 'danger' : 'gray'),
            Stat::make('Total Stok Aki', "{$totalStock} unit")
                ->description($lowStockCount > 0 ? "{$lowStockCount} barang stok menipis (<= 3) — klik cek" : 'Semua stok aman')
                ->color($lowStockCount > 0 ? 'warning' : 'gray')
                ->url(ProductResource::getUrl('index')),
            Stat::make('Garansi Aktif', "{$activeWarranties} aki")
                ->description("Dari {$totalWarranties} invoice ({$expiredWarranties} habis masa)")
                ->color('gray'),
        ];
    }

    private function formatComparison(int $current, int $previous): string
    {
        if ($previous <= 0) {
            return $current > 0 ? 'bulan lalu Rp 0' : 'sama dengan bulan lalu';
        }

        $diffPercent = (int) round((($current - $previous) / $previous) * 100);

        if ($diffPercent > 0) {
            return "naik {$diffPercent}% dari bulan lalu";
        }

        if ($diffPercent < 0) {
            return 'turun '.abs($diffPercent).'% dari bulan lalu';
        }

        return 'sama dengan bulan lalu';
    }
}

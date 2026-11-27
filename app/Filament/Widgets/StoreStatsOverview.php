<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\Review;
use App\Models\Warranty;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StoreStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $monthStart = now()->startOfMonth();
        $monthlyInvoices = Warranty::query()
            ->whereDate('purchase_date', '>=', $monthStart)
            ->get();

        $monthlyRevenue = (int) $monthlyInvoices->sum('total_amount');
        $monthlyProfit = (int) $monthlyInvoices->sum(
            static fn (Warranty $w): int => $w->total_amount - ($w->cost_price * max(1, $w->qty))
        );

        $totalStock = (int) Product::query()->where('is_active', true)->sum('stock');
        $lowStockCount = Product::query()->where('is_active', true)->where('stock', '<=', 3)->count();

        $activeWarranties = Warranty::query()->whereDate('expiry_date', '>=', today())->count();
        $publishedReviews = Review::query()->where('is_published', true)->count();

        return [
            Stat::make('Omzet Bulan Ini', 'Rp '.number_format($monthlyRevenue, 0, ',', '.'))
                ->description($monthlyInvoices->count().' transaksi invoice')
                ->color('primary'),
            Stat::make('Laba Bulan Ini', 'Rp '.number_format($monthlyProfit, 0, ',', '.'))
                ->description('Setelah harga modal aki')
                ->color($monthlyProfit >= 0 ? 'success' : 'danger'),
            Stat::make('Total Stok Aki', "{$totalStock} unit")
                ->description($lowStockCount > 0 ? "{$lowStockCount} barang stok menipis (<= 3)" : 'Semua stok aman')
                ->color($lowStockCount > 0 ? 'warning' : 'success'),
            Stat::make('Garansi Aktif', "{$activeWarranties} aki")
                ->description("{$publishedReviews} ulasan tampil di website")
                ->color('info'),
        ];
    }
}

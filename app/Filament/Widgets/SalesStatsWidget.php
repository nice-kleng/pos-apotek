<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SalesStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $today = Sale::whereDate('sale_date', today())->sum('total');
        $thisWeek = Sale::whereBetween('sale_date', [now()->startOfWeek(), now()->endOfWeek()])->sum('total');
        $thisMonth = Sale::whereMonth('sale_date', now()->month)
            ->whereYear('sale_date', now()->year)
            ->sum('total');

        return [
            Stat::make('Penjualan Hari Ini', 'Rp ' . number_format($today, 0, ',', '.'))
                ->description('Total penjualan hari ini')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
            Stat::make('Penjualan Minggu Ini', 'Rp ' . number_format($thisWeek, 0, ',', '.'))
                ->description('Total penjualan minggu ini')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),
            Stat::make('Penjualan Bulan Ini', 'Rp ' . number_format($thisMonth, 0, ',', '.'))
                ->description('Total penjualan bulan ini')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('warning'),
        ];
    }
}

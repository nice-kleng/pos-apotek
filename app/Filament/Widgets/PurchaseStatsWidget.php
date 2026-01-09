<?php

namespace App\Filament\Widgets;

use App\Models\Purchase;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PurchaseStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $today = Purchase::whereDate('purchase_date', today())->sum('total');
        $thisWeek = Purchase::whereBetween('purchase_date', [now()->startOfWeek(), now()->endOfWeek()])->sum('total');
        $thisMonth = Purchase::whereMonth('purchase_date', now()->month)
            ->whereYear('purchase_date', now()->year)
            ->sum('total');

        return [
            Stat::make('Pembelian Hari Ini', 'Rp ' . number_format($today, 0, ',', '.'))
                ->description('Total pembelian hari ini')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('primary'),
            Stat::make('Pembelian Minggu Ini', 'Rp ' . number_format($thisWeek, 0, ',', '.'))
                ->description('Total pembelian minggu ini')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),
            Stat::make('Pembelian Bulan Ini', 'Rp ' . number_format($thisMonth, 0, ',', '.'))
                ->description('Total pembelian bulan ini')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('warning'),
        ];
    }
}

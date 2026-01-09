<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\PurchaseStatsWidget;
use App\Filament\Widgets\RecentSalesWidget;
use App\Filament\Widgets\SalesChartWidget;
use App\Filament\Widgets\SalesStatsWidget;
use App\Filament\Widgets\StockAlertWidget;
use Filament\Pages\Dashboard as BaseDashboard;

class CustomDashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    public function getWidgets(): array
    {
        return [
            SalesStatsWidget::class,
            PurchaseStatsWidget::class,
            SalesChartWidget::class,
            StockAlertWidget::class,
            RecentSalesWidget::class,
        ];
    }
}

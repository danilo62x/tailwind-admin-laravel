<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\StocksChartWidget;
use App\Filament\Widgets\StocksStatsWidget;
use Filament\Pages\Page;

class StocksDashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationGroup = 'Menu';
    protected static ?string $navigationLabel = 'Estoque';
    protected static ?int $navigationSort = 15;
    protected static ?string $slug = 'estoque';
    protected static string $view = 'filament.pages.dashboard-blank';
    protected static ?string $title = 'Estoque';

    protected function getHeaderWidgets(): array
    {
        return [
            StocksStatsWidget::class,
            StocksChartWidget::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 2;
    }
}

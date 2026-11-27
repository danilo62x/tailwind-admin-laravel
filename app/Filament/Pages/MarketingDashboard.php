<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\MarketingChartWidget;
use App\Filament\Widgets\MarketingStatsWidget;
use Filament\Pages\Page;

class MarketingDashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    protected static ?string $navigationGroup = 'Menu';
    protected static ?string $navigationLabel = 'Marketing';
    protected static ?int $navigationSort = 14;
    protected static ?string $slug = 'marketing';
    protected static string $view = 'filament.pages.dashboard-blank';
    protected static ?string $title = 'Marketing';

    protected function getHeaderWidgets(): array
    {
        return [
            MarketingStatsWidget::class,
            MarketingChartWidget::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 2;
    }
}

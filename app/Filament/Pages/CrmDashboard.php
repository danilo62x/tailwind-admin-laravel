<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\CrmChartWidget;
use App\Filament\Widgets\CrmStatsWidget;
use Filament\Pages\Page;

class CrmDashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Menu';
    protected static ?string $navigationLabel = 'CRM';
    protected static ?int $navigationSort = 13;
    protected static ?string $slug = 'crm';
    protected static string $view = 'filament.pages.dashboard-blank';
    protected static ?string $title = 'CRM';

    protected function getHeaderWidgets(): array
    {
        return [
            CrmStatsWidget::class,
            CrmChartWidget::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 2;
    }
}

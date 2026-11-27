<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class MarketingChartWidget extends ChartWidget
{
    protected static ?int $sort = 2;

    protected static ?string $heading = 'Tráfego por canal';

    protected int|string|array $columnSpan = 'full';

    /**
     * Distribuição de canais (dados demonstrativos — este painel não tem
     * integração de analytics ligada no template).
     */
    protected function getData(): array
    {
        return [
            'datasets' => [[
                'label'           => 'Sessões (%)',
                'data'            => [42, 25, 15, 10, 8],
                'backgroundColor' => ['#465fff', '#12b76a', '#f79009', '#7a5af8', '#f04438'],
            ]],
            'labels' => ['Orgânico', 'Direto', 'Social', 'E-mail', 'Ads'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}

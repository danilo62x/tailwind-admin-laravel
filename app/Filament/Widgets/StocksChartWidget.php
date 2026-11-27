<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\ChartWidget;

class StocksChartWidget extends ChartWidget
{
    protected static ?int $sort = 2;

    protected static ?string $heading = 'Estoque por categoria';

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $rows = Product::query()
            ->selectRaw('category, sum(stock) as total')
            ->whereNotNull('category')
            ->groupBy('category')
            ->orderByDesc('total')
            ->limit(8)
            ->pluck('total', 'category');

        $labels = $rows->keys()->all();
        $data = $rows->values()->map(fn ($v): int => (int) $v)->all();

        if (empty($data)) {
            $labels = ['Eletrônicos', 'Moda', 'Casa', 'Livros'];
            $data = [120, 80, 60, 40];
        }

        return [
            'datasets' => [[
                'label'           => 'Unidades em estoque',
                'data'            => $data,
                'backgroundColor' => 'rgba(18, 183, 106, 0.5)',
                'borderColor'     => '#12b76a',
            ]],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}

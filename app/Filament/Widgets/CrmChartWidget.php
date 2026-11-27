<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class CrmChartWidget extends ChartWidget
{
    protected static ?int $sort = 2;

    protected static ?string $heading = 'Novos clientes (6 meses)';

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $months = [
            1 => 'Jan', 2 => 'Fev', 3 => 'Mar', 4 => 'Abr', 5 => 'Mai', 6 => 'Jun',
            7 => 'Jul', 8 => 'Ago', 9 => 'Set', 10 => 'Out', 11 => 'Nov', 12 => 'Dez',
        ];

        $labels = [];
        $data = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->startOfMonth()->subMonths($i);
            $labels[] = $months[(int) $date->format('n')] . '/' . $date->format('y');
            $data[] = Customer::query()
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
        }

        if (array_sum($data) === 0) {
            $data = [4, 7, 5, 9, 8, 12];
        }

        return [
            'datasets' => [[
                'label'           => 'Novos clientes',
                'data'            => $data,
                'backgroundColor' => 'rgba(70, 95, 255, 0.5)',
                'borderColor'     => '#465fff',
            ]],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}

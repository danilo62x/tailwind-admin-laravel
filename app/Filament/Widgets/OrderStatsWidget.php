<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrderStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $revenue = (float) Order::where('status', '!=', 'cancelled')->sum('total');
        $pending = Order::where('status', 'pending')->count();
        $avg = (float) Order::where('status', '!=', 'cancelled')->avg('total');

        return [
            Stat::make('Receita', 'R$ ' . number_format($revenue, 2, ',', '.'))
                ->description('Pedidos não cancelados')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
            Stat::make('Pedidos pendentes', (string) $pending)
                ->description('Aguardando pagamento')
                ->descriptionIcon('heroicon-m-clock')
                ->color($pending > 0 ? 'warning' : 'gray'),
            Stat::make('Ticket médio', 'R$ ' . number_format($avg, 2, ',', '.'))
                ->description('Por pedido')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('primary'),
        ];
    }
}

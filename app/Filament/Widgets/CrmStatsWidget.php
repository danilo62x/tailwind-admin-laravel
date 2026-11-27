<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CrmStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $total      = Customer::query()->count();
        $novos      = Customer::query()->where('created_at', '>=', now()->subDays(30))->count();
        $comPedidos = Customer::query()->has('orders')->count();
        $ticket     = (float) Order::query()->avg('total');

        return [
            Stat::make('Clientes', (string) $total)
                ->description('Total na base')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary'),
            Stat::make('Novos (30d)', (string) $novos)
                ->description('Últimos 30 dias')
                ->descriptionIcon('heroicon-m-user-plus')
                ->color('success'),
            Stat::make('Com pedidos', (string) $comPedidos)
                ->description('Já compraram')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('info'),
            Stat::make('Ticket médio', 'R$ ' . number_format($ticket, 2, ',', '.'))
                ->description('Por pedido')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning'),
        ];
    }
}

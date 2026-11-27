<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $revenue = (float) Order::query()->sum('total');

        return [
            Stat::make('Receita total', 'R$ ' . number_format($revenue, 2, ',', '.'))
                ->description('Soma de todos os pedidos')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
            Stat::make('Pedidos', (string) Order::query()->count())
                ->description('Total de pedidos')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('primary'),
            Stat::make('Clientes', (string) Customer::query()->count())
                ->description('Total de clientes')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),
            Stat::make('Produtos', (string) Product::query()->count())
                ->description('Total de produtos')
                ->descriptionIcon('heroicon-m-cube')
                ->color('warning'),
        ];
    }
}

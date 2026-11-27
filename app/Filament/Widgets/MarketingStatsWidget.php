<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MarketingStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $leads  = Customer::query()->count();
        $orders = Order::query()->count();
        $conv   = $leads > 0 ? round($orders / $leads * 100, 1) : 0.0;

        return [
            Stat::make('Sessões', '24,5 mil')
                ->description('Últimos 30 dias (demo)')
                ->descriptionIcon('heroicon-m-cursor-arrow-rays')
                ->color('primary'),
            Stat::make('Leads', (string) $leads)
                ->description('Base de contatos')
                ->descriptionIcon('heroicon-m-user-plus')
                ->color('info'),
            Stat::make('Conversão', $conv . '%')
                ->description('Pedidos / leads')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
            Stat::make('Invest. mídia', 'R$ 3.200')
                ->description('Mídia paga no mês (demo)')
                ->descriptionIcon('heroicon-m-megaphone')
                ->color('warning'),
        ];
    }
}

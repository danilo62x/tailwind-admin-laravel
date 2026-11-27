<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StocksStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $produtos   = Product::query()->count();
        $emEstoque  = (int) Product::query()->sum('stock');
        $baixo      = Product::query()->where('stock', '<', 10)->count();
        $valor      = (float) Product::query()->get()->sum(fn (Product $p): float => $p->stock * (float) $p->cost);

        return [
            Stat::make('Produtos', (string) $produtos)
                ->description('Cadastrados')
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary'),
            Stat::make('Em estoque', number_format($emEstoque, 0, ',', '.') . ' un')
                ->description('Unidades disponíveis')
                ->descriptionIcon('heroicon-m-archive-box')
                ->color('info'),
            Stat::make('Baixo estoque', (string) $baixo)
                ->description('Menos de 10 un')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($baixo > 0 ? 'danger' : 'success'),
            Stat::make('Valor de estoque', 'R$ ' . number_format($valor, 2, ',', '.'))
                ->description('Custo × quantidade')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
        ];
    }
}

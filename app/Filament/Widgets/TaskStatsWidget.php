<?php

namespace App\Filament\Widgets;

use App\Models\Task;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TaskStatsWidget extends BaseWidget
{
    protected static ?int $sort = 0;

    protected function getStats(): array
    {
        $todo    = Task::query()->where('status', 'todo')->count();
        $doing   = Task::query()->where('status', 'in_progress')->count();
        $done    = Task::query()->where('status', 'done')->count();
        $overdue = Task::query()->whereDate('due_date', '<', now())->where('status', '!=', 'done')->count();

        return [
            Stat::make('A fazer', (string) $todo)
                ->description('Na fila')
                ->descriptionIcon('heroicon-m-inbox-stack')
                ->color('gray'),
            Stat::make('Em andamento', (string) $doing)
                ->description('Sendo executadas')
                ->descriptionIcon('heroicon-m-play-circle')
                ->color('info'),
            Stat::make('Concluídas', (string) $done)
                ->description('Finalizadas')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            Stat::make('Atrasadas', (string) $overdue)
                ->description('Passaram do prazo')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($overdue > 0 ? 'danger' : 'gray'),
        ];
    }
}

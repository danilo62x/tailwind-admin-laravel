<?php

namespace App\Filament\Resources\TaskResource\Pages;

use App\Filament\Pages\Kanban;
use App\Filament\Resources\TaskResource;
use App\Filament\Widgets\TaskStatsWidget;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTasks extends ListRecords
{
    protected static string $resource = TaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('kanban')
                ->label('Quadro Kanban')
                ->icon('heroicon-o-view-columns')
                ->color('gray')
                ->url(fn (): string => Kanban::getUrl()),
            Actions\CreateAction::make()->label('Nova tarefa'),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            TaskStatsWidget::class,
        ];
    }
}

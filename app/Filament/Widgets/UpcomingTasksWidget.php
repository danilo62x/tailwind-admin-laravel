<?php

namespace App\Filament\Widgets;

use App\Models\Task;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class UpcomingTasksWidget extends BaseWidget
{
    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Tarefas a vencer';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Task::query()
                    ->where('status', '!=', 'done')
                    ->orderByRaw('due_date is null, due_date asc')
                    ->limit(6)
            )
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Tarefa')->wrap()->weight('medium'),
                Tables\Columns\TextColumn::make('priority')
                    ->label('Prioridade')
                    ->badge()
                    ->color(fn (string $state): string => Task::PRIORITY_COLORS[$state] ?? 'gray')
                    ->formatStateUsing(fn (string $state): string => Task::PRIORITIES[$state] ?? $state),
                Tables\Columns\TextColumn::make('assignee.name')->label('Responsável')->default('—'),
                Tables\Columns\TextColumn::make('due_date')
                    ->label('Prazo')
                    ->date('d/m/Y')
                    ->placeholder('—')
                    ->color(fn (?Task $record): string => $record?->isOverdue() ? 'danger' : 'gray'),
            ])
            ->paginated(false);
    }
}

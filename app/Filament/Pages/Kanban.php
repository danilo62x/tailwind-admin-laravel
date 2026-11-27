<?php

namespace App\Filament\Pages;

use App\Models\Task;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Livewire\Attributes\Computed;

class Kanban extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-view-columns';
    protected static ?string $navigationGroup = 'Aplicações';
    protected static ?string $navigationLabel = 'Kanban';
    protected static ?int $navigationSort = 2;
    protected static ?string $slug = 'kanban';
    protected static string $view = 'filament.pages.kanban';
    protected static ?string $title = 'Quadro Kanban';

    /**
     * Tarefas agrupadas por status (as colunas do board). Retorna arrays simples
     * (não models) para serem seguros no markup / Alpine.
     */
    #[Computed]
    public function columns(): array
    {
        $grouped = [];
        foreach (array_keys(Task::STATUSES) as $status) {
            $grouped[$status] = [];
        }

        Task::query()
            ->orderByRaw('due_date is null, due_date asc')
            ->get()
            ->each(function (Task $task) use (&$grouped): void {
                $grouped[$task->status][] = [
                    'id'             => $task->id,
                    'title'          => $task->title,
                    'priority'       => $task->priority,
                    'priority_label' => Task::PRIORITIES[$task->priority] ?? $task->priority,
                    'assignee'       => $task->assignee?->name,
                    'due'            => $task->due_date?->format('d/m'),
                    'overdue'        => $task->isOverdue(),
                ];
            });

        return $grouped;
    }

    /** Move uma tarefa para outra coluna (chamado via Alpine `$wire.moveTask`). */
    public function moveTask(int $taskId, string $status): void
    {
        if (! array_key_exists($status, Task::STATUSES)) {
            return;
        }

        $task = Task::find($taskId);
        if (! $task || $task->status === $status) {
            return;
        }

        $task->update(['status' => $status]);
        unset($this->columns); // invalida o cache do #[Computed] para recomputar

        Notification::make()
            ->title('Tarefa movida para "' . Task::STATUSES[$status] . '"')
            ->success()
            ->send();
    }
}

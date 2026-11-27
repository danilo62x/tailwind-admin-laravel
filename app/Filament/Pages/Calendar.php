<?php

namespace App\Filament\Pages;

use App\Models\Task;
use Carbon\Carbon;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;

class Calendar extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Aplicações';
    protected static ?string $navigationLabel = 'Calendário';
    protected static ?int $navigationSort = 3;
    protected static ?string $slug = 'calendario';
    protected static string $view = 'filament.pages.calendar';
    protected static ?string $title = 'Calendário';

    public int $year;
    public int $month;

    public function mount(): void
    {
        $this->year = (int) now()->year;
        $this->month = (int) now()->month;
    }

    public function prevMonth(): void
    {
        $d = Carbon::create($this->year, $this->month, 1)->subMonthNoOverflow();
        $this->year = (int) $d->year;
        $this->month = (int) $d->month;
        unset($this->calendar);
    }

    public function nextMonth(): void
    {
        $d = Carbon::create($this->year, $this->month, 1)->addMonthNoOverflow();
        $this->year = (int) $d->year;
        $this->month = (int) $d->month;
        unset($this->calendar);
    }

    public function goToday(): void
    {
        $this->year = (int) now()->year;
        $this->month = (int) now()->month;
        unset($this->calendar);
    }

    /** Monta a matriz do mês (semanas x dias) com as tarefas por data de prazo. */
    #[Computed]
    public function calendar(): array
    {
        $first = Carbon::create($this->year, $this->month, 1)->startOfDay();
        $gridStart = $first->copy()->startOfWeek(Carbon::MONDAY);
        $gridEnd = $first->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        /** @var Collection<string, Collection<int, Task>> $byDate */
        $byDate = Task::query()
            ->whereNotNull('due_date')
            ->whereBetween('due_date', [$gridStart->toDateString(), $gridEnd->toDateString()])
            ->orderBy('due_date')
            ->get()
            ->groupBy(fn (Task $t): string => $t->due_date->toDateString());

        $today = now()->toDateString();
        $weeks = [];
        $cursor = $gridStart->copy();

        while ($cursor <= $gridEnd) {
            $week = [];
            for ($i = 0; $i < 7; $i++) {
                $ds = $cursor->toDateString();
                $tasks = ($byDate->get($ds) ?? collect())
                    ->map(fn (Task $t): array => [
                        'title'    => $t->title,
                        'priority' => $t->priority,
                        'done'     => $t->status === 'done',
                    ])
                    ->all();

                $week[] = [
                    'day'     => (int) $cursor->day,
                    'inMonth' => (int) $cursor->month === $this->month,
                    'isToday' => $ds === $today,
                    'tasks'   => $tasks,
                ];
                $cursor->addDay();
            }
            $weeks[] = $week;
        }

        $months = [
            1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril',
            5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto',
            9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro',
        ];

        return [
            'label' => $months[$this->month] . ' ' . $this->year,
            'weeks' => $weeks,
        ];
    }
}

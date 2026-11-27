<x-filament-panels::page>
    <p class="kb-hint">Arraste os cartões entre as colunas para mudar o status — a alteração é salva na hora.</p>

    <div class="kb-board">
        @foreach (\App\Models\Task::STATUSES as $key => $label)
            <div
                class="kb-col"
                x-data
                x-on:dragover.prevent
                x-on:drop.prevent="$wire.moveTask(parseInt($event.dataTransfer.getData('taskId')), '{{ $key }}')"
            >
                <div class="kb-col-head">
                    <span class="kb-dot kb-dot-{{ $key }}"></span>
                    <span class="kb-col-title">{{ $label }}</span>
                    <span class="kb-count">{{ count($this->columns[$key] ?? []) }}</span>
                </div>

                <div class="kb-cards">
                    @forelse ($this->columns[$key] ?? [] as $task)
                        <div
                            class="kb-card"
                            draggable="true"
                            x-data
                            x-on:dragstart="$event.dataTransfer.setData('taskId', '{{ $task['id'] }}')"
                        >
                            <div class="kb-card-title">{{ $task['title'] }}</div>
                            <div class="kb-card-meta">
                                <span class="kb-badge kb-prio-{{ $task['priority'] }}">{{ $task['priority_label'] }}</span>
                                @if ($task['due'])
                                    <span class="kb-due {{ $task['overdue'] ? 'kb-due-late' : '' }}">{{ $task['due'] }}</span>
                                @endif
                            </div>
                            @if ($task['assignee'])
                                <div class="kb-assignee">{{ $task['assignee'] }}</div>
                            @endif
                        </div>
                    @empty
                        <div class="kb-empty">Sem tarefas</div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>

    <style>
        .kb-hint { font-size: .8rem; color: #667085; margin-bottom: .75rem; }
        .dark .kb-hint { color: #98a2b3; }
        .kb-board { display: grid; grid-template-columns: repeat(1, minmax(0, 1fr)); gap: 1rem; }
        @media (min-width: 768px)  { .kb-board { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 1280px) { .kb-board { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
        .kb-col { background: #f9fafb; border: 1px solid #e4e7ec; border-radius: .75rem; padding: .75rem; min-height: 8rem; }
        .dark .kb-col { background: rgba(255,255,255,.04); border-color: rgba(255,255,255,.08); }
        .kb-col-head { display: flex; align-items: center; gap: .5rem; margin-bottom: .75rem; }
        .kb-dot { width: .625rem; height: .625rem; border-radius: 9999px; flex: none; }
        .kb-dot-todo { background: #98a2b3; }
        .kb-dot-in_progress { background: #465fff; }
        .kb-dot-review { background: #f79009; }
        .kb-dot-done { background: #12b76a; }
        .kb-col-title { font-size: .875rem; font-weight: 600; color: #344054; }
        .dark .kb-col-title { color: #e4e7ec; }
        .kb-count { margin-left: auto; font-size: .75rem; background: #eaecf0; color: #475467; border-radius: 9999px; padding: .05rem .5rem; }
        .dark .kb-count { background: rgba(255,255,255,.1); color: #d0d5dd; }
        .kb-cards { display: flex; flex-direction: column; gap: .5rem; min-height: 3rem; }
        .kb-card { background: #fff; border: 1px solid #e4e7ec; border-radius: .5rem; padding: .625rem .75rem; box-shadow: 0 1px 2px rgba(16,24,40,.05); cursor: grab; }
        .kb-card:active { cursor: grabbing; }
        .dark .kb-card { background: #101828; border-color: rgba(255,255,255,.08); }
        .kb-card-title { font-size: .875rem; font-weight: 500; color: #1d2939; }
        .dark .kb-card-title { color: #f2f4f7; }
        .kb-card-meta { display: flex; align-items: center; justify-content: space-between; margin-top: .5rem; }
        .kb-badge { font-size: .688rem; font-weight: 600; border-radius: .375rem; padding: .05rem .4rem; }
        .kb-prio-low { background: #eaecf0; color: #475467; }
        .kb-prio-medium { background: #eff4ff; color: #3538cd; }
        .kb-prio-high { background: #fff4e6; color: #b54708; }
        .kb-prio-urgent { background: #fee4e2; color: #b42318; }
        .kb-due { font-size: .688rem; color: #667085; }
        .kb-due-late { color: #b42318; font-weight: 600; }
        .kb-assignee { margin-top: .375rem; font-size: .688rem; color: #667085; }
        .kb-empty { font-size: .75rem; color: #98a2b3; text-align: center; padding: 1rem 0; }
    </style>
</x-filament-panels::page>

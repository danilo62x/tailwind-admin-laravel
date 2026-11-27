<x-filament-panels::page>
    <div class="cal-wrap">
        <div class="cal-toolbar">
            <div class="cal-title">{{ $this->calendar['label'] }}</div>
            <div class="cal-nav">
                <button type="button" class="cal-btn" wire:click="prevMonth" title="Mês anterior">‹</button>
                <button type="button" class="cal-btn cal-btn-today" wire:click="goToday">Hoje</button>
                <button type="button" class="cal-btn" wire:click="nextMonth" title="Próximo mês">›</button>
            </div>
        </div>

        <div class="cal-grid cal-head">
            @foreach (['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom'] as $wd)
                <div class="cal-weekday">{{ $wd }}</div>
            @endforeach
        </div>

        @foreach ($this->calendar['weeks'] as $week)
            <div class="cal-grid">
                @foreach ($week as $day)
                    <div class="cal-cell {{ $day['inMonth'] ? '' : 'cal-out' }} {{ $day['isToday'] ? 'cal-today' : '' }}">
                        <div class="cal-daynum">{{ $day['day'] }}</div>
                        <div class="cal-events">
                            @foreach ($day['tasks'] as $t)
                                <div class="cal-chip cal-chip-{{ $t['priority'] }} {{ $t['done'] ? 'cal-chip-done' : '' }}" title="{{ $t['title'] }}">
                                    {{ $t['title'] }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>

    <style>
        .cal-wrap { background: #fff; border: 1px solid #e4e7ec; border-radius: .75rem; padding: 1rem; }
        .dark .cal-wrap { background: #101828; border-color: rgba(255,255,255,.08); }
        .cal-toolbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem; }
        .cal-title { font-size: 1.05rem; font-weight: 600; color: #1d2939; }
        .dark .cal-title { color: #f2f4f7; }
        .cal-nav { display: flex; gap: .375rem; }
        .cal-btn { min-width: 2rem; height: 2rem; padding: 0 .625rem; border: 1px solid #e4e7ec; border-radius: .5rem; background: #fff; color: #344054; font-size: .875rem; cursor: pointer; line-height: 1; }
        .cal-btn:hover { background: #f9fafb; }
        .dark .cal-btn { background: transparent; border-color: rgba(255,255,255,.12); color: #e4e7ec; }
        .dark .cal-btn:hover { background: rgba(255,255,255,.06); }
        .cal-btn-today { font-weight: 600; }
        .cal-grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: .375rem; }
        .cal-head { margin-bottom: .375rem; }
        .cal-weekday { text-align: center; font-size: .75rem; font-weight: 600; color: #667085; padding: .25rem 0; }
        .dark .cal-weekday { color: #98a2b3; }
        .cal-grid + .cal-grid { margin-top: .375rem; }
        .cal-cell { min-height: 6.25rem; border: 1px solid #eaecf0; border-radius: .5rem; padding: .375rem; background: #fff; overflow: hidden; }
        .dark .cal-cell { background: rgba(255,255,255,.02); border-color: rgba(255,255,255,.06); }
        .cal-out { background: #f9fafb; }
        .dark .cal-out { background: rgba(255,255,255,.01); }
        .cal-out .cal-daynum { color: #98a2b3; }
        .cal-today { border-color: #465fff; box-shadow: 0 0 0 1px #465fff inset; }
        .cal-daynum { font-size: .8rem; font-weight: 600; color: #344054; margin-bottom: .25rem; }
        .dark .cal-daynum { color: #e4e7ec; }
        .cal-events { display: flex; flex-direction: column; gap: .2rem; }
        .cal-chip { font-size: .688rem; line-height: 1.2; padding: .1rem .35rem; border-radius: .3rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .cal-chip-low { background: #eaecf0; color: #475467; }
        .cal-chip-medium { background: #eff4ff; color: #3538cd; }
        .cal-chip-high { background: #fff4e6; color: #b54708; }
        .cal-chip-urgent { background: #fee4e2; color: #b42318; }
        .cal-chip-done { text-decoration: line-through; opacity: .6; }
    </style>
</x-filament-panels::page>

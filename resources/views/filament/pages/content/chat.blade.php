<x-filament-panels::page>
    <div class="space-y-6" x-data="chatApp">
        <div>
            <h1 class="text-title-sm font-bold text-heading">Chat</h1>
            <p class="mt-1 text-sm text-muted">Converse com seu time em um só lugar (demo).</p>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Lista de conversas --}}
            <aside class="surface-card rounded-2xl border shadow-theme-sm lg:col-span-4 xl:col-span-3">
                <div class="border-b border-themed p-3">
                    <input
                        x-model="q"
                        placeholder="Buscar conversa..."
                        class="h-9 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900"
                    />
                </div>
                <div class="chat-list">
                    <template x-for="c in filtered" :key="c.id">
                        <button
                            type="button"
                            x-on:click="active = c.id"
                            :class="c.id === active ? 'chat-item-active' : ''"
                            class="chat-item"
                        >
                            <span class="chat-avatar" :style="'background:' + c.color" x-text="c.initials"></span>
                            <span class="chat-item-body">
                                <span class="chat-item-row">
                                    <span class="chat-name" x-text="c.name"></span>
                                    <span class="chat-time-sm" x-text="c.time"></span>
                                </span>
                                <span class="chat-item-row">
                                    <span class="chat-last" x-text="c.last"></span>
                                    <span x-show="c.unread > 0" class="chat-unread" x-text="c.unread"></span>
                                </span>
                            </span>
                        </button>
                    </template>
                </div>
            </aside>

            {{-- Thread da conversa --}}
            <section class="surface-card chat-panel rounded-2xl border shadow-theme-sm lg:col-span-8 xl:col-span-9">
                <div class="chat-panel-head border-b border-themed">
                    <span class="chat-avatar" :style="'background:' + current.color" x-text="current.initials"></span>
                    <div>
                        <div class="chat-name" x-text="current.name"></div>
                        <div class="chat-status">online agora</div>
                    </div>
                </div>

                <div class="chat-thread" x-ref="thread">
                    <template x-for="(m, i) in current.messages" :key="i">
                        <div :class="m.me ? 'chat-row chat-row-me' : 'chat-row'">
                            <div :class="m.me ? 'chat-bubble chat-bubble-me' : 'chat-bubble chat-bubble-them'">
                                <span x-text="m.text"></span>
                                <span class="chat-btime" x-text="m.time"></span>
                            </div>
                        </div>
                    </template>
                </div>

                <form class="chat-compose border-t border-themed" x-on:submit.prevent="send()">
                    <input
                        x-model="draft"
                        placeholder="Escreva uma mensagem..."
                        class="h-10 flex-1 rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900"
                    />
                    <button type="submit" class="inline-flex h-10 items-center rounded-lg bg-brand-500 px-4 text-sm font-medium text-white hover:bg-brand-600">
                        Enviar
                    </button>
                </form>
            </section>
        </div>
    </div>

    <style>
        .chat-list { max-height: 30rem; overflow-y: auto; }
        .chat-item { display: flex; width: 100%; align-items: center; gap: .75rem; padding: .75rem; text-align: left; border: 0; background: transparent; cursor: pointer; }
        .chat-item:hover { background: rgba(0,0,0,.03); }
        .dark .chat-item:hover { background: rgba(255,255,255,.05); }
        .chat-item-active { background: rgba(70,95,255,.08); }
        .dark .chat-item-active { background: rgba(255,255,255,.06); }
        .chat-avatar { display: inline-flex; align-items: center; justify-content: center; width: 2.25rem; height: 2.25rem; border-radius: 9999px; color: #fff; font-size: .75rem; font-weight: 600; flex: none; }
        .chat-item-body { min-width: 0; flex: 1; }
        .chat-item-row { display: flex; align-items: center; justify-content: space-between; gap: .5rem; }
        .chat-name { font-size: .875rem; font-weight: 600; color: #1d2939; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .dark .chat-name { color: #f2f4f7; }
        .chat-time-sm { font-size: .688rem; color: #98a2b3; flex: none; }
        .chat-last { margin-top: .1rem; font-size: .75rem; color: #667085; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .chat-unread { display: inline-flex; align-items: center; justify-content: center; min-width: 1.15rem; height: 1.15rem; padding: 0 .3rem; border-radius: 9999px; background: #465fff; color: #fff; font-size: .625rem; font-weight: 700; flex: none; }
        .chat-panel { display: flex; flex-direction: column; min-height: 32rem; }
        .chat-panel-head { display: flex; align-items: center; gap: .75rem; padding: 1rem; }
        .chat-status { font-size: .75rem; color: #12b76a; }
        .chat-thread { flex: 1; display: flex; flex-direction: column; gap: .625rem; padding: 1rem; overflow-y: auto; }
        .chat-row { display: flex; justify-content: flex-start; }
        .chat-row-me { justify-content: flex-end; }
        .chat-bubble { max-width: 75%; padding: .5rem .75rem; border-radius: .875rem; font-size: .875rem; line-height: 1.35; }
        .chat-bubble-them { background: #f2f4f7; color: #1d2939; border-bottom-left-radius: .25rem; }
        .dark .chat-bubble-them { background: rgba(255,255,255,.08); color: #f2f4f7; }
        .chat-bubble-me { background: #465fff; color: #fff; border-bottom-right-radius: .25rem; }
        .chat-btime { display: block; margin-top: .2rem; font-size: .625rem; opacity: .7; text-align: right; }
        .chat-compose { display: flex; align-items: center; gap: .5rem; padding: .75rem; }
    </style>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('chatApp', () => ({
                q: '',
                active: 1,
                draft: '',
                convos: [
                    { id: 1, name: 'Marina Costa', initials: 'MC', color: '#465fff', time: '09:24', unread: 0, last: 'Perfeito, subo hoje.', messages: [
                        { me: false, text: 'Oi! Conseguiu revisar o dashboard?', time: '09:18' },
                        { me: true,  text: 'Consegui sim, ficou otimo.', time: '09:20' },
                        { me: false, text: 'Perfeito, subo hoje.', time: '09:24' },
                    ] },
                    { id: 2, name: 'Rafael Lima', initials: 'RL', color: '#12b76a', time: 'Ontem', unread: 2, last: 'Te mando o link do PR.', messages: [
                        { me: false, text: 'O deploy quebrou de novo?', time: 'Ontem 17:02' },
                        { me: false, text: 'Te mando o link do PR.', time: 'Ontem 17:03' },
                    ] },
                    { id: 3, name: 'Julia Santos', initials: 'JS', color: '#f79009', time: 'Seg', unread: 0, last: 'Fechado, obrigada!', messages: [
                        { me: true,  text: 'A campanha de e-mail esta pronta.', time: 'Seg 11:40' },
                        { me: false, text: 'Fechado, obrigada!', time: 'Seg 11:45' },
                    ] },
                ],
                get filtered() {
                    const q = this.q.trim().toLowerCase();
                    if (!q) return this.convos;
                    return this.convos.filter(c => c.name.toLowerCase().includes(q) || c.last.toLowerCase().includes(q));
                },
                get current() {
                    return this.convos.find(c => c.id === this.active) || this.convos[0];
                },
                send() {
                    const text = this.draft.trim();
                    if (!text) return;
                    this.current.messages.push({ me: true, text, time: 'agora' });
                    this.current.last = text;
                    this.draft = '';
                    this.$nextTick(() => {
                        const el = this.$refs.thread;
                        if (el) el.scrollTop = el.scrollHeight;
                    });
                },
            }));
        });
    </script>
</x-filament-panels::page>

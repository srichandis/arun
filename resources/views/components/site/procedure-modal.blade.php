@props(['procedures'])

@php
    $items = $procedures->map(fn ($p) => [
        'id' => $p->id,
        'title' => $p->title,
        'category' => $p->category,
        'description' => $p->description,
        'procedureTime' => $p->procedure_time,
        'anesthesia' => $p->anesthesia,
        'recoveryTime' => $p->recovery_time,
        'benefits' => $p->benefits,
    ])->all();
@endphp

<div
    x-data="{ id: null, items: @js($items), get current() { return this.items.find(i => i.id === this.id) || null } }"
    @open-procedure.window="id = $event.detail.id"
    @keydown.escape.window="id = null"
    x-show="id"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm animate-fadeIn"
>
    <template x-if="current">
        <div class="relative w-full max-w-xl bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-200">
            <div class="bg-gradient-to-r from-slate-900 to-[#0D2238] text-white p-6 relative">
                <button
                    type="button"
                    @click="id = null"
                    class="absolute top-5 right-5 text-slate-300 hover:text-white p-1.5 rounded-full hover:bg-white/10 transition"
                    aria-label="Close"
                >
                    <x-lucide-x class="w-5 h-5" />
                </button>
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-rose-500/20 text-rose-300 text-xs font-semibold mb-2 border border-rose-500/30" x-text="current.category"></span>
                <h2 class="text-2xl font-bold font-display text-white" x-text="current.title"></h2>
            </div>

            <div class="p-6 max-h-[70vh] overflow-y-auto space-y-5">
                <p class="text-slate-700 text-sm sm:text-base leading-relaxed" x-text="current.description"></p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 text-center">
                        <x-lucide-clock class="w-4 h-4 text-rose-600 mx-auto mb-1" />
                        <div class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Procedure Time</div>
                        <div class="text-xs font-bold text-slate-800 mt-0.5" x-text="current.procedureTime"></div>
                    </div>
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 text-center">
                        <x-lucide-shield-check class="w-4 h-4 text-rose-600 mx-auto mb-1" />
                        <div class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Anesthesia</div>
                        <div class="text-xs font-bold text-slate-800 mt-0.5" x-text="current.anesthesia"></div>
                    </div>
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 text-center">
                        <x-lucide-heart-pulse class="w-4 h-4 text-rose-600 mx-auto mb-1" />
                        <div class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Recovery</div>
                        <div class="text-xs font-bold text-slate-800 mt-0.5" x-text="current.recoveryTime"></div>
                    </div>
                </div>

                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-rose-800 mb-3">Key Clinical Benefits</h3>
                    <ul class="space-y-2">
                        <template x-for="(benefit, idx) in current.benefits" :key="idx">
                            <li class="flex items-start gap-2.5 text-sm text-slate-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-600 mt-2 flex-shrink-0"></span>
                                <span x-text="benefit"></span>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>

            <div class="p-5 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3">
                <button type="button" @click="id = null" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                    Close
                </button>
                <button
                    type="button"
                    x-data
                    @click="id = null; $dispatch('open-appointment', { conditionTitle: current.title })"
                    class="w-full sm:w-auto px-5 py-2.5 bg-rose-700 hover:bg-rose-800 text-white rounded-lg text-sm font-semibold flex items-center justify-center gap-2 shadow transition"
                >
                    <span>Book Consultation for this Procedure</span>
                    <x-lucide-arrow-right class="w-4 h-4" />
                </button>
            </div>
        </div>
    </template>
</div>

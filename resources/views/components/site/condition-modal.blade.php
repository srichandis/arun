@props(['conditions'])

@php
    $items = $conditions->map(fn ($c) => [
        'id' => $c->id,
        'title' => $c->title,
        'image' => $c->image,
        'overview' => $c->overview,
        'symptoms' => $c->symptoms,
        'treatments' => $c->treatments,
    ])->all();
@endphp

<div
    x-data="{ id: null, items: @js($items), get current() { return this.items.find(i => i.id === this.id) || null } }"
    @open-condition.window="id = $event.detail.id"
    @keydown.escape.window="id = null"
    x-show="id"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm animate-fadeIn"
>
    <template x-if="current">
        <div class="relative w-full max-w-2xl bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-200">
            <div class="relative h-48 sm:h-56 overflow-hidden">
                <img :src="current.image" :alt="current.title" class="w-full h-full object-cover" />
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/50 to-transparent"></div>
                <button
                    type="button"
                    @click="id = null"
                    class="absolute top-4 right-4 text-white bg-slate-900/60 hover:bg-slate-900 p-1.5 rounded-full transition"
                    aria-label="Close"
                >
                    <x-lucide-x class="w-5 h-5" />
                </button>
                <div class="absolute bottom-4 left-6 right-6">
                    <span class="text-xs font-bold uppercase tracking-widest text-rose-400">Vascular Condition Guide</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-white font-display" x-text="current.title"></h2>
                </div>
            </div>

            <div class="p-6 max-h-[65vh] overflow-y-auto space-y-5">
                <p class="text-slate-700 text-sm sm:text-base leading-relaxed" x-text="current.overview"></p>

                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-rose-700 mb-2.5">Common Signs &amp; Symptoms</h3>
                    <ul class="space-y-2">
                        <template x-for="(symptom, idx) in current.symptoms" :key="idx">
                            <li class="flex items-start gap-2 text-sm text-slate-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-600 mt-2 flex-shrink-0"></span>
                                <span x-text="symptom"></span>
                            </li>
                        </template>
                    </ul>
                </div>

                <div class="bg-rose-50/50 border border-rose-100 rounded-xl p-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-rose-800 mb-2.5">Expert Treatment Options</h3>
                    <ul class="space-y-2">
                        <template x-for="(treatment, idx) in current.treatments" :key="idx">
                            <li class="flex items-start gap-2 text-sm text-slate-800">
                                <x-lucide-circle-check class="w-4 h-4 text-rose-600 mt-0.5 flex-shrink-0" />
                                <span class="font-medium" x-text="treatment"></span>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>

            <div class="p-5 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3">
                <button type="button" @click="id = null" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                    Close Window
                </button>
                <button
                    type="button"
                    x-data
                    @click="id = null; $dispatch('open-appointment', { conditionTitle: current.title })"
                    class="w-full sm:w-auto px-5 py-2.5 bg-rose-700 hover:bg-rose-800 text-white rounded-lg text-sm font-semibold flex items-center justify-center gap-2 shadow transition"
                >
                    <span>Consult for <span x-text="current.title"></span></span>
                    <x-lucide-arrow-right class="w-4 h-4" />
                </button>
            </div>
        </div>
    </template>
</div>

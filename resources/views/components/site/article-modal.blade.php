@props(['articles'])

@php
    $items = $articles->map(fn ($a) => [
        'id' => $a->id,
        'title' => $a->title,
        'date' => $a->date,
        'category' => $a->category,
        'readTime' => $a->read_time,
        'thumbnail' => $a->thumbnail,
        'summary' => $a->summary,
        'content' => $a->content,
    ])->all();
@endphp

<div
    x-data="{ id: null, items: @js($items), get current() { return this.items.find(i => i.id === this.id) || null } }"
    @open-article.window="id = $event.detail.id"
    @keydown.escape.window="id = null"
    x-show="id"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm animate-fadeIn"
>
    <template x-if="current">
        <div class="relative w-full max-w-2xl bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-200">
            <div class="relative h-48 overflow-hidden">
                <img :src="current.thumbnail" :alt="current.title" class="w-full h-full object-cover" />
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>
                <button
                    type="button"
                    @click="id = null"
                    class="absolute top-4 right-4 text-white bg-slate-900/60 hover:bg-slate-900 p-1.5 rounded-full transition"
                    aria-label="Close"
                >
                    <x-lucide-x class="w-5 h-5" />
                </button>
                <div class="absolute bottom-4 left-6 right-6">
                    <div class="flex items-center gap-3 text-xs text-rose-300 mb-1 font-semibold">
                        <span class="bg-rose-600 text-white px-2 py-0.5 rounded text-[11px]" x-text="current.category"></span>
                        <span x-text="current.date"></span>
                        <span x-text="current.readTime"></span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-bold text-white font-display" x-text="current.title"></h2>
                </div>
            </div>

            <div class="p-6 max-h-[60vh] overflow-y-auto space-y-4">
                <p class="text-base text-slate-800 font-medium italic bg-slate-50 border-l-4 border-rose-600 p-3.5 rounded-r-lg" x-text="'\u201C' + current.summary + '\u201D'"></p>

                <div class="space-y-3 text-sm sm:text-base text-slate-700 leading-relaxed">
                    <template x-for="(paragraph, idx) in current.content" :key="idx">
                        <p x-text="paragraph"></p>
                    </template>
                </div>

                <div class="pt-4 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
                    <span>Authored by Dr. Arun Kumar A, Vascular Surgeon</span>
                    <span class="flex items-center gap-1 text-rose-700 font-medium">
                        <x-lucide-book-open class="w-3.5 h-3.5" />
                        Clinical Patient Education Series
                    </span>
                </div>
            </div>

            <div class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
                <button type="button" @click="id = null" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                    Close Article
                </button>
                <button
                    type="button"
                    x-data
                    @click="id = null; $dispatch('open-appointment', { conditionTitle: '' })"
                    class="px-4 py-2 bg-rose-700 hover:bg-rose-800 text-white rounded-lg text-xs font-semibold flex items-center gap-1.5 shadow transition"
                >
                    <span>Ask Dr. Arun About This</span>
                    <x-lucide-arrow-right class="w-3.5 h-3.5" />
                </button>
            </div>
        </div>
    </template>
</div>

<?php

use App\Models\Article;
use Livewire\Volt\Component;
use Livewire\Attributes\Title;

new #[Title('Insights & Patient Education | Dr. Arun Kumar A')] class extends Component
{
    public function with(): array
    {
        return [
            'articles' => Article::orderBy('id')->get(),
        ];
    }
}; ?>

<div>
    <x-site.navbar page="insights" active-section="insights" />

    <main class="flex-1">
        <!-- Page Banner -->
        <section class="relative bg-slate-950 overflow-hidden">
            <img
                src="{{ asset('assets/images/active_runner_legs_1789708081459.jpg') }}"
                alt=""
                aria-hidden="true"
                class="absolute inset-0 w-full h-full object-cover object-center opacity-25"
            />
            <div class="absolute inset-0 bg-slate-950/60"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
                <div class="max-w-2xl space-y-5">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-rose-950/80 border border-rose-800/50 rounded-full backdrop-blur">
                        <span class="text-rose-400 text-xs sm:text-sm font-bold tracking-[0.14em] uppercase">Insights &amp; Education</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-white font-display leading-[1.1]">
                        Education. Awareness. Better Decisions.
                    </h1>
                    <p class="text-base sm:text-lg text-slate-300 leading-relaxed">
                        Articles and videos from Dr. Arun Kumar A's clinical practice — written for patients who want to understand their condition, and for fellow professionals following the evidence.
                    </p>
                </div>
            </div>
        </section>

        <!-- Articles -->
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                @foreach (['For Patients', 'For Medical Professionals', 'Videos'] as $category)
                    @php
                        $categoryArticles = $articles->where('category', $category);
                    @endphp

                    @if ($categoryArticles->isNotEmpty())
                        <div class="@if (!$loop->first) mt-14 @endif">
                            <div class="flex items-center gap-3 mb-6 pb-3 border-b border-slate-100">
                                <h2 class="text-xl sm:text-2xl font-bold font-display text-slate-900">{{ $category }}</h2>
                                <span class="text-xs font-semibold text-slate-400 bg-slate-100 px-2.5 py-1 rounded-full">{{ $categoryArticles->count() }} {{ $category === 'Videos' ? Str::plural('video', $categoryArticles->count()) : Str::plural('article', $categoryArticles->count()) }}</span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach ($categoryArticles as $article)
                                    <div
                                        x-data
                                        @click="$dispatch('open-article', { id: @js($article->id) })"
                                        class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-xl hover:border-rose-200 transition-all duration-300 flex flex-col cursor-pointer"
                                    >
                                        <div class="relative h-44 overflow-hidden bg-slate-100">
                                            <img
                                                src="{{ $article->thumbnail }}"
                                                alt="{{ $article->title }}"
                                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                            />
                                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-60"></div>
                                            <span class="absolute top-3 left-3 bg-rose-600 text-white px-2.5 py-0.5 rounded text-[11px] font-semibold">{{ $article->category }}</span>
                                        </div>

                                        <div class="p-5 flex-1 flex flex-col">
                                            <div class="flex items-center gap-3 text-xs text-slate-400 font-medium">
                                                <span>{{ $article->date }}</span>
                                                <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                                <span>{{ $article->read_time }}</span>
                                            </div>

                                            <h3 class="mt-2 text-base sm:text-lg font-bold text-slate-900 font-display group-hover:text-rose-700 transition leading-snug">
                                                {{ $article->title }}
                                            </h3>
                                            <p class="mt-2 text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-3 flex-1">
                                                {{ $article->summary }}
                                            </p>

                                            <span class="mt-4 pt-4 border-t border-slate-100 inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-rose-700 group-hover:text-rose-800">
                                                {{ $category === 'Videos' ? 'Watch Video' : 'Read Article' }}
                                                <x-lucide-arrow-right class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" />
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </section>

        <!-- Education Philosophy -->
        <section class="bg-[#0D2238] text-white py-16 relative overflow-hidden">
            <div class="absolute inset-0 opacity-5 pointer-events-none">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="insights-grid" width="40" height="40" patternUnits="userSpaceOnUse">
                            <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5" />
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#insights-grid)" />
                </svg>
            </div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl space-y-3 mb-10">
                    <span class="text-slate-300 text-xs sm:text-sm font-bold tracking-[0.16em] uppercase block">Why It Matters</span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold font-display leading-tight">An informed patient makes better decisions</h2>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                        Every article here comes from questions real patients ask in clinic — translated into plain language, without losing clinical accuracy.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ([
                        ['icon' => 'target', 'title' => 'Plain Language', 'desc' => 'Complex vascular concepts explained clearly — no jargon without explanation.'],
                        ['icon' => 'evidence-based', 'title' => 'Evidence First', 'desc' => 'Content reflects current international guidelines and peer-reviewed research.'],
                        ['icon' => 'personalised-care', 'title' => 'Patient Questions', 'desc' => 'Topics come directly from consultations — the things patients actually want to know.'],
                        ['icon' => 'minimally-invasive', 'title' => 'Balanced View', 'desc' => 'Honest discussion of what treatment can and cannot achieve — including doing nothing.'],
                    ] as $value)
                        <div class="bg-white/5 border border-white/10 rounded-2xl p-6 hover:bg-white/10 transition">
                            <div class="w-11 h-11 rounded-xl bg-rose-950/80 border border-rose-800/50 flex items-center justify-center mb-4">
                                <x-medical-icon :name="$value['icon']" class="w-5 h-5 text-rose-400" />
                            </div>
                            <h3 class="text-base font-bold font-display text-white">{{ $value['title'] }}</h3>
                            <p class="mt-2 text-xs sm:text-sm text-slate-300 leading-relaxed">{{ $value['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Stay Informed -->
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="rounded-3xl bg-slate-50/70 border border-slate-200 p-8 sm:p-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                    <div class="max-w-xl space-y-2">
                        <h2 class="text-2xl sm:text-3xl font-bold font-display text-slate-900 leading-tight">Have a question for the clinic?</h2>
                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                            New articles are added regularly from real clinical questions. If there's a topic you'd like explained — or a concern you'd like evaluated — get in touch.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 flex-shrink-0">
                        <a href="https://www.youtube.com/@ArunKumar-arukum04-vascular" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-3 bg-white hover:bg-slate-50 text-slate-800 border border-slate-300 rounded-xl text-sm font-semibold transition shadow-xs">
                            <svg class="w-4 h-4 fill-[#FF0000]" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            <span>YouTube Channel</span>
                        </a>
                        <button type="button" x-data @click="$dispatch('open-appointment')" class="inline-flex items-center gap-2 px-6 py-3 bg-rose-700 hover:bg-rose-800 text-white rounded-xl text-sm font-semibold transition shadow-md active:scale-95 cursor-pointer">
                            <x-lucide-calendar class="w-4 h-4" />
                            <span>Ask Dr. Arun</span>
                            <x-lucide-arrow-right class="w-4 h-4 ml-0.5" />
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <x-site.consultation-banner />
    </main>

    <x-site.footer />

    <x-site.whatsapp-button />

    <livewire:site.appointment-modal />
    <x-site.article-modal :articles="$articles" />
</div>

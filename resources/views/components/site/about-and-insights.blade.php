@props(['articles'])

<section id="about" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-6 bg-slate-50/70 rounded-3xl border border-slate-200/90 overflow-hidden shadow-xs hover:shadow-md transition p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <span class="text-rose-700 text-xs sm:text-sm font-bold tracking-[0.14em] uppercase block mb-2">
                        About Dr. Arun Kumar A
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-bold font-display text-slate-900 leading-tight">
                        Dedicated to advancing vascular care
                    </h2>
                    <p class="mt-4 text-sm sm:text-base text-slate-600 leading-relaxed">
                        Dr. Arun Kumar A is a vascular and endovascular surgeon based in Bengaluru, with expertise in the management of arterial and venous conditions. His focus is on providing evidence-based, patient-centred care using modern endovascular and surgical techniques.
                    </p>
                </div>

                <div class="mt-6 pt-6 border-t border-slate-200/80 grid grid-cols-1 sm:grid-cols-12 gap-6 items-center">
                    <div class="sm:col-span-6">
                        <button type="button" x-data @click="$dispatch('open-profile')" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white hover:bg-rose-50 text-rose-700 border border-rose-300 rounded-lg text-sm font-semibold transition shadow-2xs hover:border-rose-400 cursor-pointer">
                            <span>Read Full Profile</span>
                            <x-lucide-arrow-right class="w-4 h-4" />
                        </button>
                    </div>

                    <div class="sm:col-span-6">
                        <div class="rounded-2xl overflow-hidden shadow-sm border-2 border-white aspect-[4/3]">
                            <img
                                src="{{ asset('assets/images/surgeon_operating_1789708059508.jpg') }}"
                                alt="Dr. Arun Kumar A operating in theater"
                                class="w-full h-full object-cover"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <div id="insights" x-data="{ tab: 'For Patients' }" class="lg:col-span-6 bg-slate-50/70 rounded-3xl border border-slate-200/90 overflow-hidden shadow-xs hover:shadow-md transition p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <span class="text-rose-700 text-xs sm:text-sm font-bold tracking-[0.14em] uppercase block">
                            Insights from Dr. Arun
                        </span>
                        <a href="{{ route('insights') }}" class="inline-flex items-center gap-1 text-xs sm:text-sm font-semibold text-rose-700 hover:text-rose-800 transition">
                            <span>View All Articles</span>
                            <x-lucide-arrow-right class="w-3.5 h-3.5" />
                        </a>
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-bold font-display text-slate-900 leading-tight mt-1">
                        Education. Awareness. Better Decisions.
                    </h2>

                    <div class="flex items-center space-x-6 border-b border-slate-200 mt-5 text-xs sm:text-sm">
                        @foreach (['For Patients', 'For Medical Professionals', 'Videos'] as $tab)
                            <button
                                type="button"
                                @click="tab = '{{ $tab }}'"
                                :class="tab === '{{ $tab }}' ? 'text-rose-700' : 'text-slate-500 hover:text-slate-800'"
                                class="pb-2.5 font-semibold transition cursor-pointer relative"
                            >
                                {{ $tab }}
                                <span class="absolute bottom-0 left-0 right-0 h-0.5 bg-rose-700 rounded-full" :class="tab === '{{ $tab }}' ? '' : 'hidden'"></span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6 space-y-3">
                    @foreach ($articles as $article)
                        <div
                            x-show="tab === '{{ $article->category }}'"
                            @click="$dispatch('open-article', { id: @js($article->id) })"
                            class="p-2.5 sm:p-3 rounded-2xl bg-white border border-slate-200/80 hover:border-rose-300 hover:shadow-xs transition flex items-center gap-4 cursor-pointer group"
                        >
                            <div class="w-16 h-16 sm:w-18 sm:h-18 rounded-xl overflow-hidden bg-slate-100 flex-shrink-0 border border-slate-100">
                                <img
                                    src="{{ $article->thumbnail }}"
                                    alt="{{ $article->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                />
                            </div>

                            <div class="flex-1 min-w-0">
                                <h3 class="text-xs sm:text-sm font-bold text-slate-900 group-hover:text-rose-700 transition leading-snug line-clamp-2">
                                    {{ $article->title }}
                                </h3>
                                <p class="text-[11px] sm:text-xs text-slate-400 mt-1 font-medium">
                                    {{ $article->date }}
                                </p>
                            </div>

                            <x-lucide-arrow-right class="w-4 h-4 text-slate-400 group-hover:text-rose-700 group-hover:translate-x-1 transition flex-shrink-0 mr-1" />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

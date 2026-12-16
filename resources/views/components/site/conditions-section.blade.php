@props(['conditions'])

<section id="conditions" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 pb-4 border-b border-slate-100">
            <div>
                <span class="text-rose-700 text-xs sm:text-sm font-bold tracking-[0.14em] uppercase block mb-2">
                    Common Vascular Conditions
                </span>
                <h2 class="text-3xl sm:text-4xl font-bold font-display text-slate-900 tracking-tight">
                    When your blood vessels need expert attention
                </h2>
            </div>
            <a
                href="{{ route('conditions') }}"
                class="inline-flex items-center gap-1.5 text-rose-700 hover:text-rose-800 text-sm font-semibold mt-4 md:mt-0 transition group cursor-pointer"
            >
                <span>View All Conditions</span>
                <x-lucide-arrow-right class="w-4 h-4 group-hover:translate-x-1 transition-transform" />
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($conditions as $condition)
                <div
                    x-data
                    @click="$dispatch('open-condition', { id: @js($condition->id) })"
                    class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-xl hover:border-rose-200 transition-all duration-300 flex flex-col cursor-pointer"
                >
                    <div class="relative h-44 overflow-hidden bg-slate-100">
                        <img
                            src="{{ $condition->image }}"
                            alt="{{ $condition->title }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        />
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-60"></div>

                        <div class="absolute -bottom-4 left-5 w-10 h-10 rounded-full bg-rose-700 text-white flex items-center justify-center shadow-md border-2 border-white group-hover:bg-rose-800 transition">
                            <x-medical-icon :name="$condition->icon_type" class="w-5 h-5 text-white" />
                        </div>
                    </div>

                    <div class="p-5 pt-7 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 font-display group-hover:text-rose-700 transition leading-snug">
                                {{ $condition->title }}
                            </h3>
                            <p class="mt-2 text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-3">
                                {{ $condition->description }}
                            </p>
                        </div>

                        <div class="pt-4 mt-4 border-t border-slate-100 flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-rose-700 group-hover:text-rose-800">
                            <span>Learn More</span>
                            <x-lucide-arrow-right class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" />
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

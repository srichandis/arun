@props(['procedures'])

<section id="procedures" class="py-16 bg-slate-50/50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 pb-4 border-b border-slate-200">
            <div>
                <span class="text-rose-700 text-xs sm:text-sm font-bold tracking-[0.14em] uppercase block mb-2">
                    Vascular Procedures
                </span>
                <h2 class="text-3xl sm:text-4xl font-bold font-display text-slate-900 tracking-tight">
                    Modern solutions. Proven outcomes.
                </h2>
            </div>
            <a
                href="{{ route('procedures') }}"
                class="inline-flex items-center gap-1.5 text-rose-700 hover:text-rose-800 text-sm font-semibold mt-4 md:mt-0 transition group cursor-pointer"
            >
                <span>View All Procedures</span>
                <x-lucide-arrow-right class="w-4 h-4 group-hover:translate-x-1 transition-transform" />
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 divide-y md:divide-y-0 md:divide-x divide-slate-200 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            @foreach ($procedures as $procedure)
                <div
                    x-data
                    @click="$dispatch('open-procedure', { id: @js($procedure->id) })"
                    class="p-6 text-center flex flex-col items-center justify-between hover:bg-rose-50/30 transition-all duration-200 cursor-pointer group"
                >
                    <div class="mb-4 p-3 rounded-2xl bg-rose-50/50 group-hover:bg-rose-100/70 transition">
                        <x-medical-icon :name="$procedure->icon_type" class="w-10 h-10 text-rose-700" />
                    </div>

                    <h3 class="text-sm font-bold text-slate-900 group-hover:text-rose-700 transition leading-snug">
                        {{ $procedure->title }}
                    </h3>

                    <span class="mt-3 text-[11px] font-semibold text-rose-700 opacity-0 group-hover:opacity-100 transition flex items-center gap-0.5">
                        Details <x-lucide-arrow-right class="w-3 h-3" />
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</section>

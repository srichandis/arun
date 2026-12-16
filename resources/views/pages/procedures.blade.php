<?php

use App\Models\Procedure;
use Livewire\Volt\Component;
use Livewire\Attributes\Title;

new #[Title('Vascular Procedures & Treatments | Dr. Arun Kumar A')] class extends Component
{
    public function with(): array
    {
        return [
            'procedures' => Procedure::all(),
        ];
    }
}; ?>

<div>
    <x-site.navbar page="procedures" active-section="procedures" />

    <main class="flex-1">
        <!-- Page Banner -->
        <section class="relative bg-slate-950 overflow-hidden">
            <img
                src="{{ asset('assets/images/surgeon_operating_1789708059508.jpg') }}"
                alt=""
                aria-hidden="true"
                class="absolute inset-0 w-full h-full object-cover object-center opacity-25"
            />
            <div class="absolute inset-0 bg-slate-950/60"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
                <div class="max-w-2xl space-y-5">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-rose-950/80 border border-rose-800/50 rounded-full backdrop-blur">
                        <span class="text-rose-400 text-xs sm:text-sm font-bold tracking-[0.14em] uppercase">Procedures &amp; Treatments</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-white font-display leading-[1.1]">
                        Modern solutions. Proven outcomes.
                    </h1>
                    <p class="text-base sm:text-lg text-slate-300 leading-relaxed">
                        From laser vein therapy to complex arterial reconstruction — every procedure is chosen for its durability and recovery profile, always starting with the least invasive effective option.
                    </p>
                </div>
            </div>
        </section>

        <!-- Procedures by Category -->
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                @foreach ($procedures->groupBy('category') as $category => $categoryProcedures)
                    <div class="@if (!$loop->first) mt-14 @endif">
                        <div class="flex items-center gap-3 mb-6 pb-3 border-b border-slate-100">
                            <h2 class="text-xl sm:text-2xl font-bold font-display text-slate-900">{{ $category }}</h2>
                            <span class="text-xs font-semibold text-slate-400 bg-slate-100 px-2.5 py-1 rounded-full">{{ $categoryProcedures->count() }} {{ Str::plural('procedure', $categoryProcedures->count()) }}</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach ($categoryProcedures as $procedure)
                                <div
                                    x-data
                                    @click="$dispatch('open-procedure', { id: @js($procedure->id) })"
                                    class="group bg-white rounded-2xl border border-slate-200 p-6 shadow-xs hover:shadow-xl hover:border-rose-200 transition-all duration-300 flex flex-col sm:flex-row gap-5 cursor-pointer {{ $categoryProcedures->count() === 1 ? 'md:col-span-2' : '' }}"
                                >
                                    <div class="flex-shrink-0">
                                        <div class="w-14 h-14 rounded-2xl bg-rose-50/70 border border-rose-100 flex items-center justify-center group-hover:bg-rose-100/70 transition">
                                            <x-medical-icon :name="$procedure->icon_type" class="w-7 h-7 text-rose-700" />
                                        </div>
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-lg font-bold text-slate-900 font-display group-hover:text-rose-700 transition leading-snug">
                                            {{ $procedure->title }}
                                        </h3>
                                        <p class="mt-2 text-sm text-slate-600 leading-relaxed line-clamp-3">
                                            {{ $procedure->description }}
                                        </p>

                                        <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-slate-500">
                                            <span class="inline-flex items-center gap-1.5">
                                                <x-lucide-clock class="w-3.5 h-3.5 text-rose-600" />
                                                {{ $procedure->procedure_time }}
                                            </span>
                                            <span class="inline-flex items-center gap-1.5">
                                                <x-lucide-shield-check class="w-3.5 h-3.5 text-rose-600" />
                                                {{ $procedure->anesthesia }}
                                            </span>
                                            <span class="inline-flex items-center gap-1.5">
                                                <x-lucide-heart-pulse class="w-3.5 h-3.5 text-rose-600" />
                                                {{ $procedure->recovery_time }}
                                            </span>
                                        </div>

                                        <span class="mt-4 inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-rose-700 group-hover:text-rose-800">
                                            View Details
                                            <x-lucide-arrow-right class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" />
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Why Minimally Invasive -->
        <section class="bg-[#0D2238] text-white py-16 relative overflow-hidden">
            <div class="absolute inset-0 opacity-5 pointer-events-none">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="procedures-grid" width="40" height="40" patternUnits="userSpaceOnUse">
                            <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5" />
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#procedures-grid)" />
                </svg>
            </div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl space-y-3 mb-10">
                    <span class="text-slate-300 text-xs sm:text-sm font-bold tracking-[0.16em] uppercase block">The Practice Standard</span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold font-display leading-tight">Why minimally invasive first?</h2>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                        When a catheter-based or laser technique can deliver the same durable result as open surgery, it is almost always the better choice for the patient.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ([
                        ['title' => 'Day-Care Procedures', 'icon' => 'clock', 'desc' => 'Most endovascular treatments are done as day-care — home the same evening, no hospital stay.'],
                        ['title' => 'Lower Risk Profile', 'icon' => 'shield-check', 'desc' => 'Small punctures instead of large incisions mean fewer complications and less scarring.'],
                        ['title' => 'Faster Recovery', 'icon' => 'activity', 'desc' => 'Back to normal activity in days rather than weeks, with expert follow-up throughout.'],
                        ['title' => 'Precision Targeting', 'icon' => 'target', 'desc' => 'Imaging-guided treatment reaches the exact problem — healthy tissue is left untouched.'],
                    ] as $benefit)
                        <div class="bg-white/5 border border-white/10 rounded-2xl p-6 hover:bg-white/10 transition">
                            <div class="w-11 h-11 rounded-xl bg-rose-950/80 border border-rose-800/50 flex items-center justify-center mb-4">
                                @switch ($benefit['icon'])
                                    @case ('clock')
                                        <x-lucide-clock class="w-5 h-5 text-rose-400" />
                                        @break
                                    @case ('shield-check')
                                        <x-lucide-shield-check class="w-5 h-5 text-rose-400" />
                                        @break
                                    @case ('activity')
                                        <x-lucide-activity class="w-5 h-5 text-rose-400" />
                                        @break
                                    @case ('target')
                                        <x-lucide-target class="w-5 h-5 text-rose-400" />
                                        @break
                                @endswitch
                            </div>
                            <h3 class="text-base font-bold font-display text-white">{{ $benefit['title'] }}</h3>
                            <p class="mt-2 text-xs sm:text-sm text-slate-300 leading-relaxed">{{ $benefit['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Recovery Journey -->
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl space-y-3 mb-10">
                    <span class="text-rose-700 text-xs sm:text-sm font-bold tracking-[0.14em] uppercase block">Your Journey</span>
                    <h2 class="text-2xl sm:text-3xl font-bold font-display text-slate-900 leading-tight">From first consult to full recovery</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    @foreach ([
                        ['num' => '01', 'title' => 'Consultation', 'desc' => 'Symptoms, history and duplex ultrasound — a clear diagnosis with all options explained.'],
                        ['num' => '02', 'title' => 'Planning', 'desc' => 'The least invasive effective procedure is chosen, with pre-procedure workup and clear instructions.'],
                        ['num' => '03', 'title' => 'Procedure', 'desc' => 'Performed in a modern endovascular suite — most patients go home the same day.'],
                        ['num' => '04', 'title' => 'Recovery & Follow-Up', 'desc' => 'Structured follow-up with duplex surveillance to ensure the result stays durable.'],
                    ] as $step)
                        <div class="relative bg-slate-50/70 border border-slate-200 rounded-2xl p-6">
                            <div class="w-12 h-12 rounded-full border-2 border-rose-200 bg-white flex items-center justify-center text-base font-bold text-rose-700 font-mono mb-4">
                                {{ $step['num'] }}
                            </div>
                            <h3 class="text-lg font-bold font-display text-slate-900">{{ $step['title'] }}</h3>
                            <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $step['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <x-site.consultation-banner />
    </main>

    <x-site.footer />

    <x-site.whatsapp-button />

    <livewire:site.appointment-modal />
    <x-site.procedure-modal :procedures="$procedures" />
</div>

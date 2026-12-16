<?php

use App\Models\Condition;
use Livewire\Volt\Component;
use Livewire\Attributes\Title;

new #[Title('Vascular Conditions We Treat | Dr. Arun Kumar A')] class extends Component
{
    public function with(): array
    {
        return [
            'conditions' => Condition::orderBy('title')->get(),
        ];
    }
}; ?>

<div>
    <x-site.navbar page="conditions" active-section="conditions" />

    <main class="flex-1">
        <!-- Page Banner -->
        <section class="relative bg-slate-950 overflow-hidden">
            <img
                src="{{ asset('assets/images/arterial_disease_1789708126190.jpg') }}"
                alt=""
                aria-hidden="true"
                class="absolute inset-0 w-full h-full object-cover object-center opacity-25"
            />
            <div class="absolute inset-0 bg-slate-950/60"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
                <div class="max-w-2xl space-y-5">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-rose-950/80 border border-rose-800/50 rounded-full backdrop-blur">
                        <span class="text-rose-400 text-xs sm:text-sm font-bold tracking-[0.14em] uppercase">Conditions We Treat</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-white font-display leading-[1.1]">
                        When your blood vessels need expert attention
                    </h1>
                    <p class="text-base sm:text-lg text-slate-300 leading-relaxed">
                        From common venous disorders to complex arterial disease — accurate diagnosis is the first step toward the right treatment. Explore the conditions Dr. Arun Kumar A evaluates and treats.
                    </p>
                </div>
            </div>
        </section>

        <!-- Conditions Grid -->
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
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

                <p class="mt-8 text-center text-xs sm:text-sm text-slate-500">
                    Click any condition to see symptoms and treatment options — or
                    <button type="button" x-data @click="$dispatch('open-appointment')" class="text-rose-700 font-semibold hover:text-rose-800 underline underline-offset-2 cursor-pointer">book a consultation</button>
                    for a personal evaluation.
                </p>
            </div>
        </section>

        <!-- When to See a Specialist -->
        <section class="bg-[#0D2238] text-white py-16 relative overflow-hidden">
            <div class="absolute inset-0 opacity-5 pointer-events-none">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="conditions-grid" width="40" height="40" patternUnits="userSpaceOnUse">
                            <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5" />
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#conditions-grid)" />
                </svg>
            </div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl space-y-3 mb-10">
                    <span class="text-slate-300 text-xs sm:text-sm font-bold tracking-[0.16em] uppercase block">Warning Signs</span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold font-display leading-tight">When should you see a vascular specialist?</h2>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                        Vascular conditions often develop slowly. Early evaluation can prevent complications and open up more treatment options.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ([
                        ['icon' => 'veins', 'title' => 'Visible or Aching Veins', 'desc' => 'Bulging, twisted or discoloured veins; heaviness, itching or night cramps in the legs.'],
                        ['icon' => 'pad', 'title' => 'Leg Pain on Walking', 'desc' => 'Calf or thigh pain that appears with walking and settles with rest — a classic arterial warning sign.'],
                        ['icon' => 'circulation', 'title' => 'Non-Healing Wounds', 'desc' => 'Ulcers or wounds on the feet or legs that do not heal within a few weeks, especially with diabetes.'],
                        ['icon' => 'lymphatic', 'title' => 'Swelling or Skin Changes', 'desc' => 'Persistent limb swelling, skin darkening, or hardness around the ankles that worsens through the day.'],
                    ] as $sign)
                        <div class="bg-white/5 border border-white/10 rounded-2xl p-6 hover:bg-white/10 transition">
                            <div class="w-11 h-11 rounded-xl bg-rose-950/80 border border-rose-800/50 flex items-center justify-center mb-4">
                                <x-medical-icon :name="$sign['icon']" class="w-5 h-5 text-rose-400" />
                            </div>
                            <h3 class="text-base font-bold font-display text-white">{{ $sign['title'] }}</h3>
                            <p class="mt-2 text-xs sm:text-sm text-slate-300 leading-relaxed">{{ $sign['desc'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-10 flex flex-wrap items-center gap-4">
                    <button type="button" x-data @click="$dispatch('open-appointment')" class="inline-flex items-center gap-2 px-6 py-3 bg-rose-700 hover:bg-rose-800 text-white rounded-lg text-sm font-semibold transition shadow-md active:scale-95 cursor-pointer">
                        <x-lucide-calendar class="w-4 h-4" />
                        <span>Get Evaluated</span>
                        <x-lucide-arrow-right class="w-4 h-4 ml-0.5" />
                    </button>
                    <p class="text-xs sm:text-sm text-slate-400">If you recognise any of these signs, don't wait — early assessment matters.</p>
                </div>
            </div>
        </section>

        <!-- Diagnosis Approach -->
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl space-y-3 mb-10">
                    <span class="text-rose-700 text-xs sm:text-sm font-bold tracking-[0.14em] uppercase block">What to Expect</span>
                    <h2 class="text-2xl sm:text-3xl font-bold font-display text-slate-900 leading-tight">Accurate diagnosis before any treatment</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach ([
                        ['num' => '01', 'title' => 'Detailed History & Examination', 'desc' => 'A focused conversation about your symptoms, risk factors and medical history, followed by a clinical examination.'],
                        ['num' => '02', 'title' => 'Duplex Ultrasound & Imaging', 'desc' => 'In-clinic duplex ultrasound and, where needed, advanced imaging to map the exact problem.'],
                        ['num' => '03', 'title' => 'A Clear Treatment Plan', 'desc' => 'All options explained honestly — conservative care, minimally invasive treatment or surgery — with a recommendation.'],
                    ] as $step)
                        <div class="relative bg-slate-50/70 border border-slate-200 rounded-2xl p-6 sm:p-8">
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
    <x-site.condition-modal :conditions="$conditions" />
</div>

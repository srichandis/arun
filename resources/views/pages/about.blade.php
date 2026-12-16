<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Title;

new #[Title('About Us | Dr. Arun Kumar A - Vascular & Endovascular Surgeon')] class extends Component
{
    //
}; ?>

<div>
    <x-site.navbar page="about" active-section="about" />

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
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-7 space-y-5">
                        <div class="inline-flex items-center gap-2 px-3 py-1 bg-rose-950/80 border border-rose-800/50 rounded-full backdrop-blur">
                            <span class="text-rose-400 text-xs sm:text-sm font-bold tracking-[0.14em] uppercase">About Us</span>
                        </div>

                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-white font-display leading-[1.1]">
                            Dr. Arun Kumar A
                        </h1>
                        <p class="text-xl sm:text-2xl text-rose-300 font-display italic font-medium leading-tight">
                            Vascular &amp; Endovascular Surgeon, Bengaluru
                        </p>
                        <p class="text-base sm:text-lg text-slate-300 leading-relaxed max-w-2xl">
                            MBBS, MS (General Surgery), MCh / DNB (Vascular &amp; Endovascular Surgery), FIAGES — dedicated to precise, evidence-based treatment of arteries and veins.
                        </p>
                    </div>

                    <div class="lg:col-span-5 flex justify-center lg:justify-end">
                        <div class="relative">
                            <div class="absolute -inset-3 bg-gradient-to-br from-rose-600/40 via-rose-800/20 to-transparent rounded-[2rem] blur-xl"></div>
                            <img
                                src="{{ asset('assets/images/arun-dp.jpeg') }}"
                                alt="Dr. Arun Kumar A — Vascular & Endovascular Surgeon"
                                class="relative w-56 h-56 sm:w-64 sm:h-64 object-cover rounded-[2rem] border-2 border-rose-800/50 shadow-2xl shadow-rose-950/50"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Strip -->
        <section class="bg-white border-b border-slate-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach ([
                        ['value' => '14+', 'label' => 'Years of Clinical & Surgical Experience'],
                        ['value' => '2', 'label' => 'Leading Bengaluru Hospitals'],
                        ['value' => '4', 'label' => 'Core Condition Areas Treated'],
                        ['value' => '6', 'label' => 'Advanced Procedures Offered'],
                    ] as $stat)
                        <div class="text-center px-2">
                            <div class="text-3xl sm:text-4xl font-bold font-display text-rose-700">{{ $stat['value'] }}</div>
                            <div class="mt-1.5 text-xs sm:text-sm text-slate-500 leading-snug">{{ $stat['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Biography -->
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                    <div class="lg:col-span-7 space-y-5">
                        <span class="text-rose-700 text-xs sm:text-sm font-bold tracking-[0.14em] uppercase block">
                            The Surgeon Behind the Practice
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-bold font-display text-slate-900 leading-tight">
                            A specialist focused on the smallest possible intervention
                        </h2>

                        <div class="space-y-4 text-sm sm:text-base text-slate-600 leading-relaxed">
                            <p>
                                Dr. Arun Kumar A is a Consultant Vascular &amp; Endovascular Surgeon based in Bengaluru, specialising in the diagnosis and treatment of diseases affecting the arteries, veins and lymphatic system. His practice spans the full spectrum of vascular care — from varicose veins and diabetic foot complications to complex arterial disease and aneurysms.
                            </p>
                            <p>
                                After completing his MBBS and MS in General Surgery, he pursued super-specialty training in Peripheral Vascular Surgery (MCh / DNB), followed by a fellowship in Advanced Endovascular Surgery. Today he brings over 14 years of clinical and surgical experience to every consultation.
                            </p>
                            <p>
                                His approach is deliberately conservative: thorough ultrasound diagnostics first, then medical or minimally invasive endovascular solutions where appropriate — reserving open surgery for situations where it delivers the greatest durable benefit. Patients are partners in every decision, with treatment plans explained clearly and honestly.
                            </p>
                        </div>

                        <div class="pt-2 flex flex-wrap gap-3">
                            <button type="button" x-data @click="$dispatch('open-appointment')" class="inline-flex items-center gap-2 px-6 py-3 bg-rose-700 hover:bg-rose-800 text-white rounded-lg text-sm font-semibold transition shadow-md active:scale-95 cursor-pointer">
                                <x-lucide-calendar class="w-4 h-4" />
                                <span>Book a Consultation</span>
                                <x-lucide-arrow-right class="w-4 h-4 ml-0.5" />
                            </button>
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <div class="rounded-3xl overflow-hidden shadow-md border border-slate-200 bg-slate-50">
                            <img
                                src="{{ asset('assets/images/dr_arun_portrait_1789708041717.jpg') }}"
                                alt="Dr. Arun Kumar A in clinic"
                                class="w-full aspect-[4/3] object-cover object-top"
                            />
                            <div class="p-5 space-y-3">
                                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900">Education &amp; Training</h3>
                                <ul class="space-y-2 text-xs sm:text-sm text-slate-600">
                                    @foreach ([
                                        'Fellowship in Advanced Endovascular Surgery',
                                        'MCh / DNB in Peripheral Vascular Surgery',
                                        'MS in General Surgery with Honors',
                                        'MBBS from a Premier Government Medical College',
                                    ] as $item)
                                        <li class="flex items-start gap-2">
                                            <x-lucide-circle-check class="w-4 h-4 text-rose-600 mt-0.5 flex-shrink-0" />
                                            <span>{{ $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Philosophy & Values -->
        <section class="bg-[#0D2238] text-white py-16 relative overflow-hidden">
            <div class="absolute inset-0 opacity-5 pointer-events-none">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="about-grid" width="40" height="40" patternUnits="userSpaceOnUse">
                            <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5" />
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#about-grid)" />
                </svg>
            </div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl space-y-3 mb-10">
                    <span class="text-slate-300 text-xs sm:text-sm font-bold tracking-[0.16em] uppercase block">Clinical Philosophy</span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold font-display leading-tight">
                        The right treatment isn’t always the most aggressive treatment.
                    </h2>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                        Four principles guide every consultation, investigation and intervention.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ([
                        ['icon' => 'target', 'title' => 'Precision First', 'desc' => 'Detailed duplex ultrasound and imaging before any decision — treating the disease, not just the symptom.'],
                        ['icon' => 'heart-pulse', 'title' => 'Compassionate Care', 'desc' => 'Time to listen, honest answers and clear explanations — patients are partners in every decision.'],
                        ['icon' => 'activity', 'title' => 'Minimally Invasive', 'desc' => 'Laser, angioplasty and catheter-based solutions wherever they offer durable results with faster recovery.'],
                        ['icon' => 'award', 'title' => 'Evidence-Based', 'desc' => 'International guidelines and current research shape every treatment plan — never one-size-fits-all.'],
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

        <!-- Areas of Specialization -->
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl space-y-3 mb-10">
                    <span class="text-rose-700 text-xs sm:text-sm font-bold tracking-[0.14em] uppercase block">Expertise</span>
                    <h2 class="text-2xl sm:text-3xl font-bold font-display text-slate-900 leading-tight">Areas of Clinical Specialization</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6 sm:p-8">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-rose-700 mb-4">Venous &amp; Lymphatic</h3>
                        <ul class="space-y-3 text-sm text-slate-700">
                            @foreach ([
                                'Laser EVLT &amp; modern varicose vein treatments',
                                'Compression therapy &amp; conservative venous care',
                                'Lymphoedema diagnosis &amp; management',
                                'Venous ulcer care &amp; prevention',
                            ] as $item)
                                <li class="flex items-start gap-2">
                                    <x-lucide-circle-check class="w-4 h-4 text-rose-600 mt-0.5 flex-shrink-0" />
                                    <span>{!! $item !!}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6 sm:p-8">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-rose-700 mb-4">Arterial &amp; Complex</h3>
                        <ul class="space-y-3 text-sm text-slate-700">
                            @foreach ([
                                'Diabetic foot angioplasty &amp; limb preservation',
                                'Endovascular aneurysm repair (EVAR / TEVAR)',
                                'Peripheral artery disease &amp; critical limb ischemia',
                                'AV fistula creation &amp; maintenance for dialysis',
                            ] as $item)
                                <li class="flex items-start gap-2">
                                    <x-lucide-circle-check class="w-4 h-4 text-rose-600 mt-0.5 flex-shrink-0" />
                                    <span>{!! $item !!}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Hospital Affiliations -->
        <section class="py-16 bg-slate-50/70">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl space-y-3 mb-10">
                    <span class="text-rose-700 text-xs sm:text-sm font-bold tracking-[0.14em] uppercase block">Where to Find Us</span>
                    <h2 class="text-2xl sm:text-3xl font-bold font-display text-slate-900 leading-tight">Hospital Affiliations &amp; Consultations</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ([
                        [
                            'hospital' => 'Manipal Hospital, Electronics City',
                            'role' => 'Senior Consultant — Vascular & Endovascular Surgery',
                            'desc' => 'Full-time vascular surgery practice: OPD consultations, inpatient care, endovascular suites and emergency vascular services.',
                        ],
                        [
                            'hospital' => 'Aster RV Hospital, JP Nagar',
                            'role' => 'Visiting Specialist — Vascular & Endovascular Surgery',
                            'desc' => 'Outpatient consultations and minimally invasive interventions, with seamless follow-up across both locations.',
                        ],
                    ] as $affiliation)
                        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-xs hover:shadow-md transition flex flex-col">
                            <div class="w-11 h-11 rounded-xl bg-rose-50 border border-rose-100 flex items-center justify-center mb-4">
                                <x-lucide-building-2 class="w-5 h-5 text-rose-700" />
                            </div>
                            <h3 class="text-lg font-bold font-display text-slate-900">{{ $affiliation['hospital'] }}</h3>
                            <p class="mt-1 text-xs sm:text-sm font-semibold text-rose-700">{{ $affiliation['role'] }}</p>
                            <p class="mt-3 text-sm text-slate-600 leading-relaxed flex-1">{{ $affiliation['desc'] }}</p>
                            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-3 flex-wrap">
                                <span class="inline-flex items-center gap-1.5 text-xs text-slate-500">
                                    <x-lucide-map-pin class="w-3.5 h-3.5 text-rose-600 flex-shrink-0" />
                                    <span>Bengaluru, Karnataka</span>
                                </span>
                                <button type="button" x-data @click="$dispatch('open-appointment')" class="inline-flex items-center gap-1.5 px-4 py-2 bg-white hover:bg-rose-50 text-rose-700 border border-rose-300 hover:border-rose-400 rounded-lg text-xs font-semibold transition cursor-pointer">
                                    <x-lucide-calendar class="w-3.5 h-3.5" />
                                    <span>Book Here</span>
                                </button>
                            </div>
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
</div>

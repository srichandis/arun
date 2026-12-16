<div
    x-data="{ open: false }"
    @open-profile.window="open = true"
    @keydown.escape.window="open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm animate-fadeIn"
>
    <div class="relative w-full max-w-3xl bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-200" @click.outside="open = false">
        <div class="bg-[#0D2238] text-white p-6 relative flex flex-col sm:flex-row items-center gap-6">
            <button
                type="button"
                @click="open = false"
                class="absolute top-4 right-4 text-slate-300 hover:text-white p-1.5 rounded-full hover:bg-white/10 transition"
                aria-label="Close"
            >
                <x-lucide-x class="w-5 h-5" />
            </button>

            <img
                src="{{ asset('assets/images/dr_arun_portrait_1789708041717.jpg') }}"
                alt="Dr. Arun Kumar A"
                class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl object-cover object-top border-2 border-rose-500/50 shadow-lg flex-shrink-0"
            />

            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-rose-400">Vascular &amp; Endovascular Surgeon</span>
                <h2 class="text-2xl sm:text-3xl font-bold font-display text-white mt-0.5">Dr. Arun Kumar A</h2>
                <p class="text-slate-300 text-xs sm:text-sm mt-1">
                    MBBS, MS (General Surgery), MCh / DNB (Vascular &amp; Endovascular Surgery), FIAGES
                </p>
                <div class="flex flex-wrap items-center gap-3 mt-3 text-xs text-slate-200">
                    <span class="flex items-center gap-1">
                        <x-lucide-building-2 class="w-3.5 h-3.5 text-rose-400" />
                        Manipal Hospital &amp; Aster RV Hospital
                    </span>
                    <span class="flex items-center gap-1">
                        <x-lucide-stethoscope class="w-3.5 h-3.5 text-rose-400" />
                        14+ Years Clinical &amp; Surgical Experience
                    </span>
                </div>
            </div>
        </div>

        <div class="p-6 max-h-[65vh] overflow-y-auto space-y-6">
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-2">Clinical Philosophy</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Dr. Arun Kumar A is committed to precision, evidence-based vascular care. Rather than defaulting to invasive interventions, he believes in a judicious approach: starting with thorough ultrasound diagnostics, considering conservative or endovascular solutions first, and reserving open surgery for when it provides the greatest durable benefit for the patient.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-rose-700 mb-2.5">Education &amp; Training</h4>
                    <ul class="space-y-2 text-xs text-slate-700">
                        @foreach ([
                            'Super-specialty Fellowship in Advanced Endovascular Surgery',
                            'MCh / DNB in Peripheral Vascular Surgery',
                            'MS in General Surgery with Honors',
                            'MBBS from Premier Government Medical College',
                        ] as $item)
                            <li class="flex items-start gap-1.5">
                                <x-lucide-circle-check class="w-3.5 h-3.5 text-rose-600 mt-0.5 flex-shrink-0" />
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-rose-700 mb-2.5">Areas of Clinical Specialization</h4>
                    <ul class="space-y-2 text-xs text-slate-700">
                        @foreach ([
                            'Laser EVLT &amp; Modern Varicose Vein Occlusions',
                            'Diabetic Foot Angioplasty &amp; Limb Preservation',
                            'Endovascular Aneurysm Repair (EVAR/TEVAR)',
                            'AV Fistula Creation &amp; Maintenance for Dialysis',
                        ] as $item)
                            <li class="flex items-start gap-1.5">
                                <x-lucide-circle-check class="w-3.5 h-3.5 text-rose-600 mt-0.5 flex-shrink-0" />
                                <span>{!! $item !!}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="bg-rose-50/50 border border-rose-100 rounded-xl p-4">
                <h4 class="text-xs font-bold uppercase tracking-wider text-rose-900 mb-1.5">Hospital Affiliations &amp; Consultations</h4>
                <p class="text-xs text-slate-700">
                    Senior Consultant at <strong>Manipal Hospital, Electronics City</strong> and Visiting Specialist at <strong>Aster RV Hospital, JP Nagar</strong>, Bengaluru. Regularly chairs inter-disciplinary limb salvage boards and vascular training symposiums.
                </p>
            </div>
        </div>

        <div class="p-5 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
            <button type="button" @click="open = false" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                Close Profile
            </button>
            <button
                type="button"
                x-data
                @click="open = false; $dispatch('open-appointment')"
                class="px-5 py-2.5 bg-rose-7 hover:bg-rose-800 text-white rounded-lg text-sm font-semibold flex items-center gap-2 shadow transition"
            >
                <span>Book Consultation with Dr. Arun</span>
                <x-lucide-arrow-right class="w-4 h-4" />
            </button>
        </div>
    </div>
</div>

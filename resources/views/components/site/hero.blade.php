<section id="home" class="relative bg-slate-950 overflow-hidden">
    <!-- Hospital background image, dimmed -->
    <img src="{{ asset('assets/images/bg.jpg') }}"
        alt=""
        aria-hidden="true"
        class="absolute inset-0 w-full h-full object-cover object-center opacity-30"
    />
    <div class="absolute inset-0 bg-slate-950/60"></div>

    <div class="relative z-10 max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-10 py-14 lg:py-20 px-4 sm:px-6 lg:px-8">
            <!-- Doctor Portrait -->
            <div class="lg:col-span-5 flex justify-center lg:justify-start">
                <div class="relative">
                    <div class="absolute -inset-3 bg-gradient-to-br from-rose-600/40 via-rose-800/20 to-transparent rounded-[2rem] blur-xl"></div>
                    <img
                        src="{{ asset('assets/images/arun-dp.jpeg') }}"
                        alt="Dr. Arun Kumar A — Vascular & Endovascular Surgeon"
                        class="relative w-64 h-64 sm:w-80 sm:h-80 lg:w-96 lg:h-96 object-cover rounded-[2rem] border-2 border-rose-800/50 shadow-2xl shadow-rose-950/50"
                    />
                </div>
            </div>

            <!-- Text (Right) -->
            <div class="lg:col-span-7">
                <div class="space-y-5 max-w-xl mx-auto lg:mx-0 lg:ml-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-rose-950/80 border border-rose-800/50 rounded-full backdrop-blur">
                        <span class="text-rose-400 text-xs sm:text-sm font-bold tracking-[0.14em] uppercase">
                            Vascular &amp; Endovascular Surgeon
                        </span>
                    </div>

                    <div>
                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-white font-display leading-[1.1]">
                            Dr. Arun Kumar A
                        </h1>
                        <p class="mt-2 text-xl sm:text-2xl text-rose-300 font-display italic font-medium leading-tight">
                            Expertise. Precision. Compassionate Care.
                        </p>
                    </div>

                    <p class="text-base sm:text-lg text-slate-300 leading-relaxed">
                        Advanced and minimally invasive solutions for diseases of the arteries and veins — helping you move through life with confidence.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-1">
                        <button type="button" x-data @click="$dispatch('open-appointment')" class="inline-flex items-center gap-2.5 px-6 py-3.5 bg-rose-700 hover:bg-rose-800 text-white rounded-lg text-sm sm:text-base font-semibold transition-all shadow-md hover:shadow-lg active:scale-95 cursor-pointer">
                            <x-lucide-calendar class="w-5 h-5" />
                            <span>Book an Appointment</span>
                            <x-lucide-arrow-right class="w-4 h-4 ml-0.5" />
                        </button>

                        <button type="button" x-data @click="$dispatch('open-video')" class="inline-flex items-center gap-2.5 px-5 py-3.5 bg-slate-800/80 hover:bg-slate-800 text-slate-200 border border-slate-700 hover:border-rose-400 rounded-lg text-sm sm:text-base font-medium transition-all shadow-xs cursor-pointer group">
                            <div class="w-6 h-6 rounded-full bg-rose-900/60 text-rose-400 flex items-center justify-center group-hover:bg-rose-800 transition">
                                <x-lucide-play class="w-3.5 h-3.5 fill-current ml-0.5" />
                            </div>
                            <span>Watch Introduction</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4 Key Highlights Bar -->
        <div class="px-4 sm:px-6 lg:px-8 pb-12">
            <div class="border-t border-slate-800 pt-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 lg:gap-8">
                    @foreach ([
                        ['icon' => 'minimally-invasive', 'title' => 'Minimally', 'subtitle' => 'Invasive Treatments'],
                        ['icon' => 'evidence-based', 'title' => 'Evidence-Based', 'subtitle' => 'Care'],
                        ['icon' => 'personalised-care', 'title' => 'Personalised', 'subtitle' => 'Treatment Plans'],
                        ['icon' => 'circulation', 'title' => 'Better Circulation', 'subtitle' => 'A Healthier Tomorrow'],
                    ] as $item)
                        <div class="flex items-start gap-3.5 p-3 rounded-xl bg-slate-900/60 backdrop-blur border border-slate-700/60 hover:bg-slate-900 transition">
                            <div class="p-2.5 rounded-xl bg-rose-950/80 border border-rose-800/50 flex-shrink-0">
                                <x-medical-icon :name="$item['icon']" class="w-6 h-6 text-rose-700" />
                            </div>
                            <div>
                                <div class="text-sm font-bold text-white leading-snug">{{ $item['title'] }}</div>
                                <div class="text-xs text-slate-400 leading-snug">{{ $item['subtitle'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

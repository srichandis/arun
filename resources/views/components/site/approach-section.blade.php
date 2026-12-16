<section class="bg-[#0D2238] text-white py-16 lg:py-20 relative overflow-hidden">
    <div class="absolute inset-0 opacity-5 pointer-events-none">
        <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                    <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#grid)" />
        </svg>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">
            <div class="lg:col-span-5 space-y-4">
                <span class="text-slate-300 text-xs sm:text-sm font-bold tracking-[0.16em] uppercase block">
                    My Approach to Care
                </span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold font-display text-white leading-tight">
                    The right treatment isn’t always the most aggressive treatment.
                </h2>
            </div>

            <div class="lg:col-span-7">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
                    @foreach ([
                        ['num' => '01', 'title' => 'Understand', 'desc' => 'Detailed assessment of your symptoms, medical history and vascular health.'],
                        ['num' => '02', 'title' => 'Evaluate', 'desc' => 'Imaging and investigations where appropriate to understand the problem.'],
                        ['num' => '03', 'title' => 'Treat', 'desc' => 'Choosing the least invasive effective option — whether medical, endovascular or surgical.'],
                    ] as $step)
                        <div class="relative flex flex-col space-y-3">
                            <div class="flex items-center">
                                <div class="w-12 h-12 rounded-full border-2 border-slate-400/60 bg-[#0D2238] flex items-center justify-center text-base font-bold text-white font-mono shadow-inner">
                                    {{ $step['num'] }}
                                </div>
                                @if (!$loop->last)
                                    <div class="hidden md:block flex-1 h-[1.5px] bg-slate-600/70 ml-3"></div>
                                @endif
                            </div>

                            <h3 class="text-lg font-bold text-white font-display pt-1">{{ $step['title'] }}</h3>
                            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">{{ $step['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Title;

new #[Title('YouTube Videos | Dr. Arun Kumar A')] class extends Component
{
    //
}; ?>

<div>
    <x-site.navbar page="youtube" active-section="videos" />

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
                        <span class="text-rose-400 text-xs sm:text-sm font-bold tracking-[0.14em] uppercase">YouTube Channel</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-white font-display leading-[1.1]">
                        Vascular health, explained in plain words.
                    </h1>
                    <p class="text-base sm:text-lg text-slate-300 leading-relaxed">
                        Watch Dr. Arun Kumar A share practical explanations of vascular and endovascular conditions, treatment options and recovery advice — for patients and their families.
                    </p>
                    <a href="https://www.youtube.com/@arunkumar-arukum04-vascular" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-3 bg-[#FF0000] hover:bg-red-700 text-white rounded-xl text-sm font-semibold transition shadow-md">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        <span>Visit the YouTube Channel</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- Most Viewed Videos -->
        <section
            class="py-16 bg-slate-50"
            x-data="{
                videoOpen: false,
                videoId: '',
                videoTitle: '',
                openVideo(id, title) {
                    this.videoId = id;
                    this.videoTitle = title;
                    this.videoOpen = true;
                },
                closeVideo() {
                    this.videoOpen = false;
                    this.videoId = '';
                }
            }"
            @keydown.escape.window="closeVideo()"
        >
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl space-y-2 mb-8">
                    <span class="text-rose-700 text-xs sm:text-sm font-bold tracking-[0.14em] uppercase block">Most Viewed</span>
                    <h2 class="text-2xl sm:text-3xl font-bold font-display text-slate-900 leading-tight">Top videos from the channel</h2>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                        Select a thumbnail to watch the video in a popup.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ([
                        ['id' => 'lP387H8M1yk', 'title' => 'Calf pain on walking and subsides at rest', 'views' => '107 views'],
                        ['id' => 'N7nEDyNc3nM', 'title' => 'Left iliac vein angioplasty and stenting — left iliac vein occlusion', 'views' => '35 views'],
                        ['id' => 'xKFwQWF6aug', 'title' => 'Dr Arun Kumar — vascular surgeon at Manipal Hospital Electronic City', 'views' => '26 views'],
                        ['id' => 'U-5DO47FUGM', 'title' => 'Mycotic abdominal aortic aneurysm — open repair procedure', 'views' => '26 views'],
                    ] as $video)
                        <button
                            type="button"
                            @click="openVideo('{{ $video['id'] }}', {{ Illuminate\Support\Js::from($video['title']) }})"
                            class="group text-left bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-md transition cursor-pointer"
                        >
                            <div class="relative aspect-video bg-slate-900 overflow-hidden">
                                <img
                                    src="https://i.ytimg.com/vi/{{ $video['id'] }}/hqdefault.jpg"
                                    alt="{{ $video['title'] }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                    loading="lazy"
                                />
                                <div class="absolute inset-0 bg-slate-950/20 group-hover:bg-slate-950/35 transition"></div>
                                <span class="absolute inset-0 flex items-center justify-center">
                                    <span class="w-12 h-12 rounded-full bg-[#FF0000] group-hover:scale-110 transition-transform flex items-center justify-center shadow-lg">
                                        <x-lucide-play class="w-5 h-5 text-white fill-white ml-0.5" />
                                    </span>
                                </span>
                            </div>
                            <div class="p-4 space-y-2">
                                <h3 class="text-sm font-bold font-display text-slate-900 leading-snug line-clamp-2">{{ $video['title'] }}</h3>
                                <p class="flex items-center gap-1.5 text-xs text-slate-500">
                                    <x-lucide-eye class="w-3.5 h-3.5" />
                                    <span>{{ $video['views'] }}</span>
                                </p>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Video Popup -->
            <div
                x-show="videoOpen"
                x-cloak
                @click.self="closeVideo()"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm"
            >
                <div class="relative w-full max-w-3xl bg-slate-900 rounded-2xl shadow-2xl overflow-hidden border border-slate-800">
                    <div class="flex items-center justify-between gap-4 p-4 border-b border-slate-800">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#FF0000] shrink-0"></span>
                            <span class="text-sm font-semibold text-white truncate" x-text="videoTitle"></span>
                        </div>
                        <button type="button" @click="closeVideo()" class="text-slate-400 hover:text-white p-1 rounded-full hover:bg-slate-800 transition shrink-0 cursor-pointer" aria-label="Close video">
                            <x-lucide-x class="w-5 h-5" />
                        </button>
                    </div>
                    <div class="relative aspect-video bg-black">
                        <template x-if="videoId">
                            <iframe
                                :src="'https://www.youtube.com/embed/' + videoId + '?autoplay=1&rel=0'"
                                :title="videoTitle"
                                class="absolute inset-0 w-full h-full"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen
                            ></iframe>
                        </template>
                    </div>
                </div>
            </div>
        </section>

        <!-- Channel Videos -->
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl space-y-2 mb-8">
                    <span class="text-rose-700 text-xs sm:text-sm font-bold tracking-[0.14em] uppercase block">Latest Videos</span>
                    <h2 class="text-2xl sm:text-3xl font-bold font-display text-slate-900 leading-tight">Watch from the channel</h2>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                        New videos are added regularly. Play a video below, or open the channel on YouTube for the full list.
                    </p>
                </div>

                <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-md bg-slate-900">
                    <div class="relative aspect-video">
                        <iframe
                            src="https://www.youtube.com/embed/videoseries?list=UU8C4JclPv7tGUlTzJWPe_ww"
                            title="Dr. Arun Kumar A — YouTube Channel Videos"
                            class="absolute inset-0 w-full h-full"
                            loading="lazy"
                            referrerpolicy="strict-origin-when-cross-origin"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen
                        ></iframe>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <a href="https://www.youtube.com/@arunkumar-arukum04-vascular/videos" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-3 bg-white hover:bg-slate-50 text-slate-800 border border-slate-300 rounded-xl text-sm font-semibold transition shadow-xs">
                        <x-lucide-arrow-up-right class="w-4 h-4 text-[#FF0000]" />
                        <span>Open all videos on YouTube</span>
                    </a>
                    <button type="button" x-data @click="$dispatch('open-appointment')" class="inline-flex items-center gap-2 px-6 py-3 bg-rose-700 hover:bg-rose-800 text-white rounded-xl text-sm font-semibold transition shadow-md active:scale-95 cursor-pointer">
                        <x-lucide-calendar class="w-4 h-4" />
                        <span>Book a Consultation</span>
                        <x-lucide-arrow-right class="w-4 h-4 ml-0.5" />
                    </button>
                </div>
            </div>
        </section>

        <!-- What You Will Find -->
        <section class="bg-[#0D2238] text-white py-16 relative overflow-hidden">
            <div class="absolute inset-0 opacity-5 pointer-events-none">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="youtube-grid" width="40" height="40" patternUnits="userSpaceOnUse">
                            <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5" />
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#youtube-grid)" />
                </svg>
            </div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl space-y-3 mb-10">
                    <span class="text-slate-300 text-xs sm:text-sm font-bold tracking-[0.16em] uppercase block">On the Channel</span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold font-display leading-tight">Clear answers, one video at a time</h2>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                        Topics come from real questions patients ask in clinic — explained simply, without losing accuracy.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ([
                        ['icon' => 'heart-pulse', 'title' => 'Varicose Veins', 'desc' => 'What causes them, when they need treatment, and what recovery looks like.'],
                        ['icon' => 'activity', 'title' => 'Arterial Disease', 'desc' => 'Peripheral artery disease and diabetic foot care explained in simple terms.'],
                        ['icon' => 'minimally-invasive', 'title' => 'Treatment Options', 'desc' => 'Laser, angioplasty and other minimally invasive procedures — step by step.'],
                        ['icon' => 'personalised-care', 'title' => 'Patient Advice', 'desc' => 'Practical tips for daily life, wound care and preventing complications.'],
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

        <!-- More Resources -->
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="rounded-3xl bg-slate-50/70 border border-slate-200 p-8 sm:p-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                    <div class="max-w-xl space-y-2">
                        <h2 class="text-2xl sm:text-3xl font-bold font-display text-slate-900 leading-tight">Want to read more?</h2>
                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                            Visit the Insights page for articles and videos, or get in touch if you have a question about your vascular health.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 flex-shrink-0">
                        <a href="{{ route('insights') }}" class="inline-flex items-center gap-2 px-5 py-3 bg-white hover:bg-slate-50 text-slate-800 border border-slate-300 rounded-xl text-sm font-semibold transition shadow-xs">
                            <span>Browse Insights</span>
                            <x-lucide-arrow-right class="w-4 h-4" />
                        </a>
                        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-rose-700 hover:bg-rose-800 text-white rounded-xl text-sm font-semibold transition shadow-md">
                            <span>Contact the Clinic</span>
                            <x-lucide-arrow-right class="w-4 h-4" />
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <x-site.consultation-banner />
    </main>

    <x-site.footer />

    <x-site.whatsapp-button />

    <livewire:site.appointment-modal />
</div>

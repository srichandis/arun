<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Title;

new #[Title('Contact & Appointments | Dr. Arun Kumar A')] class extends Component
{
    //
}; ?>

<div>
    <x-site.navbar page="contact" active-section="contact" />

    <main class="flex-1">
        <!-- Page Banner -->
        <section class="relative bg-slate-950 overflow-hidden">
            <img
                src="{{ asset('assets/images/banner.png') }}"
                alt=""
                aria-hidden="true"
                class="absolute inset-0 w-full h-full object-cover object-center opacity-25"
            />
            <div class="absolute inset-0 bg-slate-950/60"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
                <div class="max-w-2xl space-y-5">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-rose-950/80 border border-rose-800/50 rounded-full backdrop-blur">
                        <span class="text-rose-400 text-xs sm:text-sm font-bold tracking-[0.14em] uppercase">Contact &amp; Appointments</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-white font-display leading-[1.1]">
                        Get in touch
                    </h1>
                    <p class="text-base sm:text-lg text-slate-300 leading-relaxed">
                        Consultations at two leading Bengaluru hospitals. Book online, call the clinic, or send a WhatsApp message — whichever is easiest for you.
                    </p>
                </div>
            </div>
        </section>

        <!-- Hospital Locations -->
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl space-y-3 mb-10">
                    <span class="text-rose-700 text-xs sm:text-sm font-bold tracking-[0.14em] uppercase block">Where to Find Us</span>
                    <h2 class="text-2xl sm:text-3xl font-bold font-display text-slate-900 leading-tight">Hospital Affiliations &amp; OPD Timings</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ([
                        [
                            'hospital' => 'Manipal Hospital, Electronics City',
                            'role' => 'Senior Consultant — Vascular & Endovascular Surgery',
                            'address' => 'Survey No. 45/1, Halathanehalli, Hosur Rd, Electronics City Phase 1, Bengaluru, Karnataka 560100',
                            'timing' => 'Mon – Sat: 9:00 AM – 4:00 PM',
                            'primary' => true,
                        ],
                        [
                            'hospital' => 'Aster RV Hospital, JP Nagar',
                            'role' => 'Visiting Specialist — Vascular & Endovascular Surgery',
                            'address' => 'CA-37, 24th Main Rd, ITI Layout, 1st Phase, J. P. Nagar, Bengaluru, Karnataka 560078',
                            'timing' => 'Tue & Thu: 4:30 PM – 7:30 PM | Sat: 4:00 PM – 6:00 PM',
                            'primary' => false,
                        ],
                    ] as $location)
                        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-xs hover:shadow-md transition flex flex-col">
                            <div class="flex items-start justify-between gap-3 mb-4">
                                <div class="w-11 h-11 rounded-xl bg-rose-50 border border-rose-100 flex items-center justify-center">
                                    <x-lucide-building-2 class="w-5 h-5 text-rose-700" />
                                </div>
                                @if ($location['primary'])
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-full">Primary Practice</span>
                                @endif
                            </div>

                            <h3 class="text-lg font-bold font-display text-slate-900">{{ $location['hospital'] }}</h3>
                            <p class="mt-1 text-xs sm:text-sm font-semibold text-rose-700">{{ $location['role'] }}</p>

                            <div class="mt-4 space-y-3 flex-1">
                                <p class="flex items-start gap-2.5 text-sm text-slate-600 leading-relaxed">
                                    <x-lucide-map-pin class="w-4 h-4 text-rose-600 mt-0.5 flex-shrink-0" />
                                    <span>{{ $location['address'] }}</span>
                                </p>
                                <p class="flex items-center gap-2.5 text-sm text-slate-600">
                                    <x-lucide-clock class="w-4 h-4 text-rose-600 flex-shrink-0" />
                                    <span>{{ $location['timing'] }}</span>
                                </p>
                            </div>

                            <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center gap-3">
                                <button type="button" x-data @click="$dispatch('open-appointment')" class="inline-flex items-center gap-1.5 px-4 py-2 bg-rose-700 hover:bg-rose-800 text-white rounded-lg text-xs font-semibold transition shadow-sm cursor-pointer">
                                    <x-lucide-calendar class="w-3.5 h-3.5" />
                                    <span>Book Here</span>
                                </button>
                                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($location['hospital'].' Bengaluru') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-2 bg-white hover:bg-rose-50 text-rose-700 border border-rose-300 hover:border-rose-400 rounded-lg text-xs font-semibold transition">
                                    <x-lucide-navigation class="w-3.5 h-3.5" />
                                    <span>Get Directions</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Contact Channels -->
        <section class="py-16 bg-slate-50/70">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl space-y-3 mb-10">
                    <span class="text-rose-700 text-xs sm:text-sm font-bold tracking-[0.14em] uppercase block">Reach the Clinic</span>
                    <h2 class="text-2xl sm:text-3xl font-bold font-display text-slate-900 leading-tight">Choose how you'd like to connect</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <a href="tel:+918012345678" class="group bg-white border border-slate-200 rounded-2xl p-6 shadow-xs hover:shadow-md hover:border-rose-200 transition flex flex-col">
                        <div class="w-11 h-11 rounded-xl bg-rose-50 border border-rose-100 flex items-center justify-center mb-4">
                            <x-lucide-phone class="w-5 h-5 text-rose-700" />
                        </div>
                        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900">Call the Clinic</h3>
                        <p class="mt-2 text-sm text-slate-600 font-medium">+91 80 1234 5678</p>
                        <p class="mt-1 text-xs text-slate-400">During OPD hours, both locations</p>
                        <span class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-rose-700 group-hover:text-rose-800">Call now <x-lucide-arrow-right class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" /></span>
                    </a>

                    <a href="mailto:info@drarunkumar.com" class="group bg-white border border-slate-200 rounded-2xl p-6 shadow-xs hover:shadow-md hover:border-rose-200 transition flex flex-col">
                        <div class="w-11 h-11 rounded-xl bg-rose-50 border border-rose-100 flex items-center justify-center mb-4">
                            <x-lucide-mail class="w-5 h-5 text-rose-700" />
                        </div>
                        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900">Email</h3>
                        <p class="mt-2 text-sm text-slate-600 font-medium break-all">info@drarunkumar.com</p>
                        <p class="mt-1 text-xs text-slate-400">Replies within 1–2 working days</p>
                        <span class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-rose-700 group-hover:text-rose-800">Write to us <x-lucide-arrow-right class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" /></span>
                    </a>

                    <a href="https://wa.me/918012345678?text=Hello%20Dr.%20Arun%20Kumar%20clinic,%20I%20would%20like%20to%20inquire%20about%20a%20vascular%20consultation." target="_blank" rel="noopener noreferrer" class="group bg-white border border-slate-200 rounded-2xl p-6 shadow-xs hover:shadow-md hover:border-emerald-200 transition flex flex-col">
                        <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center mb-4">
                            <x-lucide-message-square class="w-5 h-5 text-emerald-600" />
                        </div>
                        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900">WhatsApp</h3>
                        <p class="mt-2 text-sm text-slate-600 font-medium">Message the clinic</p>
                        <p class="mt-1 text-xs text-slate-400">Quick questions &amp; appointment requests</p>
                        <span class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 group-hover:text-emerald-800">Start chat <x-lucide-arrow-right class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" /></span>
                    </a>

                    <button type="button" x-data @click="$dispatch('open-appointment')" class="group bg-rose-700 border border-rose-700 rounded-2xl p-6 shadow-md hover:shadow-lg hover:bg-rose-800 transition flex flex-col text-left cursor-pointer">
                        <div class="w-11 h-11 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center mb-4">
                            <x-lucide-calendar class="w-5 h-5 text-white" />
                        </div>
                        <h3 class="text-sm font-bold uppercase tracking-wider text-white">Book Online</h3>
                        <p class="mt-2 text-sm text-rose-100 font-medium">Choose hospital, date &amp; slot</p>
                        <p class="mt-1 text-xs text-rose-200/80">Fastest way to secure a consultation</p>
                        <span class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-white">Open booking form <x-lucide-arrow-right class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" /></span>
                    </button>
                </div>

                <!-- Social -->
                <div class="mt-10 flex flex-wrap items-center gap-4 text-sm text-slate-600">
                    <span class="font-semibold text-slate-900">Follow the practice:</span>
                    <a href="https://www.youtube.com/@ArunKumar-arukum04-vascular" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 hover:text-rose-700 transition">
                        <svg class="w-4 h-4 fill-[#FF0000]" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        <span>YouTube</span>
                    </a>
                    <span class="text-slate-300">|</span>
                    <a href="https://www.linkedin.com/in/dr-arun-kumar-a-a2a1b61b7/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 hover:text-rose-700 transition">
                        <svg class="w-4 h-4 fill-[#0077B5]" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                        <span>LinkedIn</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- Emergency Note -->
        <section class="py-12 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="rounded-2xl bg-rose-50/60 border border-rose-100 p-6 sm:p-8 flex flex-col sm:flex-row items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-rose-100 border border-rose-200 flex items-center justify-center flex-shrink-0">
                        <x-lucide-heart-pulse class="w-5 h-5 text-rose-700" />
                    </div>
                    <div>
                        <h3 class="text-base font-bold font-display text-slate-900">For urgent vascular concerns</h3>
                        <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">
                            Sudden limb pain with coldness or numbness, rapidly spreading skin redness with fever, or bleeding from a wound needs <strong>immediate emergency care</strong> — go to the nearest hospital emergency department. For everything else, book a consultation and we will guide you.
                        </p>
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

<section id="contact" class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl overflow-hidden shadow-xl border border-slate-200 grid grid-cols-1 lg:grid-cols-12">
            <div class="lg:col-span-6 relative min-h-[300px] sm:min-h-[380px] flex items-center p-8 sm:p-12 overflow-hidden">
                <img
                    src="{{ asset('assets/images/active_runner_legs_1789708081459.jpg') }}"
                    alt="Active healthy runner moving freely"
                    class="absolute inset-0 w-full h-full object-cover"
                />
                <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-transparent sm:from-white/90 sm:via-white/70 sm:to-transparent"></div>

                <div class="relative z-10 max-w-sm">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-display text-white sm:text-slate-900 leading-tight">
                        Move Freely.
                        <span class="block">Live Fully.</span>
                    </h2>
                    <p class="mt-3 text-sm sm:text-base font-medium text-slate-200 sm:text-slate-700">
                        Better circulation. A more active tomorrow.
                    </p>
                </div>
            </div>

            <div class="lg:col-span-6 bg-[#0B2138] text-white p-8 sm:p-12 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-2xl sm:text-3xl font-bold font-display text-white tracking-tight">
                                Book a Consultation
                            </h3>
                            <p class="text-slate-300 text-sm mt-2 max-w-md">
                                Consult with Dr. Arun Kumar A at Aster RV Hospital, Bengaluru.
                            </p>
                        </div>
                        <div class="hidden sm:flex items-center gap-2 text-right bg-white/10 px-3 py-1.5 rounded-xl border border-white/10 text-xs text-slate-200 flex-shrink-0">
                            <x-lucide-map-pin class="w-4 h-4 text-rose-400 flex-shrink-0" />
                            <span>Aster RV Hospital, Bengaluru</span>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-slate-700/60">
                    <div class="flex flex-wrap items-center gap-3">
                        <button type="button" x-data @click="$dispatch('open-appointment')" class="px-6 py-3 bg-rose-700 hover:bg-rose-800 text-white rounded-xl text-sm font-semibold transition shadow-md flex items-center gap-2 cursor-pointer active:scale-95">
                            <span>Book Appointment</span>
                            <x-lucide-arrow-right class="w-4 h-4" />
                        </button>

                        <a href="tel:+918012345678" id="call-clinic-btn" class="px-5 py-3 bg-transparent hover:bg-white/10 text-white border border-slate-500 hover:border-slate-300 rounded-xl text-sm font-medium transition flex items-center gap-2 cursor-pointer">
                            <x-lucide-phone class="w-4 h-4" />
                            <span>Call Clinic</span>
                        </a>
                    </div>

                    <div class="sm:hidden mt-4 flex items-center gap-1.5 text-xs text-slate-400">
                        <x-lucide-map-pin class="w-3.5 h-3.5 text-rose-400" />
                        <span>Aster RV Hospital, JP Nagar & Manipal Hospital, Electronics City</span>
                    </div>
                    <a id="whatsapp-btn" href="https://wa.me/918012345678?text=Hello%20Dr.%20Arun%20Kumar%20clinic,%20I%20would%20like%20to%20inquire%20about%20a%20vascular%20consultation." target="_blank" rel="noopener noreferrer" class="px-5 py-3 bg-transparent hover:bg-[#25D366]/20 text-white border border-slate-500 hover:border-[#25D366] rounded-xl text-sm font-medium transition flex items-center gap-2 cursor-pointer">
                        <x-lucide-message-square class="w-4 h-4 text-[#25D366]" />
                        <span>WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

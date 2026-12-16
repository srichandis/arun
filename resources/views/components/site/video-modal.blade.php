<div
    x-data="{ open: false }"
    @open-video.window="open = true"
    @keydown.escape.window="open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm animate-fadeIn"
>
    <div class="relative w-full max-w-2xl bg-slate-900 rounded-2xl shadow-2xl overflow-hidden border border-slate-800" @click.outside="open = false">
        <div class="flex items-center justify-between p-4 border-b border-slate-800">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-rose-500 animate-pulse"></span>
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-300">Clinical Introduction Video</span>
            </div>
            <button type="button" @click="open = false" class="text-slate-400 hover:text-white p-1 rounded-full hover:bg-slate-800 transition" aria-label="Close">
                <x-lucide-x class="w-5 h-5" />
            </button>
        </div>

        <div class="relative aspect-video bg-black flex items-center justify-center overflow-hidden group">
            <img
                src="{{ asset('assets/images/surgeon_operating_1789708059508.jpg') }}"
                alt="Dr. Arun Kumar Surgery"
                class="w-full h-full object-cover opacity-60 group-hover:scale-105 transition-transform duration-700"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-black/40"></div>

            <div class="relative z-10 text-center p-6">
                <div class="w-16 h-16 sm:w-20 sm:h-20 bg-rose-600/90 hover:bg-rose-600 text-white rounded-full flex items-center justify-center mx-auto shadow-2xl transition transform hover:scale-110 cursor-pointer">
                    <x-lucide-play class="w-8 h-8 ml-1 fill-white" />
 </div>
                <h3 class="text-lg sm:text-xl font-bold text-white mt-4 font-display">Welcome from Dr. Arun Kumar A</h3>
                <p class="text-slate-300 text-xs sm:text-sm mt-1 max-w-md mx-auto">
                    Our patient-first approach to vascular disorders: from non-invasive screening to advanced endovascular solutions.
                </p>
            </div>

            <div class="absolute bottom-3 left-4 right-4 flex items-center justify-between text-xs text-slate-300 z-10 bg-black/40 backdrop-blur-md px-3 py-1.5 rounded-lg">
                <div class="flex items-center gap-2">
                    <x-lucide-play class="w-3.5 h-3.5 fill-current" />
                    <span>03:45 / 05:20</span>
                </div>
                <div class="flex items-center gap-2">
                    <x-lucide-volume-2 class="w-3.5 h-3.5" />
                    <x-lucide-shield class="w-3.5 h-3.5 text-rose-400" />
                    <span class="text-[11px] text-slate-400">HD 1080p Medical Brief</span>
                </div>
            </div>
        </div>

        <div class="p-4 bg-slate-900 border-t border-slate-800 flex items-center justify-between">
            <span class="text-xs text-slate-400">Recorded at Manipal Hospital Vascular Center of Excellence</span>
            <button
                type="button"
                x-data
                @click="open = false; $dispatch('open-appointment')"
                class="px-4 py-2 bg-rose-700 hover:bg-rose-800 text-white rounded-lg text-xs font-semibold transition"
            >
                Book Consultation
            </button>
        </div>
    </div>
</div>

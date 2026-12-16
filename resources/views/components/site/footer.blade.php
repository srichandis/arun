<footer class="bg-white pt-10 pb-8 border-t border-slate-100 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-12">
        <div class="relative flex items-center justify-center">
            <div class="flex-1 h-[1.5px] bg-rose-600"></div>
            <div class="flex items-center gap-3 px-4 bg-white relative -my-3">
                <svg class="w-16 h-8 text-rose-600 flex-shrink-0" viewBox="0 0 80 32" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M0 16H20L25 6L32 26L38 12L43 18L47 16H80" />
                </svg>
                <span class="text-xs sm:text-sm font-bold tracking-[0.18em] uppercase text-rose-700 whitespace-nowrap">
                    Healthy Vessels. Healthier Lives.
                </span>
            </div>
            <div class="flex-1 h-[1.5px] bg-rose-600"></div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-12 pb-12">
            <div class="lg:col-span-4 space-y-4">
                <x-site.vascular-logo />
                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed max-w-sm pt-2">
                    Advanced vascular and endovascular surgical care specializing in the minimally invasive treatment of arterial, venous, and lymphatic conditions in Bengaluru.
                </p>
            </div>

            <div class="lg:col-span-3 space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900">Quick Links</h4>
                <div class="grid grid-cols-2 gap-2 text-xs sm:text-sm text-slate-600">
                    @foreach ([
                        'Home' => route('home'),
                        'About' => route('about'),
                        'Conditions' => route('conditions'),
                        'Procedures' => route('procedures'),
                        'Insights' => route('insights'),
                        'Videos' => route('youtube'),
                        'Contact' => route('contact'),
                    ] as $label => $url)
                        <a href="{{ $url }}" class="hover:text-rose-700 transition">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-3 space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900">Contact</h4>
                <ul class="space-y-2.5 text-xs sm:text-sm text-slate-600">
                    <li class="flex items-start gap-2.5">
                        <x-lucide-map-pin class="w-4 h-4 text-rose-700 mt-0.5 flex-shrink-0" />
                        <span>Manipal Hospital, Electronics City, Bengaluru</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <x-lucide-phone class="w-4 h-4 text-rose-700 flex-shrink-0" />
                        <a href="tel:+918012345678" class="hover:text-rose-700 transition">+91 80 1234 5678</a>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <x-lucide-mail class="w-4 h-4 text-rose-700 flex-shrink-0" />
                        <a href="mailto:info@drarunkumar.com" class="hover:text-rose-700 transition">info@drarunkumar.com</a>
                    </li>
                </ul>
            </div>

            <div class="lg:col-span-2 space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900">Connect</h4>
                <div class="flex flex-col space-y-2">
                    <a href="https://www.youtube.com/@ArunKumar-arukum04-vascular" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-700 hover:text-rose-700 transition group">
                        <div class="w-7 h-7 rounded-md bg-[#FF0000] text-white flex items-center justify-center shadow-xs">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </div>
                        <span>YouTube</span>
                    </a>
                    <a href="https://www.linkedin.com/in/dr-arun-kumar-a-a2a1b61b7/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-700 hover:text-rose-700 transition group">
                        <div class="w-7 h-7 rounded-md bg-[#0077B5] text-white flex items-center justify-center shadow-xs">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                        </div>
                        <span>LinkedIn</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="pt-8 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
            <p>&copy; 2025 Dr. Arun Kumar A. All rights reserved.</p>
            <div class="flex items-center space-x-4">
                <button type="button" class="hover:text-rose-700 transition cursor-pointer">Privacy Policy</button>
                <span>|</span>
                <button type="button" class="hover:text-rose-700 transition cursor-pointer">Terms of Use</button>
                <span>|</span>
                <span>Website by Manulatte</span>
            </div>
        </div>
    </div>
</footer>

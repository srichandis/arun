@props(['page' => 'home', 'activeSection' => 'home'])

@php
    $navLinks = [
        ['name' => 'Home', 'id' => 'home', 'route' => 'home'],
        ['name' => 'About', 'id' => 'about', 'route' => 'about'],
        ['name' => 'Conditions', 'id' => 'conditions', 'route' => 'conditions'],
        ['name' => 'Procedures', 'id' => 'procedures', 'route' => 'procedures'],
        ['name' => 'Insights', 'id' => 'insights', 'route' => 'insights'],
        ['name' => 'Videos', 'id' => 'videos', 'route' => 'youtube'],
        ['name' => 'Blog', 'id' => 'blog', 'route' => 'blog.index'],
        ['name' => 'Contact', 'id' => 'contact', 'route' => 'contact'],
    ];

    // Route-backed links always navigate; home-only links smooth-scroll on the homepage.
    $isHomePage = $page === 'home';
@endphp

<header
    x-data="{ open: false, active: @js($isHomePage ? $activeSection : 'about') }"
    x-init="(() => {
        @if($isHomePage)
        const sections = ['home', 'about', 'conditions', 'procedures', 'insights', 'contact'];
        const handler = () => {
            const pos = window.scrollY + 200;
            for (const id of sections) {
                const el = document.getElementById(id);
                if (el && pos >= el.offsetTop && pos < el.offsetTop + el.offsetHeight) { active = id; break; }
            }
        };
        window.addEventListener('scroll', handler, { passive: true });
        @endif
    })()"
    class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-100 transition-all shadow-xs"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <a href="{{ route('home') }}" @click.prevent="open = false; @if($isHomePage) document.getElementById('home').scrollIntoView({ behavior: 'smooth' }) @else window.location = '{{ route('home') }}' @endif" class="py-2 hover:opacity-95 transition">
                <x-site.vascular-logo />
            </a>

            <nav class="hidden xl:flex items-center space-x-1 lg:space-x-3 text-sm font-medium text-slate-700">
                @foreach ($navLinks as $link)
                    @if ($link['route'] !== 'home')
                        <a
                            href="{{ route($link['route']) }}"
                            class="relative px-3 py-2 transition-colors {{ $page === $link['route'] ? 'text-rose-700 font-semibold' : 'text-slate-600 hover:text-rose-700' }}"
                        >
                            {{ $link['name'] }}
                            @if ($page === $link['route'])
                                <span class="absolute bottom-0 left-3 right-3 h-0.5 bg-rose-700 rounded-full"></span>
                            @endif
                        </a>
                    @elseif ($isHomePage)
                        <button
                            type="button"
                            @click="open = false; document.getElementById('{{ $link['id'] }}').scrollIntoView({ behavior: 'smooth' })"
                            class="relative px-3 py-2 transition-colors cursor-pointer {{ $link['id'] === $activeSection ? 'text-rose-700 font-semibold' : 'text-slate-600 hover:text-rose-700' }}"
                        >
                            {{ $link['name'] }}
                            @if ($link['id'] === $activeSection)
                                <span class="absolute bottom-0 left-3 right-3 h-0.5 bg-rose-700 rounded-full"></span>
                            @endif
                        </button>
                    @else
                        <a
                            href="{{ route('home') }}#{{ $link['id'] }}"
                            class="relative px-3 py-2 transition-colors text-slate-600 hover:text-rose-700"
                        >
                            {{ $link['name'] }}
                        </a>
                    @endif
                @endforeach
            </nav>

            <div class="hidden lg:flex items-center space-x-3">
                <a href="https://www.youtube.com/@ArunKumar-arukum04-vascular" target="_blank" rel="noopener noreferrer" aria-label="YouTube Channel" class="w-8 h-8 rounded-lg bg-[#FF0000] text-white flex items-center justify-center hover:opacity-90 transition shadow-xs">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                </a>
                <a href="https://www.linkedin.com/in/dr-arun-kumar-a-a2a1b61b7/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn Profile" class="w-8 h-8 rounded-lg bg-[#0077B5] text-white flex items-center justify-center hover:opacity-90 transition shadow-xs">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                </a>
                <button type="button" x-data @click="$dispatch('open-appointment')" class="ml-2 inline-flex items-center gap-2 px-4 py-2.5 bg-rose-700 hover:bg-rose-800 text-white rounded-lg text-sm font-semibold transition-all shadow-sm hover:shadow active:scale-95">
                    <x-lucide-calendar class="w-4 h-4" />
                    <span>Book an Appointment</span>
                    <x-lucide-arrow-right class="w-4 h-4 ml-0.5" />
                </button>
            </div>

            <div class="flex xl:hidden items-center gap-2">
                <button type="button" x-data @click="$dispatch('open-appointment')" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-700 text-white text-xs font-semibold rounded-lg">
                    <x-lucide-calendar class="w-3.5 h-3.5" />
                    <span>Book</span>
                </button>
                <button type="button" @click="open = !open" class="p-2 text-slate-700 hover:text-rose-700 rounded-lg hover:bg-slate-50 transition" aria-label="Toggle navigation menu">
                    <template x-if="!open"><x-lucide-menu class="w-6 h-6" /></template>
                    <template x-if="open"><x-lucide-x class="w-6 h-6" /></template>
                </button>
            </div>
        </div>
    </div>

    <div x-show="open" x-cloak class="xl:hidden border-t border-slate-200 bg-white/98 backdrop-blur-md px-4 pt-3 pb-6 space-y-3 shadow-xl animate-fadeIn">
        <nav class="flex flex-col space-y-1">
            @foreach ($navLinks as $link)
                @if ($link['route'] !== 'home')
                    <a
                        href="{{ route($link['route']) }}"
                        class="text-left px-3 py-2.5 rounded-lg text-sm font-medium transition {{ $page === $link['route'] ? 'bg-rose-50 text-rose-700 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}"
                    >
                        {{ $link['name'] }}
                    </a>
                @elseif ($isHomePage)
                    <button
                        type="button"
                        @click="open = false; document.getElementById('{{ $link['id'] }}').scrollIntoView({ behavior: 'smooth' })"
                        class="text-left px-3 py-2.5 rounded-lg text-sm font-medium transition {{ $link['id'] === $activeSection ? 'bg-rose-50 text-rose-700 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}"
                    >
                        {{ $link['name'] }}
                    </button>
                @else
                    <a
                        href="{{ route('home') }}#{{ $link['id'] }}"
                        class="text-left px-3 py-2.5 rounded-lg text-sm font-medium transition text-slate-700 hover:bg-slate-50"
                    >
                        {{ $link['name'] }}
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <a href="https://www.youtube.com/@ArunKumar-arukum04-vascular" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-lg bg-[#FF0000] text-white flex items-center justify-center">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                </a>
                <a href="https://www.linkedin.com/in/dr-arun-kumar-a-a2a1b61b7/" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-lg bg-[#0077B5] text-white flex items-center justify-center">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                </a>
            </div>
            <button type="button" x-data @click="$dispatch('open-appointment')" class="inline-flex items-center gap-2 px-4 py-2 bg-rose-700 text-white rounded-lg text-sm font-semibold shadow">
                <x-lucide-calendar class="w-4 h-4" />
                <span>Book Appointment</span>
            </button>
        </div>
    </div>
</header>

@props(['title' => 'Admin'])

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $title }} | Dr. Arun Kumar A</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    @stack('scripts')
</head>
<body class="bg-slate-50 font-sans antialiased">
    <div class="flex min-h-screen" x-data="{ sidebarOpen: false }">
        <!-- Sidebar (desktop) -->
        <aside class="hidden lg:flex lg:flex-col w-64 flex-shrink-0 bg-slate-950 text-white">
            <div class="flex items-center gap-2.5 px-6 h-20 border-b border-slate-800/80">
                <div class="w-9 h-9 rounded-xl bg-rose-700 flex items-center justify-center">
                    <x-lucide-heart-pulse class="w-5 h-5 text-white" />
                </div>
                <div>
                    <div class="text-sm font-bold font-display leading-tight">Dr. Arun Kumar A</div>
                    <div class="text-[11px] text-slate-400 uppercase tracking-wider">Admin Panel</div>
                </div>
            </div>

            <nav class="flex-1 px-3 py-6 space-y-1">
                <a href="{{ route('admin.appointments.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.appointments*') ? 'bg-rose-700 text-white shadow-md' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                    <x-lucide-calendar class="w-4.5 h-4.5" />
                    <span>Appointments</span>
                </a>
                <a href="{{ route('admin.blog.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.blog*') ? 'bg-rose-700 text-white shadow-md' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                    <x-lucide-file-text class="w-4.5 h-4.5" />
                    <span>Blog Posts</span>
                </a>
            </nav>

            <div class="px-3 pb-6 space-y-1 border-t border-slate-800/80 pt-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-900 hover:text-white transition">
                    <x-lucide-external-link class="w-4.5 h-4.5" />
                    <span>View Website</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-rose-300 hover:bg-rose-950/60 hover:text-white transition cursor-pointer">
                        <x-lucide-log-out class="w-4.5 h-4.5" />
                        <span>Log Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Sidebar (mobile overlay) -->
        <div x-show="sidebarOpen" x-cloak class="lg:hidden fixed inset-0 z-40 flex">
            <div class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm" @click="sidebarOpen = false"></div>
            <aside class="relative z-50 w-64 bg-slate-950 text-white flex flex-col animate-fadeIn">
                <div class="flex items-center justify-between px-5 h-16 border-b border-slate-800/80">
                    <div class="text-sm font-bold font-display">Admin Panel</div>
                    <button type="button" @click="sidebarOpen = false" class="p-1.5 rounded-lg hover:bg-slate-900" aria-label="Close menu">
                        <x-lucide-x class="w-5 h-5" />
                    </button>
                </div>
                <nav class="flex-1 px-3 py-6 space-y-1">
                    <a href="{{ route('admin.appointments.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.appointments*') ? 'bg-rose-700 text-white' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                        <x-lucide-calendar class="w-4.5 h-4.5" />
                        <span>Appointments</span>
                    </a>
                    <a href="{{ route('admin.blog.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.blog*') ? 'bg-rose-700 text-white' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                        <x-lucide-file-text class="w-4.5 h-4.5" />
                        <span>Blog Posts</span>
                    </a>
                    <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-900 hover:text-white transition">
                        <x-lucide-external-link class="w-4.5 h-4.5" />
                        <span>View Website</span>
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-rose-300 hover:bg-rose-950/60 hover:text-white transition cursor-pointer">
                            <x-lucide-log-out class="w-4.5 h-4.5" />
                            <span>Log Out</span>
                        </button>
                    </form>
                </nav>
            </aside>
        </div>

        <!-- Main content -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Topbar (mobile) -->
            <div class="lg:hidden sticky top-0 z-30 bg-slate-950 text-white flex items-center gap-3 px-4 h-16 border-b border-slate-800/80">
                <button type="button" @click="sidebarOpen = true" class="p-2 rounded-lg hover:bg-slate-900" aria-label="Open menu">
                    <x-lucide-menu class="w-5 h-5" />
                </button>
                <span class="font-bold font-display text-sm">Admin Panel</span>
            </div>

            <main class="flex-1">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>

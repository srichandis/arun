@props(['size' => 'md', 'theme' => 'light'])

@php
    $isDark = $theme === 'dark';
    $iconSize = match ($size) {
        'sm' => 'w-8 h-8',
        'lg' => 'w-12 h-12',
        default => 'w-10 h-10',
    };
    $nameSize = match ($size) {
        'sm' => 'text-base',
        'lg' => 'text-2xl',
        default => 'text-lg md:text-xl',
    };
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center gap-3 select-none']) }}>
    <div class="relative flex-shrink-0">
        <svg class="{{ $iconSize }}" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M32 60V38" stroke="{{ $isDark ? '#e2e8f0' : '#1e293b' }}" stroke-width="3.5" stroke-linecap="round" />

            <path d="M32 44C27 40 21 39 16 32C12 26 13 18 15 10" stroke="#2563eb" stroke-width="2.8" stroke-linecap="round" />
            <path d="M24 35C20 31 18 24 19 16" stroke="#3b82f6" stroke-width="2.2" stroke-linecap="round" />
            <path d="M17 25C13 22 10 18 11 12" stroke="#60a5fa" stroke-width="1.8" stroke-linecap="round" />
            <path d="M32 36C28 30 25 22 26 14" stroke="#1d4ed8" stroke-width="2.2" stroke-linecap="round" />
            <circle cx="15" cy="9" r="1.8" fill="#2563eb" />
            <circle cx="19" cy="15" r="1.5" fill="#3b82f6" />
            <circle cx="11" cy="11" r="1.5" fill="#60a5fa" />
            <circle cx="26" cy="13" r="1.5" fill="#1d4ed8" />

            <path d="M32 44C37 40 43 39 48 32C52 26 51 18 49 10" stroke="#dc2626" stroke-width="2.8" stroke-linecap="round" />
            <path d="M40 35C44 31 46 24 45 16" stroke="#ef4444" stroke-width="2.2" stroke-linecap="round" />
            <path d="M47 25C51 22 54 18 53 12" stroke="#f87171" stroke-width="1.8" stroke-linecap="round" />
            <path d="M32 36C36 30 39 22 38 14" stroke="#b91c1c" stroke-width="2.2" stroke-linecap="round" />
            <circle cx="49" cy="9" r="1.8" fill="#dc2626" />
            <circle cx="45" cy="15" r="1.5" fill="#ef4444" />
            <circle cx="53" cy="11" r="1.5" fill="#f87171" />
            <circle cx="38" cy="13" r="1.5" fill="#b91c1c" />

            <path d="M32 32V8" stroke="#e11d48" stroke-width="2" stroke-linecap="round" />
            <circle cx="32" cy="7" r="2" fill="#be123c" />
        </svg>
    </div>

    <div class="flex flex-col text-left">
        <span class="font-bold tracking-tight leading-none font-display {{ $nameSize }} {{ $isDark ? 'text-white' : 'text-slate-900' }}">
            Dr. Arun Kumar A
        </span>
        <span class="font-semibold tracking-normal mt-0.5 leading-tight {{ $size === 'sm' ? 'text-[10px]' : 'text-xs md:text-sm' }} text-rose-700">
            Vascular &amp; Endovascular Surgeon
        </span>
    </div>
</div>

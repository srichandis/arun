@props(['name'])

@php
    $paths = [
        // Condition icons
        'veins' => '<path d="M9 3C8 6 11 8 10 12C9 15 12 18 11 21" /><path d="M15 3C16 7 13 9 14 13C15 17 12 19 13 21" /><path d="M7 8C6 9.5 6 11 7 12.5" stroke-width="1.5" /><path d="M17 11C18 12.5 18 14 17 15.5" stroke-width="1.5" />',
        'pad' => '<line x1="12" y1="2" x2="12" y2="22" /><line x1="4.93" y1="4.93" x2="19.07" y2="19.07" /><line x1="2" y1="12" x2="22" y2="12" /><line x1="4.93" y1="19.07" x2="19.07" y2="4.93" /><circle cx="12" cy="12" r="3" fill="currentColor" fill-opacity="0.2" />',
        'aneurysm' => '<path d="M10 2V7C8 8.5 6 10.5 6 13C6 16.5 8.5 19 12 19C15.5 19 18 16.5 18 13C18 10.5 16 8.5 14 7V2" /><path d="M10 22V19" /><path d="M14 22V19" /><circle cx="12" cy="13" r="2" fill="currentColor" fill-opacity="0.3" />',
        'lymphatic' => '<line x1="12" y1="2" x2="12" y2="22" stroke-width="2.5" /><path d="M12 7C9 9 7 12 7 16" /><path d="M12 7C15 9 17 12 17 16" /><path d="M12 13C9.5 14.5 8 17 8 20" /><path d="M12 13C14.5 14.5 16 17 16 20" /><circle cx="7" cy="16" r="1.5" fill="currentColor" /><circle cx="17" cy="16" r="1.5" fill="currentColor" />',
        // Procedure icons
        'evlt' => '<circle cx="12" cy="12" r="3" /><line x1="12" y1="2" x2="12" y2="6" /><line x1="12" y1="18" x2="12" y2="22" /><line x1="4.93" y1="4.93" x2="7.76" y2="7.76" /><line x1="16.24" y1="16.24" x2="19.07" y2="19.07" /><line x1="2" y1="12" x2="6" y2="12" /><line x1="18" y1="12" x2="22" y2="12" /><line x1="4.93" y1="19.07" x2="7.76" y2="16.24" /><line x1="16.24" y1="7.76" x2="19.07" y2="4.93" />',
        'vein-surgery' => '<path d="M9 2H15" /><path d="M10 2V7C8 8.5 7 11 8 14C9 17 8 19 8 22" /><path d="M14 2V7C16 8.5 17 11 16 14C15 17 16 19 16 22" /><path d="M9 22H15" /><line x1="10" y1="11" x2="14" y2="11" stroke-dasharray="1 1" />',
        'angioplasty' => '<rect x="4" y="5" width="16" height="14" rx="2" stroke-dasharray="3 2" /><line x1="8" y1="5" x2="16" y2="19" /><line x1="12" y1="5" x2="20" y2="19" /><line x1="4" y1="5" x2="12" y2="19" /><line x1="16" y1="5" x2="8" y2="19" /><line x1="20" y1="5" x2="12" y2="19" /><line x1="12" y1="5" x2="4" y2="19" />',
        'embolisation' => '<ellipse cx="12" cy="5" rx="5" ry="2" /><path d="M7 5C7 7.5 17 7.5 17 10C17 12.5 7 12.5 7 15C7 17.5 17 17.5 17 20" /><path d="M17 5C17 7.5 7 7.5 7 10C7 12.5 17 12.5 17 15C17 17.5 7 17.5 7 20" /><ellipse cx="12" cy="20" rx="5" ry="2" />',
        'bypass' => '<path d="M6 3V11C6 14 9 17 12 17C15 17 18 14 18 11V3" /><path d="M12 17V22" /><path d="M4 11H8" /><path d="M16 11H20" />',
        // Hero highlight icons
        'minimally-invasive' => '<circle cx="7" cy="17" r="3" /><circle cx="17" cy="17" r="3" /><circle cx="12" cy="7" r="3" /><line x1="9.5" y1="15" x2="14.5" y2="15" /><line x1="8.5" y1="14.5" x2="10.8" y2="9.5" /><line x1="15.5" y1="14.5" x2="13.2" y2="9.5" />',
        'evidence-based' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" /><path d="M9 12l2 2 4-4" />',
        'personalised-care' => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" /><circle cx="12" cy="7" r="4" /><line x1="18" y1="8" x2="22" y2="8" stroke-width="1.5" /><line x1="18" y1="11" x2="21" y2="11" stroke-width="1.5" />',
        'circulation' => '<circle cx="6" cy="18" r="3" /><circle cx="18" cy="18" r="3" /><circle cx="12" cy="8" r="3" /><path d="M8.5 16.5C10 15 14 15 15.5 16.5" /><path d="M16.5 15.5C15.5 13 13.5 10.5 12 11" /><path d="M7.5 15.5C8.5 13 10.5 10.5 12 11" />',
    ];
@endphp

<svg
    {{ $attributes->merge(['class' => 'w-6 h-6']) }}
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="2"
    stroke-linecap="round"
    stroke-linejoin="round"
>
    {!! $paths[$name] ?? '' !!}
</svg>
{{ $slot ?? '' }}

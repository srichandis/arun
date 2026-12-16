<?php

use App\Models\BlogPost;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;

new #[Title('Blog | Dr. Arun Kumar A')] class extends Component
{
    public function with(): array
    {
        return [
            'posts' => BlogPost::published()->paginate(12),
        ];
    }
}; ?>

<div>
    <x-site.navbar page="blog.index" active-section="blog" />

    <main class="flex-1">
        <!-- Page Banner -->
        <section class="relative bg-slate-950 overflow-hidden">
            <img
                src="{{ asset('assets/images/bg.jpg') }}"
                alt=""
                aria-hidden="true"
                class="absolute inset-0 w-full h-full object-cover object-center opacity-25"
            />
            <div class="absolute inset-0 bg-slate-950/60"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
                <div class="max-w-2xl space-y-5">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-rose-950/80 border border-rose-800/50 rounded-full backdrop-blur">
                        <span class="text-rose-400 text-xs sm:text-sm font-bold tracking-[0.14em] uppercase">Blog &amp; Articles</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-white font-display leading-[1.1]">
                        The Vascular Health Blog
                    </h1>
                    <p class="text-base sm:text-lg text-slate-300 leading-relaxed">
                        Practical articles from Dr. Arun Kumar A's clinic — understanding conditions, treatments, and life after surgery.
                    </p>
                </div>
            </div>
        </section>

        <!-- Posts grid -->
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                @if ($posts->isEmpty())
                    <div class="text-center py-16">
                        <h2 class="text-xl font-bold font-display text-slate-900">No articles yet</h2>
                        <p class="text-sm text-slate-500 mt-2">New articles are on the way — check back soon.</p>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($posts as $post)
                        <a
                            href="{{ route('blog.show', $post->slug) }}"
                            class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-xl hover:border-rose-200 transition-all duration-300 flex flex-col"
                        >
                            <div class="relative h-44 overflow-hidden bg-slate-100">
                                @if ($post->thumbnail)
                                    <img
                                        src="{{ $post->thumbnail }}"
                                        alt="{{ $post->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                    />
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-slate-900 to-[#1a3857] flex items-center justify-center">
                                        <x-lucide-file-text class="w-8 h-8 text-slate-600" />
                                    </div>
                                @endif
                                <span class="absolute top-3 left-3 bg-rose-600 text-white px-2.5 py-0.5 rounded text-[11px] font-semibold">{{ $post->category }}</span>
                            </div>

                            <div class="p-5 flex-1 flex flex-col">
                                <div class="flex items-center gap-3 text-xs text-slate-400 font-medium">
                                    <span>{{ $post->published_at?->format('d M Y') }}</span>
                                </div>

                                <h2 class="mt-2 text-base sm:text-lg font-bold text-slate-900 font-display group-hover:text-rose-700 transition leading-snug">
                                    {{ $post->title }}
                                </h2>
                                <p class="mt-2 text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-3 flex-1">
                                    {{ $post->excerpt }}
                                </p>

                                <span class="mt-4 pt-4 border-t border-slate-100 inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-rose-700 group-hover:text-rose-800">
                                    Read Article
                                    <x-lucide-arrow-right class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" />
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>

                @if ($posts->hasPages())
                    <div class="mt-10">{{ $posts->onEachSide(1)->links() }}</div>
                @endif
            </div>
        </section>

        <x-site.consultation-banner />
    </main>

    <x-site.footer />

    <x-site.whatsapp-button />

    <livewire:site.appointment-modal />
</div>

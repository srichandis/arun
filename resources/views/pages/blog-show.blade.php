<?php

use App\Models\BlogPost;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;

new class extends Component
{
    public ?BlogPost $post = null;

    public function mount(string $slug): void
    {
        $this->post = BlogPost::where('slug', $slug)->first();

        abort_if($this->post === null || ! $this->post->is_published, 404);
    }

    public function with(): array
    {
        return [
            'related' => BlogPost::published()
                ->whereKeyNot($this->post->id)
                ->where('category', $this->post->category)
                ->take(3)
                ->get(),
            'recent' => BlogPost::published()
                ->whereKeyNot($this->post->id)
                ->latest('published_at')
                ->take(3)
                ->get(),
        ];
    }
}; ?>

<div>
    <x-site.navbar page="blog.index" active-section="blog" />

    <main class="flex-1">
        <article>
            <!-- Header -->
            <header class="relative bg-slate-950 overflow-hidden">
                @if ($post->thumbnail)
                    <img
                        src="{{ $post->thumbnail }}"
                        alt=""
                        aria-hidden="true"
                        class="absolute inset-0 w-full h-full object-cover object-center opacity-25"
                    />
                    <div class="absolute inset-0 bg-slate-950/60"></div>
                @endif

                <div class="relative z-10 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
                    <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-300 hover:text-white transition mb-5">
                        <x-lucide-arrow-left class="w-3.5 h-3.5" />
                        Back to Blog
                    </a>
                    <div class="flex flex-wrap items-center gap-3 mb-4">
                        <span class="bg-rose-600 text-white px-2.5 py-0.5 rounded text-[11px] font-semibold">{{ $post->category }}</span>
                        <span class="text-slate-400 text-xs">{{ $post->published_at?->format('d M Y') }}</span>
                    </div>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight text-white font-display leading-[1.15]">
                        {{ $post->title }}
                    </h1>
                    @if (filled($post->excerpt))
                        <p class="mt-4 text-base sm:text-lg text-slate-300 leading-relaxed">{{ $post->excerpt }}</p>
                    @endif
                </div>
            </header>

            <!-- Content -->
            <div class="py-12 bg-white">
                <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="prose prose-slate prose-lg max-w-none
                        prose-headings:font-display prose-headings:text-slate-900
                        prose-a:text-rose-700 prose-a:no-underline hover:prose-a:underline
                        prose-strong:text-slate-900
                        prose-blockquote:border-rose-600 prose-blockquote:text-slate-600
                        prose-img:rounded-2xl">
                        {!! $post->content !!}
                    </div>

                    <!-- Share -->
                    <div class="mt-12 pt-6 border-t border-slate-100 flex flex-wrap items-center gap-4">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Share this article</span>
                        <a href="https://wa.me/?text={{ urlencode($post->title.' — '.url()->current()) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 hover:text-emerald-800 transition">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.52.149-.174.198-.298.297-.497.1-.198.05-.371-.025-.52-.074-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            <span>WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>
        </article>

        <!-- Related -->
        @if ($related->isNotEmpty() || $recent->isNotEmpty())
            <section class="py-14 bg-slate-50/70">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h2 class="text-xl sm:text-2xl font-bold font-display text-slate-900 mb-6">Keep reading</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach (($related->isNotEmpty() ? $related : $recent) as $other)
                            <a
                                href="{{ route('blog.show', $other->slug) }}"
                                class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-lg hover:border-rose-200 transition-all flex flex-col"
                            >
                                <div class="p-5 flex-1 flex flex-col">
                                    <span class="text-[11px] font-semibold text-rose-700 uppercase tracking-wider">{{ $other->category }}</span>
                                    <h3 class="mt-2 text-base font-bold text-slate-900 font-display group-hover:text-rose-700 transition leading-snug">
                                        {{ $other->title }}
                                    </h3>
                                    <p class="mt-2 text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-2 flex-1">{{ $other->excerpt }}</p>
                                    <span class="mt-3 text-xs font-semibold text-rose-700 inline-flex items-center gap-1.5">
                                        Read <x-lucide-arrow-right class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" />
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <x-site.consultation-banner />
    </main>

    <x-site.footer />

    <x-site.whatsapp-button />

    <livewire:site.appointment-modal />
</div>

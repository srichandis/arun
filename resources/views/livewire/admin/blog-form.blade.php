<?php

use App\Models\BlogPost;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Title('Blog Editor | Admin')] class extends Component
{
    public ?BlogPost $post = null;

    #[Validate('required|string|max:255')]
    public string $title = '';

    #[Validate('nullable|string|max:500')]
    public string $excerpt = '';

    #[Validate('required|string|min:20')]
    public string $content = '';

    #[Validate('nullable|string|max:255')]
    public string $thumbnail = '';

    #[Validate('required|string|max:100')]
    public string $category = 'For Patients';

    #[Validate('boolean')]
    public bool $isPublished = false;

    public function mount(?string $slug = null): void
    {
        if ($slug !== null) {
            $this->post = BlogPost::where('slug', $slug)->firstOrFail();

            $this->title = $this->post->title;
            $this->excerpt = $this->post->excerpt ?? '';
            $this->content = $this->post->content;
            $this->thumbnail = $this->post->thumbnail ?? '';
            $this->category = $this->post->category;
            $this->isPublished = $this->post->is_published;
        }
    }

    public function with(): array
    {
        return [
            'categories' => [
                'For Patients',
                'For Medical Professionals',
                'Practice News',
                'Prevention & Wellness',
                'Videos',
            ],
            'heading' => $this->post === null ? 'New Blog Post' : 'Edit Blog Post',
        ];
    }

    public function save(): void
    {
        $validated = $this->validate();

        $wasCreating = $this->post === null;

        $attributes = [
            'title' => $validated['title'],
            'slug' => BlogPost::generateUniqueSlug($validated['title'], $this->post?->id),
            'excerpt' => $validated['excerpt'] !== '' ? $validated['excerpt'] : null,
            'content' => $validated['content'],
            'thumbnail' => $validated['thumbnail'] !== '' ? $validated['thumbnail'] : null,
            'category' => $validated['category'],
            'is_published' => $this->isPublished,
            'published_at' => $this->isPublished ? ($this->post?->published_at ?? now()) : null,
        ];

        if ($wasCreating) {
            BlogPost::create($attributes);
        } else {
            $this->post->update($attributes);
        }

        session()->flash('message', $wasCreating ? 'Blog post created.' : 'Blog post updated.');

        $this->redirect(route('admin.blog.index'), navigate: true);
    }
}; ?>

<x-admin.layout title="Blog Editor | Admin">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold font-display tracking-tight text-slate-900">{{ $heading }}</h1>
                <p class="text-sm text-slate-500 mt-0.5">Write with the rich text editor — formatting is preserved on the website.</p>
            </div>
            <a href="{{ route('admin.blog.index') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-slate-600 hover:text-slate-900 border border-slate-200 rounded-lg transition bg-white">
                <x-lucide-arrow-left class="w-4 h-4" />
                <span>Back</span>
            </a>
        </div>

        <form wire:submit="save" class="space-y-5">
            <div class="bg-white border border-slate-200 rounded-2xl shadow-xs p-6 space-y-5">
                <!-- Title -->
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Title *</label>
                    <input
                        type="text"
                        wire:model="title"
                        placeholder="e.g. Do all varicose veins need treatment?"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-rose-500 text-base font-medium"
                    />
                    @error('title') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Excerpt -->
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Excerpt</label>
                    <textarea
                        wire:model="excerpt"
                        rows="2"
                        placeholder="One or two sentences shown on cards and search results..."
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-rose-500 text-sm"
                    ></textarea>
                    @error('excerpt') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Thumbnail -->
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Thumbnail Image URL</label>
                    <input
                        type="text"
                        wire:model="thumbnail"
                        placeholder="/assets/images/your-image.jpg or https://..."
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-rose-500 text-sm"
                    />
                    @error('thumbnail') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    @if (trim($thumbnail) !== '')
                        <img src="{{ $thumbnail }}" alt="Thumbnail preview" class="mt-3 h-32 w-full object-cover rounded-xl border border-slate-200" />
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Category -->
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Category *</label>
                        <select wire:model="category" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-rose-500 text-sm bg-white">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                        @error('category') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Publish toggle -->
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Visibility</label>
                        <label class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg border border-slate-300 cursor-pointer hover:bg-slate-50 transition">
                            <input type="checkbox" wire:model="isPublished" class="w-4 h-4 rounded border-slate-300 text-rose-700 focus:ring-rose-500" />
                            <span class="text-sm font-medium text-slate-700">{{ $isPublished ? 'Published — visible on website' : 'Draft — hidden from website' }}</span>
                        </label>
                    </div>
                </div>

                <!-- Content editor -->
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Content *</label>
                    <div class="rounded-lg border border-slate-300 overflow-hidden focus-within:ring-2 focus-within:ring-rose-500">
                        <trix-editor
                            input="post-content"
                            class="prose prose-slate max-w-none min-h-[320px] px-4 py-3 focus:outline-none"
                            placeholder="Write the article here..."
                        ></trix-editor>
                        <input id="post-content" type="hidden" wire:model="content" />
                    </div>
                    @error('content') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="flex items-center justify-between gap-4">
                <span class="text-xs text-slate-400">Changes go live immediately when published.</span>
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="save"
                    class="inline-flex items-center gap-2 px-6 py-2.5 disabled:opacity-50 bg-rose-700 hover:bg-rose-800 text-white rounded-lg font-semibold text-sm transition shadow-md cursor-pointer"
                >
                    <x-lucide-save class="w-4 h-4" />
                    <span>{{ $post === null ? 'Create Post' : 'Save Changes' }}</span>
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script src="https://unpkg.com/trix@2.1.15/dist/trix.umd.min.js"></script>
    @endpush
</x-admin.layout>

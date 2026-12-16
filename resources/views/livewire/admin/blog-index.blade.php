<?php

use App\Models\BlogPost;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Title('Blog Posts | Admin')] class extends Component
{
    #[Validate('required|string')]
    public string $search = '';

    #[Computed]
    public function posts()
    {
        return BlogPost::query()
            ->when($this->search !== '', function ($query): void {
                $term = '%'.$this->search.'%';

                $query->where(function ($q) use ($term): void {
                    $q->where('title', 'like', $term)
                        ->orWhere('category', 'like', $term);
                });
            })
            ->orderByDesc('created_at')
            ->paginate(15);
    }

    public function togglePublish(int $postId): void
    {
        $post = BlogPost::findOrFail($postId);

        $post->update([
            'is_published' => ! $post->is_published,
            'published_at' => $post->is_published ? null : ($post->published_at ?? now()),
        ]);
    }

    public function delete(int $postId): void
    {
        BlogPost::findOrFail($postId)->delete();
    }
}; ?>

<x-admin.layout title="Blog Posts | Admin">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold font-display tracking-tight text-slate-900">Blog Posts</h1>
                <p class="text-sm text-slate-500 mt-0.5">Articles published on the website blog.</p>
            </div>
            <div class="flex items-center gap-3">
                <input
                    type="search"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Search posts..."
                    class="w-full sm:w-60 px-3.5 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-rose-500 text-sm bg-white"
                />
                <a href="{{ route('admin.blog.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-rose-700 hover:bg-rose-800 text-white rounded-lg text-sm font-semibold transition shadow-sm whitespace-nowrap">
                    <x-lucide-plus class="w-4 h-4" />
                    <span>New Post</span>
                </a>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Title</th>
                            <th class="px-4 py-3 font-semibold">Category</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">Published</th>
                            <th class="px-4 py-3 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100" wire:loading.class="opacity-50">
                        @forelse ($this->posts as $post)
                            <tr wire:key="post-{{ $post->id }}" class="hover:bg-slate-50/70 transition">
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-900 max-w-sm truncate">{{ $post->title }}</div>
                                    <div class="text-xs text-slate-500">/blog/{{ $post->slug }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex px-2 py-0.5 bg-slate-100 text-slate-700 border border-slate-200 rounded-full text-xs font-medium">{{ $post->category }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($post->is_published)
                                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Published
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Draft
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-500">{{ $post->published_at?->format('d M Y') ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 border border-slate-200 rounded-lg transition">
                                            <x-lucide-eye class="w-3.5 h-3.5" /> View
                                        </a>
                                        <button type="button" wire:click="togglePublish({{ $post->id }})" class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold {{ $post->is_published ? 'text-amber-600 hover:text-white hover:bg-amber-600 border-amber-200 hover:border-amber-600' : 'text-emerald-600 hover:text-white hover:bg-emerald-600 border-emerald-200 hover:border-emerald-600' }} border rounded-lg transition">
                                            {{ $post->is_published ? 'Unpublish' : 'Publish' }}
                                        </button>
                                        <a href="{{ route('admin.blog.edit', $post->slug) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-slate-600 hover:text-white hover:bg-rose-700 border border-slate-200 hover:border-rose-700 rounded-lg transition">
                                            <x-lucide-pencil class="w-3.5 h-3.5" /> Edit
                                        </a>
                                        <button type="button" wire:click="delete({{ $post->id }})" wire:confirm="Delete "{{ $post->title }}"? This cannot be undone." class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-red-600 hover:text-white hover:bg-red-600 border border-red-200 hover:border-red-600 rounded-lg transition">
                                            <x-lucide-trash-2 class="w-3.5 h-3.5" /> Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-12 text-center text-slate-500">
                                    @if ($search !== '')
                                        No posts match <span class="font-semibold">"{{ $search }}"</span>.
                                    @else
                                        No blog posts yet.
                                        <div class="mt-3">
                                            <a href="{{ route('admin.blog.create') }}" class="text-rose-700 font-semibold hover:text-rose-800">Write your first post →</a>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($this->posts->hasPages())
            <div class="mt-6">{{ $this->posts->onEachSide(1)->links() }}</div>
        @endif
    </div>
</x-admin.layout>

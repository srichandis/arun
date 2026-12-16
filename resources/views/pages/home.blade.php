<?php

use App\Models\Article;
use App\Models\Condition;
use App\Models\Procedure;
use Livewire\Volt\Component;

new class extends Component
{
    public function with(): array
    {
        return [
            'conditions' => Condition::orderBy('title')->get(),
            'procedures' => Procedure::all(),
            'articles' => Article::orderBy('id')->get(),
        ];
    }
}; ?>

<div>
    <x-site.navbar />

    <main class="flex-1">
        <x-site.hero />

        <x-site.conditions-section :conditions="$conditions" />

        <x-site.approach-section />

        <x-site.procedures-section :procedures="$procedures" />

        <x-site.about-and-insights :articles="$articles" />

        <x-site.consultation-banner />
    </main>

    <x-site.footer />

    <x-site.whatsapp-button />

    <livewire:site.appointment-modal />
    <x-site.condition-modal :conditions="$conditions" />
    <x-site.procedure-modal :procedures="$procedures" />
    <x-site.profile-modal />
    <x-site.video-modal />
    <x-site.article-modal :articles="$articles" />
</div>

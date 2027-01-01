@extends('layouts.admin')

@section('title', 'Pipeline — Artisan OS')

@section('admin_content')
@php
    $columns = [
        'Nouveau' => [
            ['client' => 'Sophie M.', 'budget' => '800 — 1 200 €', 'tag' => 'Dressing'],
            ['client' => 'Atelier Nord', 'budget' => 'Sur devis', 'tag' => 'Bricolage'],
        ],
        'Contacté' => [
            ['client' => 'Marc D.', 'budget' => '4 500 — 6 000 €', 'tag' => 'Cuisine'],
        ],
        'Devis' => [
            ['client' => 'Julie R.', 'budget' => '2 200 €', 'tag' => 'Salle de bain'],
            ['client' => 'Famille Haas', 'budget' => '1 100 €', 'tag' => 'Meuble'],
        ],
        'Signé' => [
            ['client' => 'B. Zimmermann', 'budget' => '3 800 €', 'tag' => 'Cuisine'],
        ],
        'Terminé' => [
            ['client' => 'C. Muller', 'budget' => '650 €', 'tag' => 'Dressing'],
            ['client' => 'Résidence Les Tilleuls', 'budget' => '12 400 €', 'tag' => 'Cuisine'],
        ],
    ];
@endphp

<div class="px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
    <header class="mx-auto mb-8 max-w-6xl">
        <h1 class="font-serif text-3xl font-semibold tracking-tight text-[#1c1917] sm:text-4xl">Pipeline</h1>
        <p class="mt-2 max-w-xl font-sans text-sm text-stone-500">Vue Kanban — cinq étapes commerciales.</p>
    </header>

    <div class="mx-auto max-w-[1600px] overflow-x-auto pb-4">
        <div class="flex min-w-[1100px] gap-4 lg:min-w-0 lg:gap-5">
            @foreach ($columns as $title => $cards)
                <div class="flex w-[260px] shrink-0 flex-col rounded-sm border border-stone-100 bg-white shadow-sm lg:w-1/5 lg:min-w-0 lg:flex-1">
                    <div class="border-b border-stone-100 px-4 py-3">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="font-sans text-xs font-semibold uppercase tracking-widest text-stone-500">{{ $title }}</h2>
                            <span class="rounded-sm bg-stone-50 px-2 py-0.5 font-mono text-[10px] text-stone-500">{{ count($cards) }}</span>
                        </div>
                    </div>
                    <div class="flex flex-1 flex-col gap-3 p-3">
                        @foreach ($cards as $card)
                            <article class="group cursor-grab rounded-sm border border-stone-100 bg-white p-4 shadow-sm transition hover:border-stone-200 hover:shadow-md active:cursor-grabbing">
                                <div class="flex items-start justify-between gap-2">
                                    <p class="font-sans text-sm font-semibold text-[#1c1917]">{{ $card['client'] }}</p>
                                    <i data-lucide="grip-vertical" class="h-4 w-4 shrink-0 text-stone-300 opacity-0 transition group-hover:opacity-100"></i>
                                </div>
                                <p class="mt-2 font-sans text-xs tabular-nums text-stone-600">{{ $card['budget'] }}</p>
                                <span class="mt-3 inline-flex rounded-sm border border-stone-100 bg-stone-50 px-2 py-1 text-[10px] font-semibold uppercase tracking-wide text-stone-600 {{ $card['tag'] === 'Cuisine' ? 'border-accent/30 bg-accent/10 text-[#1c1917]' : '' }}">{{ $card['tag'] }}</span>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

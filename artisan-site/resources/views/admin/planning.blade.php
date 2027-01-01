@extends('layouts.admin')

@section('title', 'Planning — Artisan OS')

@section('admin_content')
@php
    $chantiers = [
        ['jour' => 'Lundi 14', 'heure' => '09:00', 'titre' => 'Pose cuisine — finitions', 'addr' => '12 Rue des Roses, 68100 Mulhouse', 'query' => '12 Rue des Roses Mulhouse'],
        ['jour' => 'Mardi 15', 'heure' => '14:00', 'titre' => 'Montage dressing IKEA', 'addr' => '8 Avenue de la Paix, 68000 Colmar', 'query' => '8 Avenue de la Paix Colmar'],
        ['jour' => 'Mercredi 16', 'heure' => '10:30', 'titre' => 'Visite technique + mesures', 'addr' => 'Rue du Canal, 68300 Saint-Louis', 'query' => 'Rue du Canal Saint-Louis'],
        ['jour' => 'Jeudi 17', 'heure' => '08:00', 'titre' => 'Livraison & montage armoire', 'addr' => 'Zone Nord, 68200 Mulhouse', 'query' => 'Mulhouse Zone Nord'],
        ['jour' => 'Vendredi 18', 'heure' => '15:30', 'titre' => 'Bricolage luminaires', 'addr' => '21 Rue Principale, 68500 Guebwiller', 'query' => '21 Rue Principale Guebwiller'],
    ];
@endphp

<div class="px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
    <div class="mx-auto max-w-3xl">
        <header class="mb-8">
            <h1 class="font-serif text-3xl font-semibold tracking-tight text-[#1c1917] sm:text-4xl">Planning</h1>
            <p class="mt-2 font-sans text-sm text-stone-500">Chantiers de la semaine — démonstration.</p>
        </header>

        <ul class="space-y-3">
            @foreach ($chantiers as $c)
                @php
                    $mapsUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($c['query']);
                @endphp
                <li class="rounded-sm border border-stone-100 bg-white p-5 shadow-sm transition hover:shadow-md">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="flex gap-4">
                            <div class="flex shrink-0 flex-col items-center justify-center rounded-sm border border-stone-100 bg-stone-50 px-3 py-2 text-center">
                                <i data-lucide="clock" class="h-4 w-4 text-accent"></i>
                                <span class="mt-1 font-sans text-xs font-semibold tabular-nums text-[#1c1917]">{{ $c['heure'] }}</span>
                                <span class="mt-0.5 font-sans text-[10px] text-stone-500">{{ $c['jour'] }}</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="font-serif text-base font-semibold text-[#1c1917]">{{ $c['titre'] }}</p>
                                <a
                                    href="{{ $mapsUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="mt-2 inline-flex items-start gap-2 font-sans text-sm text-stone-600 transition hover:text-accent"
                                >
                                    <i data-lucide="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-accent"></i>
                                    <span class="leading-snug underline decoration-stone-200 underline-offset-2 hover:decoration-accent">{{ $c['addr'] }}</span>
                                </a>
                            </div>
                        </div>
                        <a
                            href="{{ $mapsUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex shrink-0 items-center justify-center gap-2 self-start rounded-sm border border-stone-200 bg-white px-4 py-2 font-sans text-xs font-semibold text-[#1c1917] shadow-sm transition hover:border-stone-300"
                        >
                            Maps
                            <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endsection

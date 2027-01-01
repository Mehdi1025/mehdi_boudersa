@extends('layouts.admin')

@section('title', 'Portfolio — Artisan OS')

@section('admin_content')
@php
    $images = [
        ['src' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=400&h=400&fit=crop', 'label' => 'Cuisine'],
        ['src' => 'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?w=400&h=400&fit=crop', 'label' => 'Dressing'],
        ['src' => 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?w=400&h=400&fit=crop', 'label' => 'Salon'],
        ['src' => 'https://images.unsplash.com/photo-1581094288338-2314dddb7ece?w=400&h=400&fit=crop', 'label' => 'Atelier'],
        ['src' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=400&h=400&fit=crop', 'label' => 'Cuisine ouverte'],
        ['src' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?w=400&h=400&fit=crop', 'label' => 'Salle de bain'],
    ];
@endphp

<div
    class="px-4 py-8 sm:px-6 lg:px-8 lg:py-10"
    x-data="{
        uploadOpen: false,
        dragging: false,
        fileName: null,
        toggle() { this.uploadOpen = !this.uploadOpen; this.$nextTick(() => { if (typeof lucide !== 'undefined') lucide.createIcons(); }); },
        handleDrop(e) {
            this.dragging = false;
            const f = e.dataTransfer?.files?.[0];
            this.fileName = f ? f.name : null;
        },
        handleFile(e) {
            const f = e.target.files?.[0];
            this.fileName = f ? f.name : null;
        }
    }"
>
    <div class="mx-auto max-w-6xl">
        <header class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="font-serif text-3xl font-semibold tracking-tight text-[#1c1917] sm:text-4xl">Portfolio</h1>
                <p class="mt-2 font-sans text-sm text-stone-500">Réalisations affichées sur le site (démo).</p>
            </div>
            <button
                type="button"
                class="inline-flex items-center justify-center gap-2 rounded-sm bg-[#1c1917] px-5 py-2.5 font-sans text-sm font-semibold text-white shadow-sm transition hover:bg-[#1c1917]/90"
                @click="toggle()"
            >
                <i data-lucide="upload" class="h-4 w-4"></i>
                Upload
            </button>
        </header>

        <div
            x-show="uploadOpen"
            x-transition
            x-cloak
            class="mb-10 overflow-hidden rounded-sm border border-stone-100 bg-white shadow-sm"
        >
            <div class="border-b border-stone-100 px-5 py-4">
                <h2 class="font-serif text-lg text-[#1c1917]">Ajouter une réalisation</h2>
                <p class="mt-1 font-sans text-xs text-stone-500">Simulation — aucun envoi serveur.</p>
            </div>
            <div
                class="relative m-5 flex min-h-[180px] flex-col items-center justify-center rounded-sm border-2 border-dashed px-6 py-10 text-center transition-colors"
                :class="dragging ? 'border-accent bg-accent/5' : 'border-stone-200 bg-stone-50/50'"
                @dragover.prevent="dragging = true"
                @dragleave.prevent="dragging = false"
                @drop.prevent="handleDrop($event)"
            >
                <i data-lucide="image-plus" class="h-10 w-10 text-stone-400"></i>
                <p class="mt-4 font-sans text-sm text-stone-600">Glissez une image ou choisissez un fichier</p>
                <label class="mt-6 cursor-pointer rounded-sm border border-stone-200 bg-white px-4 py-2 font-sans text-xs font-semibold text-[#1c1917] shadow-sm transition hover:border-stone-300">
                    Parcourir
                    <input type="file" class="sr-only" accept="image/*" multiple @@change="handleFile($event)">
                </label>
                <p x-show="fileName" x-text="fileName ? 'Fichier : ' + fileName : ''" class="mt-4 font-mono text-xs text-accent"></p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($images as $img)
                <figure class="group overflow-hidden rounded-sm border border-stone-100 bg-white shadow-sm transition hover:shadow-md">
                    <div class="relative aspect-square overflow-hidden">
                        <img src="{{ $img['src'] }}" alt="{{ $img['label'] }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                    </div>
                    <figcaption class="border-t border-stone-100 px-3 py-2">
                        <span class="block truncate font-sans text-xs font-medium text-[#1c1917]">{{ $img['label'] }}</span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</div>
@endsection

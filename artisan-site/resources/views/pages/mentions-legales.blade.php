@extends('layouts.app')

@section('title', 'Mentions légales | '.config('dhs.brand'))

@section('content')
<section class="py-20 lg:py-28">
    <div class="mx-auto max-w-3xl px-6 lg:px-10">
        <h1 class="font-serif text-4xl font-bold text-stone-900">Mentions légales</h1>
        <div class="mt-10 max-w-none space-y-6 text-stone-600 leading-relaxed">
            <p><strong>Éditeur du site :</strong> {{ config('dhs.brand') }} — {{ config('dhs.owner') }}</p>
            <p><strong>Contact :</strong> <a href="tel:{{ config('dhs.phone_e164') }}" class="text-accent-dark">{{ config('dhs.phone_display') }}</a> — <a href="mailto:{{ config('dhs.email') }}" class="text-accent-dark">{{ config('dhs.email') }}</a></p>
            <p><strong>Activité :</strong> Menuiserie, montage de meubles, installation de cuisines et bricolage — intervention Haut-Rhin (68) et Alsace.</p>
            <p><strong>Hébergement :</strong> À compléter avec les coordonnées de votre hébergeur (nom, adresse).</p>
            <p>Les contenus (textes, visuels) sont protégés. Toute reproduction sans autorisation est interdite.</p>
        </div>
    </div>
</section>
@endsection
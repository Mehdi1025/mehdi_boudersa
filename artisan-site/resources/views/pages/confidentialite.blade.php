@extends('layouts.app')

@section('title', 'Politique de confidentialité | '.config('dhs.brand'))

@section('content')
<section class="py-20 lg:py-28">
    <div class="mx-auto max-w-3xl px-6 lg:px-10">
        <h1 class="font-serif text-4xl font-bold text-stone-900">Politique de confidentialité</h1>
        <div class="mt-10 space-y-6 text-stone-600 leading-relaxed">
            <p>{{ config('dhs.brand') }} traite vos données uniquement pour répondre à vos demandes de devis et vous recontacter.</p>
            <p><strong>Données collectées :</strong> nom, email, téléphone, message — via le formulaire de contact.</p>
            <p><strong>Conservation :</strong> le temps nécessaire au suivi commercial, puis suppression sur demande.</p>
            <p><strong>Vos droits :</strong> accès, rectification, suppression — contactez <a href="mailto:{{ config('dhs.email') }}" class="text-accent-dark">{{ config('dhs.email') }}</a>.</p>
            <p>Aucune revente de données à des tiers. Cookies techniques uniquement pour le bon fonctionnement du site.</p>
        </div>
    </div>
</section>
@endsection
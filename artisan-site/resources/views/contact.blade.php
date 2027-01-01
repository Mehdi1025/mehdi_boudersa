@extends('layouts.app')

@section('title', 'Contact — '.config('dhs.brand').' | Devis gratuit Mulhouse, Colmar')
@section('description', 'Contactez '.config('dhs.owner').' pour un devis gratuit. Montage de meubles, bricolage, installation de cuisines à Mulhouse, Colmar et en Alsace.')

@section('content')
    <section class="py-24 bg-[#fafaf8]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="inline-block px-4 py-2 mb-4 text-sm font-medium text-accent-dark border border-accent-dark/40 rounded-sm">Contact</span>
                <h1 class="text-4xl sm:text-5xl font-bold text-black leading-tight mb-4 font-serif">Parlons de votre projet</h1>
                <p class="text-lg text-black/70">Remplissez le formulaire ou appelez directement le <a href="tel:{{ config('dhs.phone_e164') }}" class="font-semibold text-stone-900 underline decoration-accent">{{ config('dhs.phone_display') }}</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-20 items-start">
                <div class="space-y-12">
                    <div>
                        <h2 class="text-2xl font-bold text-black mb-8 font-serif">Coordonnées</h2>
                        <div class="space-y-8 text-black/70">
                            <div class="flex items-start gap-5">
                                <div class="w-12 h-12 flex-shrink-0 flex items-center justify-center bg-accent/10 rounded-sm">
                                    <svg class="w-6 h-6 text-accent-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-black mb-1">Zone d'intervention</p>
                                    <p>{{ implode(', ', array_slice(config('dhs.cities'), 0, 4)) }} et Haut-Rhin (68)</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-5">
                                <div class="w-12 h-12 flex-shrink-0 flex items-center justify-center bg-accent/10 rounded-sm">
                                    <svg class="w-6 h-6 text-accent-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-black mb-1">Téléphone</p>
                                    <p><a href="tel:{{ config('dhs.phone_e164') }}" class="text-stone-900 font-semibold hover:text-accent-dark">{{ config('dhs.phone_display') }}</a></p>
                                </div>
                            </div>
                            <div class="flex items-start gap-5">
                                <div class="w-12 h-12 flex-shrink-0 flex items-center justify-center bg-accent/10 rounded-sm">
                                    <svg class="w-6 h-6 text-accent-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-black mb-1">Email</p>
                                    <p><a href="mailto:{{ config('dhs.email') }}" class="text-stone-900 font-semibold hover:text-accent-dark">{{ config('dhs.email') }}</a></p>
                                </div>
                            </div>
                            <div class="flex items-start gap-5">
                                <div class="w-12 h-12 flex-shrink-0 flex items-center justify-center bg-accent/10 rounded-sm">
                                    <svg class="w-6 h-6 text-accent-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-black mb-1">Réponse</p>
                                    <p>Sous 24h ouvrées</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pt-8 border-t border-black/10">
                        <p class="text-black/70 leading-relaxed">
                            Nous intervenons à <strong class="text-black">Mulhouse</strong>, <strong class="text-black">Colmar</strong> et dans toute l'<strong class="text-black">Alsace</strong> pour vos projets de montage de meubles, installation de cuisines et travaux de bricolage. Devis gratuit et sans engagement.
                        </p>
                    </div>
                </div>

                <div class="bg-[#fafaf8] p-10 sm:p-12 rounded-sm border border-black/5 shadow-sm">
                    <h2 class="text-xl font-bold text-black mb-8">Envoyez-nous un message</h2>

                    @if (session('success'))
                    <div class="mb-6 rounded-sm border border-accent/40 bg-accent/10 px-4 py-3 text-sm font-medium text-stone-900" role="status">
                        {{ session('success') }}
                    </div>
                    @endif

                    @if ($errors->any())
                    <div class="mb-6 rounded-sm border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div>
                            <label for="name" class="block text-sm font-medium text-black mb-2">Nom complet *</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                class="w-full px-4 py-3.5 bg-white border border-black/10 rounded-sm text-black placeholder-black/40 focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent transition-all"
                                placeholder="Votre nom">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-black mb-2">Email *</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                class="w-full px-4 py-3.5 bg-white border border-black/10 rounded-sm text-black placeholder-black/40 focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent transition-all"
                                placeholder="votre@email.fr">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-black mb-2">Téléphone *</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required
                                class="w-full px-4 py-3.5 bg-white border border-black/10 rounded-sm text-black placeholder-black/40 focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent transition-all"
                                placeholder="06 00 00 00 00">
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium text-black mb-2">Message *</label>
                            <textarea id="message" name="message" rows="5" required
                                class="w-full px-4 py-3.5 bg-white border border-black/10 rounded-sm text-black placeholder-black/40 focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent transition-all resize-none"
                                placeholder="Décrivez votre projet : type de prestation, lieu, délai souhaité...">{{ old('message') }}</textarea>
                        </div>
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center px-8 py-4 bg-accent text-black text-base font-semibold rounded-sm hover:bg-accent-dark transition-all duration-300 shadow-sm">
                            Envoyer ma demande
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
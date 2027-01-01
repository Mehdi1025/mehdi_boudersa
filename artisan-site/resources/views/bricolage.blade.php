@extends('layouts.app')

@section('title', 'Bricolage & Finitions | DREAM\'S HOUSE SERVICES')
@section('description', 'Home Care & finitions en Haut-Rhin : fixations, électricité légère, plomberie sanitaire, petites rénovations. Intervention minutieuse, tarif transparent dès 50 €.')

@section('content')

    <section class="relative min-h-[70vh] flex flex-col items-start justify-center overflow-hidden bg-[#fafaf8] pt-28 pb-16">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_80%_50%_at_80%_0%,rgba(209,188,111,0.08),transparent_60%)]"></div>

        <div class="container mx-auto px-6 lg:px-12 z-10 relative">
            <div class="max-w-3xl opacity-0 animate-fade-in-up" style="animation-fill-mode: forwards;">
                <div class="flex items-center gap-4 mb-8">
                    <span class="h-px w-12 bg-accent"></span>
                    <p class="font-mono text-[10px] font-bold uppercase tracking-[0.4em] text-accent">Home Care & Bricolage</p>
                </div>

                <h1 class="text-[clamp(2.5rem,6vw,5rem)] font-serif font-bold tracking-tight text-stone-900 mb-8 leading-[1.05]">
                    Le détail qui change <br>
                    <span class="italic text-stone-400 font-normal">absolument <span class="text-stone-900 relative inline-block">tout.<span class="absolute -bottom-2 left-0 w-full h-px bg-accent"></span></span></span>
                </h1>

                <p class="text-lg text-stone-600 max-w-xl leading-relaxed mb-10">
                    Une plinthe manquante, un luminaire à poser, une fuite sous l'évier. Ne laissez pas les petits tracas gâcher l'esthétique de votre intérieur. Confiez vos finitions à un œil expert.
                </p>

                <div class="flex flex-wrap items-center gap-6">
                    <a href="#services" class="inline-flex items-center justify-center gap-2 rounded-full bg-stone-900 px-8 py-4 text-xs font-bold uppercase tracking-widest text-white transition-all hover:bg-accent hover:text-stone-900">
                        Voir les interventions
                    </a>
                    <p class="font-serif italic text-stone-500 text-lg">À partir de 50 €</p>
                </div>
            </div>
        </div>

        <div class="absolute right-0 bottom-0 w-1/3 h-2/3 opacity-0 animate-fade-in-up hidden lg:block" style="animation-delay: 300ms; animation-fill-mode: forwards;">
            <img src="https://images.unsplash.com/photo-1581094288338-2314dddb7ece?auto=format&fit=crop&w=800&q=80" alt="Outils de précision" class="w-full h-full object-cover object-left-top rounded-tl-[4rem] shadow-2xl grayscale-[20%]">
        </div>
    </section>

    <section id="services" class="py-24 lg:py-36 bg-white relative z-10"
        x-data="{
            activeImage: 'https://images.unsplash.com/photo-1540569014015-19a7be504e3a?auto=format&fit=crop&w=1000&q=80',
            services: [
                {
                    id: 1,
                    title: 'Fixations & Accroches',
                    desc: 'Installation sécurisée et parfaitement de niveau pour vos écrans TV, cadres lourds, miroirs, étagères et tringles à rideaux. Fini les murs abîmés.',
                    img: 'https://images.unsplash.com/photo-1540569014015-19a7be504e3a?auto=format&fit=crop&w=1000&q=80'
                },
                {
                    id: 2,
                    title: 'Électricité Légère',
                    desc: 'Remplacement de prises murales, installation de luminaires complexes, appliques et lustres. Une mise en lumière soignée de vos pièces.',
                    img: 'https://images.unsplash.com/photo-1558487661-9d4f01e2ad64?auto=format&fit=crop&w=1000&q=80'
                },
                {
                    id: 3,
                    title: 'Plomberie Sanitaire',
                    desc: 'Remplacement de robinetterie, réparation de petites fuites sous évier, installation de colonnes de douche et débouchage rapide.',
                    img: 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=1000&q=80'
                },
                {
                    id: 4,
                    title: 'Petite Rénovation',
                    desc: 'Retouches de peinture, pose de plinthes, jointoiement silicone parfait pour cuisine et salle de bain, rabotage de portes.',
                    img: 'https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=1000&q=80'
                }
            ]
        }"
    >
        <div class="container mx-auto px-6 lg:px-12 max-w-7xl">
            <div class="flex flex-col lg:flex-row gap-16 lg:gap-24 relative items-start">

                <div class="w-full lg:w-1/2 lg:py-20">
                    <h2 class="text-3xl font-serif font-bold text-stone-900 mb-12">Le catalogue <span class="italic text-accent">d'interventions.</span></h2>

                    <div class="flex flex-col gap-0 border-t border-stone-200">
                        <template x-for="service in services" :key="service.id">
                            <div
                                @@mouseenter="activeImage = service.img"
                                class="group cursor-pointer border-b border-stone-200 py-8 transition-colors duration-300 hover:bg-[#fafaf8] px-4 -mx-4 rounded-lg"
                            >
                                <div class="flex justify-between items-center mb-3">
                                    <h3 class="text-2xl font-serif font-bold text-stone-900 group-hover:text-accent transition-colors duration-300" x-text="service.title"></h3>
                                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-stone-200 text-stone-400 group-hover:border-accent group-hover:bg-accent group-hover:text-stone-900 transition-all duration-300 -rotate-45 group-hover:rotate-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7"/></svg>
                                    </span>
                                </div>
                                <p class="text-stone-600 leading-relaxed pr-8" x-text="service.desc"></p>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="hidden lg:block w-full lg:w-1/2 sticky top-32 h-[70vh]">
                    <div class="w-full h-full relative rounded-2xl overflow-hidden shadow-2xl">
                        <img :src="activeImage" alt="Détail d'intervention de bricolage" class="absolute inset-0 w-full h-full object-cover transition-opacity duration-500 ease-in-out">
                        <div class="absolute inset-0 ring-1 ring-inset ring-black/10 rounded-2xl"></div>
                        <div class="absolute bottom-6 left-6 bg-white/90 backdrop-blur-md px-6 py-3 rounded-full flex items-center gap-3 shadow-lg">
                            <span class="relative flex h-3 w-3">
                              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-accent opacity-75"></span>
                              <span class="relative inline-flex rounded-full h-3 w-3 bg-accent"></span>
                            </span>
                            <span class="font-mono text-[10px] font-bold uppercase tracking-widest text-stone-900">Intervention Minutieuse</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="py-24 bg-stone-900 text-white relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,rgba(209,188,111,0.1),transparent_50%)]"></div>

        <div class="container mx-auto px-6 lg:px-12 max-w-5xl relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">

                <div>
                    <p class="font-mono text-[10px] font-bold uppercase tracking-[0.4em] text-accent mb-4">Transparence</p>
                    <h2 class="text-4xl font-serif font-bold mb-6">Tarification & <span class="italic text-accent">Urgence</span></h2>
                    <p class="text-stone-400 leading-relaxed mb-8">Pas de mauvaises surprises. Nos interventions de petit bricolage et dépannage sont facturées avec transparence, selon la complexité et le matériel nécessaire.</p>

                    <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl p-6 mb-6">
                        <div class="flex justify-between items-center mb-2">
                            <span class="font-bold text-lg">Forfait Intervention Simple</span>
                            <span class="font-serif text-2xl text-accent font-bold">50 €</span>
                        </div>
                        <p class="text-xs text-stone-400 uppercase tracking-widest">Déplacement (Mulhouse +15km) & 1ère heure incluse.</p>
                    </div>

                    <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl p-6">
                        <div class="flex justify-between items-center mb-2">
                            <span class="font-bold text-lg">Projets Multiples</span>
                            <span class="font-serif text-2xl text-accent font-bold">Sur Devis</span>
                        </div>
                        <p class="text-xs text-stone-400 uppercase tracking-widest">Évaluation gratuite sous 24h.</p>
                    </div>
                </div>

                <div class="flex flex-col gap-8">
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-12 h-12 rounded-full bg-accent/20 flex items-center justify-center text-accent">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold mb-1">Prise de contact rapide</h4>
                            <p class="text-sm text-stone-400">Envoyez-nous une photo de ce qu'il faut réparer ou installer par WhatsApp ou via le formulaire.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-12 h-12 rounded-full bg-accent/20 flex items-center justify-center text-accent">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold mb-1">Intervention propre</h4>
                            <p class="text-sm text-stone-400">Nous arrivons avec le bon matériel, protégeons la zone, et repartons en laissant tout impeccable.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="py-24 bg-white text-center relative border-t border-stone-200">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl lg:text-5xl font-serif font-bold text-stone-900 mb-8">Un petit projet en attente ?</h2>
            <p class="text-lg text-stone-600 max-w-2xl mx-auto mb-12">Ne repoussez plus à demain ce qui peut être réglé parfaitement aujourd'hui.</p>

            <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                <a href="{{ route('contact') }}" class="w-full sm:w-auto inline-flex items-center justify-center bg-stone-900 text-white px-10 py-5 rounded-sm font-bold uppercase tracking-widest text-sm transition-all hover:bg-accent hover:text-stone-900 shadow-xl">
                    Demander un devis
                </a>
                <a href="tel:+33749339015" class="w-full sm:w-auto inline-flex items-center justify-center gap-3 border-2 border-stone-200 bg-transparent text-stone-900 px-10 py-5 rounded-sm font-bold uppercase tracking-widest text-sm transition-all hover:border-stone-900">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    07 49 33 90 15
                </a>
            </div>
        </div>
    </section>

@endsection

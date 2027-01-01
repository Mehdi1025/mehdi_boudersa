@extends('layouts.app')

@section('title', 'Montage de Meubles & Dressings | DREAM\'S HOUSE SERVICES')

@section('content')

    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .animate-float { animation: float 3s ease-in-out infinite; }
        .delay-100 { animation-delay: 100ms; transition-delay: 100ms; }
        .delay-200 { animation-delay: 200ms; transition-delay: 200ms; }
        .delay-300 { animation-delay: 300ms; transition-delay: 300ms; }
        .delay-500 { animation-delay: 500ms; transition-delay: 500ms; }
    </style>

    <section class="w-full overflow-hidden bg-white py-20 lg:py-32 relative z-10" x-data="{ shown: false }" x-init="setTimeout(() => shown = true, 100)">
        <div class="container mx-auto px-6 lg:px-12 grid grid-cols-1 items-center gap-16 lg:grid-cols-2 lg:gap-8">

            <div class="flex flex-col items-center text-center lg:items-start lg:text-left">
                <p class="text-accent font-bold tracking-widest uppercase mb-4 text-sm opacity-0 transition-all duration-700 transform translate-y-8" :class="shown ? '!opacity-100 !translate-y-0' : ''">
                    Partenaire IKEA TaskRabbit
                </p>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-serif font-bold tracking-tight text-black leading-[1.1] opacity-0 transition-all duration-700 delay-100 transform translate-y-8" :class="shown ? '!opacity-100 !translate-y-0' : ''">
                    Fini le casse-tête <br><span class="italic text-accent">des notices complexes.</span>
                </h1>
                <p class="mt-6 max-w-lg text-lg text-gray-600 leading-relaxed opacity-0 transition-all duration-700 delay-200 transform translate-y-8" :class="shown ? '!opacity-100 !translate-y-0' : ''">
                    DREAM'S HOUSE SERVICES assemble vos meubles de toutes marques rapidement et solidement. Gagnez du temps et évitez le stress du montage.
                </p>

                <div class="mt-10 flex flex-wrap justify-center gap-4 lg:justify-start opacity-0 transition-all duration-700 delay-300 transform translate-y-8" :class="shown ? '!opacity-100 !translate-y-0' : ''">
                    <a href="{{ route('contact') }}" class="px-8 py-4 bg-black text-white font-bold tracking-widest uppercase text-sm hover:bg-accent hover:text-black transition-colors shadow-lg">
                        Demander un devis
                    </a>
                    <a href="#prestations" class="px-8 py-4 border-2 border-gray-200 text-black font-bold tracking-widest uppercase text-sm hover:border-black transition-colors">
                        Ce que je monte
                    </a>
                </div>

                <div class="mt-12 flex flex-wrap justify-center gap-8 lg:justify-start opacity-0 transition-all duration-700 delay-500 transform translate-y-8" :class="shown ? '!opacity-100 !translate-y-0' : ''">
                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-accent/10 text-accent">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div class="text-left">
                            <p class="text-2xl font-bold text-black">500+</p>
                            <p class="text-sm text-gray-500 font-medium uppercase tracking-wider">Meubles montés</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-accent/10 text-accent">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="text-left">
                            <p class="text-2xl font-bold text-black">10 ans</p>
                            <p class="text-sm text-gray-500 font-medium uppercase tracking-wider">D'expérience</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative h-[450px] sm:h-[600px] w-full mt-10 lg:mt-0">
                <div class="absolute -top-4 left-1/4 h-24 w-24 rounded-full bg-accent/20 animate-float"></div>
                <div class="absolute bottom-10 right-1/4 h-16 w-16 rounded-lg bg-gray-200 animate-float" style="animation-delay: 1s;"></div>

                <div class="absolute left-1/2 top-0 h-56 w-56 sm:h-72 sm:w-72 -translate-x-1/2 rounded-sm bg-white p-2 shadow-2xl opacity-0 transition-all duration-1000 transform scale-75 rotate-[-5deg]" :class="shown ? '!opacity-100 !scale-100 !rotate-0' : ''">
                    <img src="https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?w=800&q=80" alt="Montage de dressing" class="h-full w-full object-cover grayscale-[10%]">
                </div>

                <div class="absolute right-0 top-1/3 h-48 w-48 sm:h-64 sm:w-64 rounded-sm bg-white p-2 shadow-2xl opacity-0 transition-all duration-1000 delay-200 transform scale-75 rotate-[10deg]" :class="shown ? '!opacity-100 !scale-100 !rotate-6' : ''" style="z-index: 2;">
                    <img src="https://images.unsplash.com/photo-1524758631624-e2822e304c36?w=800&q=80" alt="Montage meuble salon" class="h-full w-full object-cover grayscale-[10%]">
                </div>

                <div class="absolute bottom-0 left-0 h-40 w-40 sm:h-56 sm:w-56 rounded-sm bg-white p-2 shadow-2xl opacity-0 transition-all duration-1000 delay-500 transform scale-75 rotate-[-15deg]" :class="shown ? '!opacity-100 !scale-100 !-rotate-6' : ''" style="z-index: 3;">
                    <img src="https://images.unsplash.com/photo-1581141849291-1125c7b692b5?w=800&q=80" alt="Outils menuiserie" class="h-full w-full object-cover grayscale-[10%]">
                </div>
            </div>
        </div>
    </section>

    <section id="prestations" class="py-24 lg:py-32 bg-gray-50 border-t border-gray-100" x-data="{ shown: false }" x-intersect.once="shown = true">
        <div class="container mx-auto px-6 lg:px-12">
            <div class="text-center mb-16 opacity-0 transition-all duration-700 translate-y-10" :class="shown ? '!opacity-100 !translate-y-0' : ''">
                <h2 class="text-3xl lg:text-5xl font-serif font-bold text-black mb-4">Équipez votre maison <span class="italic text-accent">de A à Z.</span></h2>
                <p class="text-lg text-gray-600">Peu importe la marque ou la complexité, je m'occupe de tout.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-white p-8 shadow-sm hover:shadow-xl transition-all duration-500 border-t-4 border-transparent hover:border-accent opacity-0 translate-y-10" :class="shown ? '!opacity-100 !translate-y-0' : ''" style="transition-delay: 100ms;">
                    <div class="mb-6 text-accent"><svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 3h16v18H4zM12 3v18M10 11v2M14 11v2M6 21v1M18 21v1"/></svg></div>
                    <h3 class="text-xl font-bold mb-3">Dressings & Armoires</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Montage d'armoires PAX, aménagements sur-mesure, penderies et portes coulissantes.</p>
                </div>
                <div class="bg-white p-8 shadow-sm hover:shadow-xl transition-all duration-500 border-t-4 border-transparent hover:border-accent opacity-0 translate-y-10" :class="shown ? '!opacity-100 !translate-y-0' : ''" style="transition-delay: 200ms;">
                    <div class="mb-6 text-accent"><svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 11V7a2 2 0 012-2h10a2 2 0 012 2v4M3 11a2 2 0 014 0v3h10v-3a2 2 0 014 0v6H3zM5 17v2M19 17v2"/></svg></div>
                    <h3 class="text-xl font-bold mb-3">Salon & Séjour</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Canapés, meubles TV, tables basses, bibliothèques et étagères murales.</p>
                </div>
                <div class="bg-white p-8 shadow-sm hover:shadow-xl transition-all duration-500 border-t-4 border-transparent hover:border-accent opacity-0 translate-y-10" :class="shown ? '!opacity-100 !translate-y-0' : ''" style="transition-delay: 300ms;">
                    <div class="mb-6 text-accent"><svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 19v-6a2 2 0 012-2h14a2 2 0 012 2v6M3 16h18M5 11V6a1 1 0 011-1h12a1 1 0 011 1v5M8 11V9h8v2"/></svg></div>
                    <h3 class="text-xl font-bold mb-3">Chambre & Literie</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Cadres de lit, lits superposés, tables de chevet, commodes et coiffeuses.</p>
                </div>
                <div class="bg-white p-8 shadow-sm hover:shadow-xl transition-all duration-500 border-t-4 border-transparent hover:border-accent opacity-0 translate-y-10" :class="shown ? '!opacity-100 !translate-y-0' : ''" style="transition-delay: 400ms;">
                    <div class="mb-6 text-accent"><svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v6M6 15a6 6 0 0112 0zM10 15a2 2 0 004 0M9 2h6"/></svg></div>
                    <h3 class="text-xl font-bold mb-3">Aménagements divers</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Meubles de salle de bain, luminaires, lustres et pose de tringles à rideaux.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 lg:py-32 bg-black text-white overflow-hidden" x-data="{ shown: false }" x-intersect.once="shown = true">
        <div class="container mx-auto px-6 lg:px-12">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="relative opacity-0 transition-all duration-1000 -translate-x-20" :class="shown ? '!opacity-100 !translate-x-0' : ''">
                    <div class="absolute inset-0 bg-accent translate-x-4 translate-y-4"></div>
                    <div class="relative z-10 overflow-hidden"><img data-slide src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=800&q=80" alt="Montage précis Menuiserie" class="w-full aspect-[4/5] object-cover grayscale-[20%]"></div>
                </div>

                <div class="opacity-0 transition-all duration-1000 translate-x-20" :class="shown ? '!opacity-100 !translate-x-0' : ''">
                    <h2 class="text-3xl lg:text-5xl font-serif font-bold mb-8 leading-tight">
                        Un travail rapide, <br><span class="italic text-accent">propre et garanti.</span>
                    </h2>
                    <div class="space-y-8">
                        <div class="flex items-start gap-4">
                            <div class="text-accent mt-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div>
                            <div>
                                <h4 class="font-bold text-lg mb-1">Gain de temps précieux</h4>
                                <p class="text-gray-400">Ce qui vous prendrait un week-end entier est réalisé en quelques heures grâce à l'outillage professionnel et l'habitude.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="text-accent mt-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div>
                            <div>
                                <h4 class="font-bold text-lg mb-1">Solidité assurée</h4>
                                <p class="text-gray-400">Finis les meubles qui vacillent. Chaque vis est serrée correctement, les équerrages sont vérifiés au niveau.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="text-accent mt-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div>
                            <div>
                                <h4 class="font-bold text-lg mb-1">Respect de votre intérieur</h4>
                                <p class="text-gray-400">Je protège vos sols, j'évacue les cartons si nécessaire, et je laisse la pièce impeccable après mon départ.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-accent text-black" x-data="{ shown: false }" x-intersect.once="shown = true">
        <div class="container mx-auto px-6 text-center max-w-3xl opacity-0 transition-all duration-1000 translate-y-10" :class="shown ? '!opacity-100 !translate-y-0' : ''">
            <h2 class="text-3xl lg:text-5xl font-serif font-bold mb-8 leading-tight">Prêt à profiter de votre nouveau mobilier ?</h2>
            <p class="text-black/80 mb-12 text-lg">Demandez un devis gratuit. Intervention rapide sur Mulhouse, Colmar et dans tout le Haut-Rhin.</p>
            <a href="{{ route('contact') }}" class="inline-block bg-black text-white px-10 py-5 uppercase tracking-widest text-sm font-bold hover:bg-white hover:text-black transition-colors shadow-2xl">
                Me contacter maintenant
            </a>
        </div>
    </section>
@endsection

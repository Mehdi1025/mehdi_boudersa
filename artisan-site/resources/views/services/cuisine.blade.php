@extends('layouts.app')

@section('title', 'Installation de Cuisine sur-mesure Haut-Rhin | DREAM\'S HOUSE SERVICES')

@section('content')

    <section class="relative overflow-hidden bg-white text-black min-h-screen flex flex-col pt-24"
        x-data="{
            offsetX: -50,
            images: [
                'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=600&q=80',
                'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=600&q=80',
                'https://images.unsplash.com/photo-1600566752355-35792bedcfea?w=600&q=80',
                'https://images.unsplash.com/photo-1505691938895-1758d7feb511?w=600&q=80',
                'https://images.unsplash.com/photo-1556909212-d5b604d0c90d?w=600&q=80',
                'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&q=80'
            ],
            radius: 480,
            cardSize: 120,
            startAngle: 20,
            endAngle: 160,
            init() {
                this.updateDimensions();
                window.addEventListener('resize', () => this.updateDimensions());
            },
            updateDimensions() {
                const width = window.innerWidth;
                if (width < 640) {
                    this.radius = 260; this.cardSize = 80;
                } else if (width < 1024) {
                    this.radius = 360; this.cardSize = 100;
                } else {
                    this.radius = 480; this.cardSize = 120;
                }
            },
            getTransform(index) {
                const count = Math.max(this.images.length, 2);
                const step = (this.endAngle - this.startAngle) / (count - 1);
                const angle = this.startAngle + step * index;
                const angleRad = (angle * Math.PI) / 180;
                const x = Math.cos(angleRad) * this.radius + (this.offsetX || 0);
                const y = Math.sin(angleRad) * this.radius;
                return { x, y, angle };
            }
        }"
        x-init="init()"
    >
        <div class="relative mx-auto w-full transition-all duration-500 ease-in-out" :style="'height: ' + (radius * 1.2) + 'px;'">
            <div class="absolute left-1/2 bottom-0 -translate-x-1/2">
                <template x-for="(src, index) in images" :key="index">
                    <div class="absolute opacity-0 animate-fade-in-up"
                        :style="`
                            width: ${cardSize}px;
                            height: ${cardSize}px;
                            left: calc(50% + ${getTransform(index).x}px);
                            bottom: ${getTransform(index).y}px;
                            transform: translate(-50%, 50%);
                            animation-delay: ${index * 100}ms;
                            animation-fill-mode: forwards;
                            z-index: ${images.length - index};
                        `"
                    >
                        <div class="rounded-2xl shadow-2xl overflow-hidden border-2 border-white bg-white transition-transform hover:scale-110 w-full h-full"
                             :style="`transform: rotate(${getTransform(index).angle / 4}deg);`">
                            <img :src="src" alt="Cuisine sur-mesure" class="block w-full h-full object-cover grayscale-[10%] hover:grayscale-0 transition-all duration-700">
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <div class="relative z-10 flex-1 flex items-center justify-center px-6 -mt-32 md:-mt-48 lg:-mt-56 pb-20">
            <div class="text-center max-w-3xl px-6 opacity-0 animate-fade-in-up" style="animation-delay: 800ms; animation-fill-mode: forwards;">
                <p class="text-accent font-bold tracking-widest uppercase mb-6 text-sm">Service Expert</p>
                <h1 class="text-4xl sm:text-5xl lg:text-7xl font-serif font-bold tracking-tight text-black leading-tight">
                    Votre cuisine idéale, <br><span class="italic text-accent">posée à la perfection.</span>
                </h1>
                <p class="mt-6 text-lg text-gray-600 leading-relaxed max-w-2xl mx-auto">
                    Du montage des caissons jusqu'aux finitions millimétrées. Je transforme vos plans en une réalité fonctionnelle et esthétique, à partir de 350 €.
                </p>
                <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('contact') }}" class="w-full sm:w-auto px-8 py-4 rounded-sm bg-black text-white hover:bg-accent hover:text-black transition-colors duration-300 font-bold tracking-widest uppercase text-sm shadow-xl">
                        Demander un devis
                    </a>
                    <a href="#details" class="w-full sm:w-auto px-8 py-4 rounded-sm border border-black text-black hover:bg-black hover:text-white transition-colors duration-300 font-bold tracking-widest uppercase text-sm">
                        Voir les détails
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="details" class="py-24 bg-gray-50 border-t border-gray-100">
        <div class="container mx-auto px-6 lg:px-12 max-w-7xl">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-3xl lg:text-5xl font-serif font-bold text-black mb-8 leading-tight">
                        Une installation complète <br><span class="italic text-accent">et sans compromis.</span>
                    </h2>
                    <p class="text-gray-600 text-lg mb-8 leading-relaxed">
                        Monteur sous-traitant pour les professionnels et au service des particuliers, je maîtrise les spécificités de toutes les grandes marques (IKEA, Cuisinella, Schmidt, Leroy Merlin...).
                    </p>

                    <div class="space-y-6">
                        <div class="flex gap-4">
                            <div class="w-12 h-12 rounded-full bg-accent/10 flex items-center justify-center flex-shrink-0 text-accent font-bold">1</div>
                            <div>
                                <h3 class="font-bold text-xl mb-2">Montage des caissons & façades</h3>
                                <p class="text-gray-600">Assemblage robuste, alignement parfait des portes, réglage des charnières et pose des poignées.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-12 h-12 rounded-full bg-accent/10 flex items-center justify-center flex-shrink-0 text-accent font-bold">2</div>
                            <div>
                                <h3 class="font-bold text-xl mb-2">Découpe et pose du plan de travail</h3>
                                <p class="text-gray-600">Découpes précises sur-mesure pour l'évier et les plaques de cuisson, jointure d'étanchéité impeccable.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-12 h-12 rounded-full bg-accent/10 flex items-center justify-center flex-shrink-0 text-accent font-bold">3</div>
                            <div>
                                <h3 class="font-bold text-xl mb-2">Plomberie & Électroménager</h3>
                                <p class="text-gray-600">Raccordement de l'évier, mitigeur, pose du lave-vaisselle, four, hotte aspirante et micro-ondes.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <div class="absolute inset-0 bg-accent translate-x-4 translate-y-4 shadow-sm"></div>
                    <div data-doors class="relative z-10 overflow-hidden shadow-xl"><img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800&q=80" alt="Détail installation cuisine Haut-Rhin" class="w-full aspect-[4/5] object-cover grayscale-[10%] hover:grayscale-0 transition-[filter] duration-700"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 lg:py-32 bg-white">
        <div class="container mx-auto px-6 lg:px-12 text-center max-w-4xl">
            <h2 class="text-3xl lg:text-5xl font-serif font-bold mb-16 leading-tight">Comment se déroule <br><span class="italic text-accent">l'intervention ?</span></h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-8 border border-gray-100 hover:border-accent transition-all duration-300 shadow-sm hover:shadow-xl group">
                    <div class="mb-4 text-accent group-hover:scale-110 flex justify-center transition-transform"><svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 8h18v8H3zM7 8v3M11 8v4M15 8v3M19 8v4"/></svg></div>
                    <h3 class="font-bold text-xl mb-4 text-black">1. Étude & Devis</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Vous me fournissez les plans de votre cuisine (IKEA, etc.). Je vous établis un devis clair, gratuit et sans surprise.</p>
                </div>
                <div class="p-8 border border-gray-100 hover:border-accent transition-all duration-300 shadow-sm hover:shadow-xl group relative">
                    <div class="hidden md:block absolute -left-6 top-1/2 -translate-y-1/2 text-gray-300"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M14 7l5 5-5 5"/></svg></div>
                    <div class="mb-4 text-accent group-hover:scale-110 flex justify-center transition-transform"><svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h10v5H3zM13 8h3v3h-3M16 9.5h5M6 12l-1 8h4l1-8"/></svg></div>
                    <h3 class="font-bold text-xl mb-4 text-black">2. Installation</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">J'interviens à la date convenue. Je protège les lieux et procède au montage complet selon les normes de sécurité.</p>
                </div>
                <div class="p-8 border border-gray-100 hover:border-accent transition-all duration-300 shadow-sm hover:shadow-xl group relative">
                    <div class="hidden md:block absolute -left-6 top-1/2 -translate-y-1/2 text-gray-300"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M14 7l5 5-5 5"/></svg></div>
                    <div class="mb-4 text-accent group-hover:scale-110 flex justify-center transition-transform"><svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><circle cx="8" cy="15" r="4.5"/><path d="M11.3 11.7L20 3M16.5 6.5l3 3M14 9l2 2"/></svg></div>
                    <h3 class="font-bold text-xl mb-4 text-black">3. Réception</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Nettoyage du chantier, vérification de toutes les ouvertures, test de l'électroménager et remise des clés.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-gray-900 text-white">
        <div class="container mx-auto px-6 text-center max-w-3xl">
            <h2 class="text-3xl lg:text-5xl font-serif font-bold mb-8 leading-tight">Prêt à cuisiner dans de bonnes conditions ?</h2>
            <p class="text-gray-400 mb-12 text-lg leading-relaxed">Contactez-moi dès aujourd'hui pour planifier votre installation dans le Haut-Rhin (Mulhouse, Colmar, Belfort).</p>
            <a href="{{ route('contact') }}" class="inline-block bg-accent text-black px-10 py-5 uppercase tracking-widest text-sm font-bold hover:bg-white transition-colors shadow-2xl">
                Obtenir mon devis gratuit
            </a>
        </div>
    </section>
@endsection

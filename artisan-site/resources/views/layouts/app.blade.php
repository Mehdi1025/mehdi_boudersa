<!DOCTYPE html>
@php $isHome = request()->routeIs('home'); @endphp
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO Local Alsace, Mulhouse, Colmar --}}
    <title>@yield('title', "DREAM'S HOUSE SERVICES - Montage meubles, Bricolage, Installation cuisines | Mulhouse, Colmar, Alsace")</title>
    <meta name="description" content="@yield('description', 'Entreprise N°1 sur Google Maps. Montage de meubles, bricolage, installation de cuisines à Mulhouse, Colmar et en Alsace. Devis gratuit, professionnels qualifiés.')">
    <meta name="keywords" content="montage meubles Mulhouse, bricolage Alsace, installation cuisine Colmar, assemblage meubles, plomberie Mulhouse, électricité Colmar, artisan Alsace, devis gratuit">
    <meta name="robots" content="index, follow">
    <meta name="author" content="DREAM'S HOUSE SERVICES">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:title" content="@yield('title', "DREAM'S HOUSE SERVICES - Montage meubles, Bricolage, Cuisines | Alsace")">
    <meta property="og:description" content="@yield('description', 'Professionnels du montage de meubles, bricolage et installation de cuisines en Alsace. Mulhouse, Colmar.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ config('dhs.brand') }}">
    <meta property="og:image" content="{{ config('dhs.og_image') }}">

    {{-- Geo SEO local --}}
    <meta name="geo.region" content="FR-A">
    <meta name="geo.placename" content="Mulhouse, Colmar, Alsace">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|playfair-display:400,500,600,700,400i,700i" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('styles')
    <style>
        /* Styles de base pour Swup */
        html.is-animating .transition-fade {
            opacity: 0;
            transform: translateY(15px);
        }
        .transition-fade {
            transition: opacity 0.4s ease-out, transform 0.4s ease-out;
            opacity: 1;
            transform: translateY(0);
        }
        [x-cloak] { display: none !important; }
    </style>
    @php
        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'HomeAndConstructionBusiness',
            'name' => config('dhs.brand'),
            'description' => 'Installation de cuisines, montage de meubles et bricolage dans le Haut-Rhin et l\'Alsace.',
            'url' => url('/'),
            'telephone' => config('dhs.phone_e164'),
            'email' => config('dhs.email'),
            'areaServed' => ['Mulhouse', 'Colmar', 'Haut-Rhin', 'Alsace'],
            'founder' => config('dhs.owner'),
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => config('dhs.google_rating'),
                'reviewCount' => config('dhs.google_reviews_count'),
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
</head>
<body class="bg-white text-black antialiased pb-[4.5rem] sm:pb-0">
    {{-- Navbar minimaliste : transparente sur le hero, blanche au scroll --}}
    <header
        class="fixed top-0 left-0 right-0 z-50 border-b transition-all duration-500 ease-[cubic-bezier(0.16,1,0.3,1)]"
        x-data="{
            isHome: {{ $isHome ? 'true' : 'false' }},
            scrolled: false,
            mobileOpen: false,
            path: window.location.pathname,
            get solid() { return !this.isHome || this.scrolled || this.mobileOpen; }
        }"
        x-init="scrolled = window.scrollY > 48"
        @scroll.window="scrolled = window.scrollY > 48"
        @swup-navigation.window="isHome = $event.detail.isHome; path = window.location.pathname; mobileOpen = false; scrolled = window.scrollY > 48"
        :class="solid
            ? 'bg-white/95 backdrop-blur-md border-black/5 shadow-sm'
            : 'bg-transparent border-transparent shadow-none'"
    >
        <nav class="max-w-[92rem] mx-auto px-4 sm:px-6 lg:px-10">
            <div class="grid h-16 grid-cols-[1fr_auto] lg:grid-cols-[0.85fr_auto_1.15fr] items-center">
                {{-- Logo court — éditorial, calé à gauche --}}
                <a href="{{ route('home') }}" class="group -ml-1 justify-self-start font-serif text-xl font-bold tracking-tight transition-colors duration-300 lg:-ml-2"
                   :class="solid ? 'text-stone-900 hover:text-accent-dark' : 'text-[#f1ebe1]'">
                    DHS<span class="text-accent transition-colors group-hover:text-accent-dark">.</span>
                </a>

                {{-- Liens au centre (desktop) — léger décalage gauche pour équilibre optique --}}
                <div class="hidden lg:flex -translate-x-6 items-center justify-center gap-8 xl:-translate-x-8 xl:gap-9">
                    @foreach([
                        ['route' => 'home', 'label' => 'Accueil'],
                        ['route' => 'installation-cuisine', 'label' => 'Cuisines'],
                        ['route' => 'montage-meuble', 'label' => 'Montage'],
                        ['route' => 'bricolage', 'label' => 'Bricolage'],
                        ['route' => 'realisations', 'label' => 'Réalisations'],
                    ] as $link)
                    <a href="{{ route($link['route']) }}"
                       class="text-[11px] font-medium uppercase tracking-[0.22em] transition-colors duration-300"
                       :class="path === '{{ parse_url(route($link['route']), PHP_URL_PATH) ?: '/' }}'
                           ? (solid ? 'text-accent-dark' : 'text-[#f1ebe1]')
                           : (solid ? 'text-stone-600 hover:text-stone-900' : 'text-[#f1ebe1]/75 hover:text-[#f1ebe1]')">
                        {{ $link['label'] }}
                    </a>
                    @endforeach
                </div>

                {{-- Téléphone + Contact à droite --}}
                <div class="flex items-center justify-self-end gap-2 sm:gap-3">
                    <a href="tel:{{ config('dhs.phone_e164') }}"
                       class="group hidden md:inline-flex items-center gap-2 rounded-full border px-4 py-2 text-[10px] font-bold uppercase tracking-[0.2em] backdrop-blur-sm transition-all duration-300"
                       :class="solid
                           ? 'border-stone-200 bg-white/60 text-stone-900 shadow-sm hover:border-accent hover:bg-accent'
                           : 'border-[#f1ebe1]/40 text-[#f1ebe1] hover:border-[#f1ebe1]'">
                        <svg class="h-3.5 w-3.5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        {{ config('dhs.phone_display') }}
                    </a>
                    <a href="{{ route('contact') }}"
                       class="hidden sm:inline-flex items-center px-4 py-2 text-[11px] font-semibold uppercase tracking-[0.18em] rounded-sm transition-all duration-300"
                       :class="solid
                           ? 'bg-accent text-stone-900 hover:bg-accent-dark shadow-sm'
                           : 'bg-[#f1ebe1] text-stone-900 hover:bg-white'">
                        Contact
                    </a>

                    {{-- Mobile menu button --}}
                    <button type="button"
                            @click="mobileOpen = !mobileOpen"
                            class="lg:hidden p-2 transition-colors"
                            :class="solid ? 'text-stone-900 hover:text-accent-dark' : 'text-[#f1ebe1]'"
                            :aria-expanded="mobileOpen"
                            aria-label="Menu">
                        <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg x-show="mobileOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Mobile menu --}}
            <div x-show="mobileOpen"
                 x-cloak
                 class="lg:hidden pb-6"
                 @click.outside="mobileOpen = false">
                <div class="flex flex-col gap-4 pt-5 border-t border-stone-200/80">
                    <a href="{{ route('home') }}" class="text-xs font-medium uppercase tracking-[0.2em] text-stone-700 hover:text-accent-dark" @click="mobileOpen = false">Accueil</a>
                    <a href="{{ route('installation-cuisine') }}" class="text-xs font-medium uppercase tracking-[0.2em] text-stone-700 hover:text-accent-dark" @click="mobileOpen = false">Installation cuisine</a>
                    <a href="{{ route('montage-meuble') }}" class="text-xs font-medium uppercase tracking-[0.2em] text-stone-700 hover:text-accent-dark" @click="mobileOpen = false">Montage meuble</a>
                    <a href="{{ route('bricolage') }}" class="text-xs font-medium uppercase tracking-[0.2em] text-stone-700 hover:text-accent-dark" @click="mobileOpen = false">Bricolage</a>
                    <a href="{{ route('realisations') }}" class="text-xs font-medium uppercase tracking-[0.2em] text-stone-700 hover:text-accent-dark" @click="mobileOpen = false">Réalisations</a>
                    <a href="tel:{{ config('dhs.phone_e164') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-stone-200 bg-stone-50/80 px-4 py-3 text-sm font-bold text-stone-900 transition-colors hover:border-accent hover:bg-accent/10">
                        <svg class="h-5 w-5 shrink-0 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        {{ config('dhs.phone_display') }}
                    </a>
                    <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-5 py-2.5 bg-accent text-stone-900 text-xs font-semibold uppercase tracking-[0.15em] rounded-sm w-fit" @click="mobileOpen = false">Contact</a>
                </div>
            </div>
        </nav>
    </header>

    <main id="swup" class="transition-fade flex-grow {{ $isHome ? 'pt-0' : 'pt-16' }}">
        @yield('content')
    </main>

    {{-- Footer premium : haut arrondi, halo lumineux, animations au scroll --}}
    <footer class="relative w-full mx-auto max-w-7xl flex flex-col items-center justify-center rounded-t-[2.5rem] md:rounded-t-[4rem] border-t border-gray-100 bg-white px-6 py-16 mt-24 overflow-hidden"
        x-data="{ shown: false }"
        x-intersect.once="shown = true"
    >
        <div class="absolute top-0 left-1/2 h-[2px] w-1/3 -translate-x-1/2 rounded-full bg-accent blur-[3px]"></div>
        <div class="absolute top-0 left-1/2 h-px w-1/4 -translate-x-1/2 rounded-full bg-accent"></div>

        <div class="absolute inset-0 bg-[radial-gradient(35%_128px_at_50%_0%,rgba(161,113,76,0.08),transparent)] pointer-events-none"></div>

        <div class="grid w-full gap-12 xl:grid-cols-4 relative z-10">

            <div class="space-y-6 xl:col-span-1 opacity-0" :class="shown ? 'animate-fade-in-up' : ''" style="animation-delay: 0.1s;">
                <a href="{{ route('home') }}" class="text-2xl font-bold tracking-tight text-black font-serif">
                    DREAM'S HOUSE<span class="text-accent">.</span>
                </a>
                <p class="text-gray-500 text-sm leading-relaxed">
                    L'excellence de la pose et de l'aménagement dans le Haut-Rhin. Cuisines, dressings et menuiserie sur-mesure par Mehdi Boudersa.
                </p>
                <p class="text-gray-400 text-sm mt-8">
                    © {{ date('Y') }} DREAM'S HOUSE SERVICES.<br>Tous droits réservés.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-8 md:grid-cols-3 xl:col-span-3 mt-8 xl:mt-0 xl:pl-10">

                <div class="opacity-0" :class="shown ? 'animate-fade-in-up' : ''" style="animation-delay: 0.2s;">
                    <h3 class="text-xs font-bold text-black uppercase tracking-widest mb-6">Nos Services</h3>
                    <ul class="text-gray-500 space-y-4 text-sm font-medium">
                        <li><a href="{{ route('installation-cuisine') }}" class="hover:text-accent transition-colors duration-300 flex items-center gap-2">Installation de cuisine</a></li>
                        <li><a href="{{ route('montage-meuble') }}" class="hover:text-accent transition-colors duration-300 flex items-center gap-2">Montage de meubles</a></li>
                        <li><a href="{{ route('bricolage') }}" class="hover:text-accent transition-colors duration-300 flex items-center gap-2">Bricolage général</a></li>
                        <li><a href="{{ route('realisations') }}" class="hover:text-accent transition-colors duration-300 flex items-center gap-2">Nos réalisations</a></li>
                    </ul>
                </div>

                <div class="opacity-0" :class="shown ? 'animate-fade-in-up' : ''" style="animation-delay: 0.3s;">
                    <h3 class="text-xs font-bold text-black uppercase tracking-widest mb-6">L'Entreprise</h3>
                    <ul class="text-gray-500 space-y-4 text-sm font-medium">
                        <li><a href="{{ route('home') }}" class="hover:text-accent transition-colors duration-300">À propos de nous</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-accent transition-colors duration-300">Demander un devis</a></li>
                        <li><a href="{{ route('mentions-legales') }}" class="hover:text-accent transition-colors duration-300">Mentions légales</a></li>
                        <li><a href="{{ route('confidentialite') }}" class="hover:text-accent transition-colors duration-300">Politique de confidentialité</a></li>
                    </ul>
                </div>

                <div class="opacity-0 col-span-2 md:col-span-1" :class="shown ? 'animate-fade-in-up' : ''" style="animation-delay: 0.4s;">
                    <h3 class="text-xs font-bold text-black uppercase tracking-widest mb-6">Contact & Réseaux</h3>
                    <ul class="text-gray-500 space-y-4 text-sm font-medium">
                        <li class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <a href="tel:{{ config('dhs.phone_e164') }}" class="hover:text-accent">{{ config('dhs.phone_display') }}</a>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <a href="mailto:{{ config('dhs.email') }}" class="hover:text-accent">{{ config('dhs.email') }}</a>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>Mulhouse, Colmar &amp; Haut-Rhin (68)</span>
                        </li>
                    </ul>
                    <div class="flex gap-4 mt-6">
                        <a href="#" target="_blank" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-50 text-gray-400 hover:bg-accent hover:text-white transition-all duration-300">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" /></svg>
                        </a>
                        <a href="#" target="_blank" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-50 text-gray-400 hover:bg-accent hover:text-white transition-all duration-300">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" /></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/swup@4"></script>
    <script src="https://unpkg.com/@swup/scripts-plugin@2"></script>
    <script>
        function syncPageLayout() {
            const isHome = window.location.pathname === '/' || window.location.pathname === '';
            const main = document.getElementById('swup');
            if (main) {
                main.classList.toggle('pt-0', isHome);
                main.classList.toggle('pt-16', !isHome);
            }
            document.dispatchEvent(new CustomEvent('swup-navigation', { detail: { isHome }, bubbles: true }));
        }

        document.addEventListener('DOMContentLoaded', () => {
            const swup = new Swup({
                plugins: [new SwupScriptsPlugin()]
            });

            swup.hooks.on('visit:start', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });

            swup.hooks.on('page:view', syncPageLayout);
        });
    </script>
    @include('partials.sticky-cta')
    @stack('scripts')
</body>
</html>

@extends('layouts.app')

@section('title', 'DREAM\'S HOUSE SERVICES — L\'aménagement sur-mesure | Haut-Rhin')

@section('content')

{{-- ══════════════════════════════════════════════════════════════
     STYLES — scoped hero (auto-suffisant : keyframes + grain + reduced-motion)
     ══════════════════════════════════════════════════════════════ --}}
<style>
    /* — Révélation typographique ligne par ligne derrière un masque — */
    .hero-mask { display: block; overflow: hidden; padding-bottom: 0.06em; }
    .hero-line {
        display: block;
        transform: translateY(115%);
        animation: heroLineUp 1.15s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    @keyframes heroLineUp { to { transform: translateY(0); } }

    /* — Reveal générique (kicker, meta, CTA, portrait card) — */
    .hero-rise { opacity: 0; transform: translateY(22px); animation: heroRise 1s cubic-bezier(0.16,1,0.3,1) forwards; }
    @keyframes heroRise { to { opacity: 1; transform: translateY(0); } }

    /* — Portrait : dévoilement par clip-path (rideau vertical) — */
    .hero-clip { clip-path: inset(0 0 100% 0); animation: heroClip 1.4s cubic-bezier(0.76,0,0.24,1) 0.35s forwards; }
    @keyframes heroClip { to { clip-path: inset(0 0 0% 0); } }

    /* — Grain fin en overlay — */
    .hero-grain::after {
        content: ""; position: absolute; inset: 0; pointer-events: none; z-index: 40;
        opacity: 0.55; mix-blend-mode: multiply;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='140' height='140'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.35'/%3E%3C/svg%3E");
    }

    /* — Indicateur de scroll — */
    @keyframes heroScroll { 0%,100% { transform: translateY(0); opacity: 0.35; } 50% { transform: translateY(7px); opacity: 1; } }
    .hero-scroll-dot { animation: heroScroll 1.8s ease-in-out infinite; }

    @media (prefers-reduced-motion: reduce) {
        .hero-line, .hero-rise, .hero-clip, .hero-scroll-dot {
            animation: none !important; transform: none !important; opacity: 1 !important; clip-path: none !important;
        }
    }
</style>

{{-- ══════════════════════════════════════════════════════════════
     1. HERO — Atelier éditorial (signature : reveal typographique + parallaxe)
     ══════════════════════════════════════════════════════════════ --}}
<section class="hero-grain relative w-full overflow-hidden bg-[#f7f5f0]">

    {{-- Atmosphère : glow chaud + grille fine — --}}
    <div class="pointer-events-none absolute inset-0 z-0 bg-[radial-gradient(ellipse_75%_60%_at_15%_25%,rgba(209,188,111,0.14),transparent_55%)]"></div>
    <div class="pointer-events-none absolute inset-0 z-0 opacity-[0.55] bg-[linear-gradient(rgba(28,25,23,0.028)_1px,transparent_1px),linear-gradient(90deg,rgba(28,25,23,0.028)_1px,transparent_1px)] bg-[size:64px_64px] [mask-image:radial-gradient(ellipse_80%_80%_at_50%_35%,black,transparent)]"></div>

    {{-- Corps du hero — grille asymétrique — --}}
    <div class="relative z-10 mx-auto grid max-w-[92rem] grid-cols-1 items-center gap-10 px-6 pb-12 pt-20 lg:grid-cols-[1.05fr_0.95fr] lg:gap-14 lg:px-10 lg:pb-14 lg:pt-24 xl:gap-20">

        {{-- ── Colonne texte ── --}}
        <div class="flex flex-col">

            {{-- Titre — révélation ligne par ligne — --}}
            <h1 class="font-serif font-bold tracking-tight text-stone-900 text-[clamp(2.6rem,6.2vw,5.4rem)] leading-[1.02]">
                <span class="hero-mask"><span class="hero-line" style="animation-delay: 0.15s;">L'aménagement</span></span>
                <span class="hero-mask"><span class="hero-line" style="animation-delay: 0.28s;">sur-mesure qui</span></span>
                <span class="hero-mask"><span class="hero-line italic font-normal text-accent" style="animation-delay: 0.41s;">transforme</span></span>
                <span class="hero-mask"><span class="hero-line" style="animation-delay: 0.54s;">votre quotidien.</span></span>
            </h1>

            {{-- Signature ligne + auteur — --}}
            <div class="hero-rise mt-8 flex items-center gap-4" style="animation-delay: 0.85s;">
                <span class="h-px w-10 bg-stone-800"></span>
                <p class="font-serif text-base italic text-stone-600 sm:text-lg">
                    Cuisines, dressings & meubles posés au millimètre par <span class="not-italic font-semibold text-stone-900">Mehdi Boudersa</span>.
                </p>
            </div>

            {{-- CTA — --}}
            <div class="hero-rise mt-10 flex flex-col items-stretch gap-4 sm:flex-row sm:items-center" style="animation-delay: 1s;">
                <a href="{{ route('contact') }}" class="group relative inline-flex items-center justify-center gap-2.5 overflow-hidden rounded-sm bg-stone-900 px-8 py-4 font-sans text-sm font-semibold text-white shadow-[0_10px_40px_-12px_rgba(28,25,23,0.5)] transition-colors duration-300 sm:text-base">
                    <span class="absolute inset-0 z-0 origin-left scale-x-0 bg-accent transition-transform duration-500 ease-[cubic-bezier(0.76,0,0.24,1)] group-hover:scale-x-100"></span>
                    <span class="relative z-10 transition-colors duration-300 group-hover:text-stone-900">Demander un devis</span>
                    <svg class="relative z-10 h-4 w-4 transition-all duration-300 group-hover:translate-x-1 group-hover:text-stone-900" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11M15 10l-4-4M15 10l-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <a href="tel:{{ config('dhs.phone_e164') }}" class="group inline-flex items-center justify-center gap-3 rounded-sm border border-stone-300 bg-white/70 px-8 py-4 font-sans text-sm font-semibold text-stone-900 backdrop-blur-sm transition-all duration-300 hover:border-accent sm:text-base">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-stone-100 text-stone-900 transition-colors group-hover:bg-accent">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </span>
                    <span class="tabular-nums">{{ config('dhs.phone_display') }}</span>
                </a>
            </div>

            {{-- Réassurance + preuve sociale, compacte — --}}
            <div class="hero-rise mt-9 flex flex-wrap items-center gap-x-6 gap-y-4" style="animation-delay: 1.1s;">
                <span class="font-sans text-sm font-semibold text-accent">Réponse 24h · Sans engagement</span>
                <span class="hidden h-4 w-px bg-stone-300 sm:block"></span>
                <div class="flex items-center gap-3">
                    <div class="flex -space-x-2.5" aria-hidden="true">
                        <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=100&h=100&fit=crop" alt="" class="h-8 w-8 rounded-full border-2 border-[#f7f5f0] object-cover" loading="lazy" />
                        <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=100&h=100&fit=crop" alt="" class="h-8 w-8 rounded-full border-2 border-[#f7f5f0] object-cover" loading="lazy" />
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop" alt="" class="h-8 w-8 rounded-full border-2 border-[#f7f5f0] object-cover" loading="lazy" />
                    </div>
                    <span class="font-sans text-sm font-medium text-stone-600">+500 clients accompagnés</span>
                </div>
            </div>
        </div>

        {{-- ── Colonne portrait : reveal clip-path + parallaxe souris ── --}}
        <div class="relative mx-auto w-full max-w-md lg:mx-0 lg:max-w-none"
             x-data="{ px: 0, py: 0 }"
             x-on:mousemove="const r = $el.getBoundingClientRect(); px = (($event.clientX - r.left) / r.width - 0.5); py = (($event.clientY - r.top) / r.height - 0.5)"
             x-on:mouseleave="px = 0; py = 0">

            {{-- Étiquette verticale — --}}
            <span class="pointer-events-none absolute -left-10 top-1/2 z-20 hidden -translate-y-1/2 -rotate-90 font-mono text-[10px] font-semibold uppercase tracking-[0.42em] text-stone-400 xl:block">
                Précision · Finition · Confiance
            </span>

            {{-- Cadre décalé (or) — parallaxe inverse légère — --}}
            <div class="absolute inset-0 z-0 rounded-sm border border-accent/40 transition-transform duration-300 ease-out"
                 :style="`transform: translate(${px * -14}px, ${py * -14}px)`"></div>
            <div class="absolute -right-3 -top-3 z-0 h-20 w-20 rounded-full border border-accent/30 lg:h-28 lg:w-28"></div>

            {{-- Image — --}}
            <div class="relative z-10 overflow-hidden rounded-sm shadow-[0_40px_90px_-30px_rgba(28,25,23,0.4)] ring-1 ring-stone-900/5">
                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1100&q=88&auto=format&fit=crop"
                     alt="Cuisine sur-mesure réalisée dans le Haut-Rhin"
                     class="hero-clip aspect-[4/5] w-full object-cover transition-transform duration-300 ease-out will-change-transform"
                     :style="`transform: translate(${px * 18}px, ${py * 18}px) scale(1.08)`"
                     loading="eager" />
                <div class="pointer-events-none absolute inset-0 bg-gradient-to-tr from-stone-900/20 via-transparent to-transparent"></div>
            </div>

            {{-- Carte flottante — année / localisation — --}}
            <div class="hero-rise absolute -bottom-6 left-4 z-20 border border-stone-200/80 bg-white/95 px-5 py-4 shadow-2xl backdrop-blur-sm lg:-bottom-7 lg:-left-7" style="animation-delay: 1.3s;">
                <p class="font-serif text-2xl font-bold tabular-nums text-accent">2022</p>
                <p class="mt-1 font-mono text-[9px] font-bold uppercase tracking-[0.24em] text-stone-500">Atelier · Haut-Rhin</p>
            </div>

            {{-- Puce garantie — --}}
            <div class="hero-rise absolute -right-2 bottom-8 z-20 hidden items-center gap-2 rounded-full border border-stone-200/80 bg-white/95 px-4 py-2 shadow-xl backdrop-blur-sm sm:flex lg:-right-6" style="animation-delay: 1.45s;">
                <svg class="h-4 w-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                <span class="font-mono text-[9px] font-bold uppercase tracking-[0.18em] text-stone-700">Garantie décennale</span>
            </div>
        </div>
    </div>

    {{-- 2. MARQUEE — bandeau services (indicateur de scroll intégré) --}}
    <div id="services" class="relative z-10 w-full border-t border-stone-200/70 bg-[#f2efe8]">

        {{-- Ligne de tête : label + scroll cue — --}}
        <div class="mx-auto flex max-w-[92rem] items-center justify-between px-6 py-4 lg:px-10">
            <span class="font-mono text-[10px] font-semibold uppercase tracking-[0.34em] text-stone-500">Nos prestations</span>
            <div class="flex items-center gap-2.5 text-stone-500">
                <span class="font-mono text-[10px] font-semibold uppercase tracking-[0.24em]">Faire défiler</span>
                <span class="flex h-6 w-4 items-start justify-center rounded-full border border-stone-400/70 pt-1">
                    <span class="hero-scroll-dot h-1.5 w-1 rounded-full bg-stone-500"></span>
                </span>
            </div>
        </div>

        <div class="relative w-full overflow-hidden pb-12">
            <div class="pointer-events-none absolute left-0 top-0 bottom-0 z-20 w-[120px] bg-gradient-to-r from-[#f2efe8] to-transparent"></div>
            <div class="pointer-events-none absolute right-0 top-0 bottom-0 z-20 w-[120px] bg-gradient-to-l from-[#f2efe8] to-transparent"></div>

            <div class="flex items-center gap-5 pl-6 hover:[animation-play-state:paused] animate-marquee w-[max-content]">
                @php
                $services = [
                    ['n' => '01', 'cat' => 'CUISINE', 'title' => 'Installation complète', 'img' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&h=800&fit=crop', 'link' => route('installation-cuisine')],
                    ['n' => '02', 'cat' => 'MEUBLES', 'title' => 'Montage toutes marques', 'img' => 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?w=600&h=800&fit=crop', 'link' => route('montage-meuble')],
                    ['n' => '03', 'cat' => 'DRESSING', 'title' => 'Aménagement sur-mesure', 'img' => 'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?w=600&h=800&fit=crop', 'link' => route('montage-meuble')],
                    ['n' => '04', 'cat' => 'BRICOLAGE', 'title' => 'Petits travaux & finitions', 'img' => 'https://images.unsplash.com/photo-1581094288338-2314dddb7ece?w=600&h=800&fit=crop', 'link' => route('bricolage')],
                ];
                $carouselItems = array_merge($services, $services);
                @endphp
                @foreach($carouselItems as $item)
                <a href="{{ $item['link'] }}" class="group relative h-[440px] w-[336px] flex-shrink-0 cursor-pointer overflow-hidden rounded-sm ring-1 ring-stone-900/5 shadow-[0_8px_32px_rgba(28,25,23,0.08)] transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl">
                    <img src="{{ $item['img'] }}" alt="{{ $item['title'] }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105" loading="lazy" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/25 to-transparent"></div>
                    <span class="absolute right-5 top-5 font-mono text-xs font-bold text-white/60">{{ $item['n'] }}</span>
                    <div class="absolute bottom-0 left-0 right-0 flex flex-col gap-2 p-7">
                        <span class="font-mono text-[10px] font-bold uppercase tracking-[0.2em] text-accent">{{ $item['cat'] }}</span>
                        <h3 class="font-serif text-2xl font-bold leading-tight text-white">{{ $item['title'] }}</h3>
                        <span class="mt-1 flex items-center gap-2 font-sans text-xs font-semibold text-white/0 transition-all duration-300 group-hover:text-white/90">
                            Découvrir <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </span>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Bandeau confiance + zone d'intervention --}}
<section class="border-b border-stone-200/80 bg-white py-10 lg:py-12">
    <div class="mx-auto flex max-w-[92rem] flex-col gap-8 px-6 lg:px-10">
        <div class="flex flex-wrap items-center justify-center gap-6 text-center sm:justify-between sm:text-left">
            <a href="{{ config('dhs.google_maps_url') }}" target="_blank" rel="noopener noreferrer"
               class="group inline-flex items-center gap-3 rounded-sm border border-stone-200 bg-[#fafaf8] px-5 py-3 transition-colors hover:border-accent">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-white font-serif text-lg font-bold text-accent shadow-sm">G</span>
                <span class="text-left">
                    <span class="block font-serif text-xl font-bold text-stone-900">{{ config('dhs.google_rating') }}<span class="text-accent">/5</span></span>
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-stone-500 group-hover:text-stone-700">{{ config('dhs.google_reviews_count') }}+ avis Google</span>
                </span>
            </a>
            <div class="flex flex-wrap items-center justify-center gap-x-8 gap-y-3 text-[11px] font-bold uppercase tracking-[0.18em] text-stone-600">
                <span class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-accent"></span> Garantie décennale</span>
                <span class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-accent"></span> IKEA · TaskRabbit</span>
                <span class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-accent"></span> Devis sous 24h</span>
            </div>
        </div>
        <div class="flex flex-wrap justify-center gap-2 sm:justify-start">
            @foreach (config('dhs.cities') as $city)
            <span class="rounded-full border border-stone-200/90 bg-stone-50 px-3 py-1.5 font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-stone-600">{{ $city }}</span>
            @endforeach
        </div>
    </div>
</section>

{{-- Bienvenue — éditorial premium --}}
<section class="relative overflow-hidden bg-[#f7f6f3] py-24 lg:py-36"
    x-data="{ shown: false }"
    x-intersect.once="shown = true"
>
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_90%_60%_at_100%_0%,rgba(209,188,111,0.12),transparent_55%)]"></div>
    <div class="pointer-events-none absolute -left-24 top-1/2 h-[480px] w-[480px] -translate-y-1/2 rounded-full bg-accent/5 blur-3xl"></div>

    <div class="container relative z-10 mx-auto max-w-7xl px-6 lg:px-12">
        <div class="mb-14 flex flex-col gap-4 opacity-0 transition-all duration-1000 lg:flex-row lg:items-end lg:justify-between"
             :class="shown ? 'opacity-100 translate-y-0' : 'translate-y-8 opacity-0'">
            <div>
                <p class="font-sans text-[11px] font-bold uppercase tracking-[0.4em] text-accent">Chapitre · 01</p>
                <p class="mt-2 font-serif text-sm italic text-gray-500">Rencontre & savoir-faire</p>
            </div>
            <div class="hidden h-px flex-1 bg-gradient-to-r from-accent/50 via-accent/15 to-transparent lg:ml-16 lg:block"></div>
        </div>

        <div class="flex flex-col gap-16 lg:flex-row lg:items-center lg:gap-20 xl:gap-28">
            <div class="relative mx-auto w-full max-w-xl lg:mx-0 lg:max-w-none lg:w-[52%] opacity-0 transition-all duration-1000 delay-100"
                 :class="shown ? 'opacity-100 translate-y-0' : 'translate-y-10 opacity-0'">
                <div class="absolute -right-3 -top-3 z-0 h-24 w-24 rounded-full border border-accent/40 lg:-right-6 lg:-top-6 lg:h-40 lg:w-40"></div>
                <div class="relative overflow-hidden rounded-sm shadow-[0_40px_80px_-20px_rgba(0,0,0,0.25)] ring-1 ring-black/[0.06]">
                    <img src="https://images.unsplash.com/photo-1581141849291-1125c7b692b5?w=1200&q=85" alt="Artisan au travail — menuiserie et aménagement" class="aspect-[4/5] w-full object-cover lg:aspect-auto lg:min-h-[min(78vh,680px)]" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-tr from-black/25 via-transparent to-transparent"></div>
                </div>
                <div class="absolute -bottom-6 left-4 z-10 max-w-[220px] border border-stone-200/80 bg-white/95 px-5 py-4 shadow-2xl backdrop-blur-sm sm:left-8 lg:-bottom-8 lg:left-auto lg:right-[-1.5rem]">
                    <p class="font-serif text-2xl font-bold tabular-nums text-accent">2022</p>
                    <p class="mt-1 text-[10px] font-bold uppercase tracking-[0.2em] text-stone-500">Création · Haut-Rhin</p>
                </div>
            </div>

            <div class="relative flex flex-col justify-center lg:w-[48%] lg:pl-2 opacity-0 transition-all duration-1000 delay-200"
                 :class="shown ? 'opacity-100 translate-y-0' : 'translate-y-10 opacity-0'">
                <h2 class="font-serif text-[clamp(2rem,4.5vw,3.5rem)] font-bold leading-[1.08] tracking-tight text-black">
                    Bienvenue chez<br>
                    <span class="text-accent not-italic">DREAM'S HOUSE</span> <span class="italic font-normal text-gray-800">SERVICES</span>
                </h2>
                <div class="my-8 flex items-center gap-4">
                    <span class="h-px w-16 bg-black"></span>
                    <span class="font-sans text-xs font-semibold uppercase tracking-widest text-gray-400">Mehdi Boudersa</span>
                </div>
                <div class="space-y-6 text-lg leading-[1.75] text-gray-600">
                    <p>Je m'appelle <strong class="font-semibold text-black">Boudersa Mehdi</strong> et j'ai à cœur de vous accompagner dans vos projets de menuiserie.</p>
                    <p>Créée en juillet 2022, ma société évolue dans le domaine de la menuiserie, plus particulièrement dans le montage et l'installation de meubles de cuisine et de dressings.</p>
                    <p>Polyvalent et aguerri, j'interviens également pour assurer des prestations sur-mesure de bricolage général : petites réparations, plomberie sanitaire, électricité, carrelage, rénovation de menuiseries…</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 4. PROBLÈME (Agitation) — split clair + photo (image lisible : voile uniquement sur le bord) --}}
<section class="relative overflow-hidden border-y border-stone-200/80 bg-[#faf9f6] text-stone-900"
    x-data="{ shown: false }"
    x-intersect.once="shown = true"
>
    <div class="grid lg:grid-cols-12 lg:min-h-[min(92vh,860px)]">
        {{-- Colonne image : hauteur garantie + img en couverture absolue --}}
        <div class="relative isolate min-h-[min(52vh,520px)] w-full overflow-hidden rounded-sm sm:min-h-[480px] lg:col-span-7 lg:min-h-0 lg:rounded-none lg:ring-0">
            <img
                src="https://images.unsplash.com/photo-1504148455328-c376907d081c?w=1800&q=85&auto=format&fit=crop"
                srcset="https://images.unsplash.com/photo-1504148455328-c376907d081c?w=900&q=80&auto=format&fit=crop 900w,
                        https://images.unsplash.com/photo-1504148455328-c376907d081c?w=1400&q=85&auto=format&fit=crop 1400w,
                        https://images.unsplash.com/photo-1504148455328-c376907d081c?w=1800&q=85&auto=format&fit=crop 1800w"
                sizes="(max-width: 1024px) 100vw, 58vw"
                alt="Outils et chantier — montage, mesures et précision"
                class="absolute inset-0 z-0 h-full min-h-[min(52vh,520px)] w-full object-cover object-center sm:min-h-[480px] lg:min-h-full"
                loading="lazy"
                decoding="async"
            />
            {{-- Voile léger en bas (mobile) pour lisibilité du libellé uniquement --}}
            <div class="pointer-events-none absolute inset-0 z-[1] bg-gradient-to-t from-stone-900/35 via-transparent to-transparent lg:from-stone-900/15 lg:via-transparent lg:to-transparent" aria-hidden="true"></div>
            {{-- Fusion uniquement sur le bord droit vers la colonne texte (photo nette sur le reste) --}}
            <div class="pointer-events-none absolute inset-y-0 right-0 z-[1] w-24 bg-gradient-to-l from-[#faf9f6] to-transparent sm:w-32 lg:w-[min(42%,280px)] lg:from-[#faf9f6] lg:via-[#faf9f6]/70 lg:to-transparent" aria-hidden="true"></div>
            <div class="absolute bottom-6 left-6 right-6 z-10 font-mono text-[10px] uppercase tracking-[0.35em] text-white [text-shadow:0_1px_12px_rgba(0,0,0,0.45)] lg:bottom-10 lg:left-10 lg:text-stone-600 lg:[text-shadow:none]">
                Constat — avant passage à l'acte
            </div>
        </div>

        <div class="relative flex flex-col justify-center border-t border-stone-200/90 bg-[#faf9f6] px-6 py-16 sm:px-10 lg:col-span-5 lg:border-t-0 lg:border-l lg:border-stone-200/90 lg:px-12 lg:py-20 xl:px-16">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_80%_70%_at_0%_50%,rgba(209,188,111,0.14),transparent_60%)]"></div>

            <div class="relative z-10 opacity-0 transition-all duration-1000" :class="shown ? 'opacity-100 translate-y-0' : 'translate-y-8 opacity-0'">
                <p class="font-sans text-[11px] font-bold uppercase tracking-[0.4em] text-accent">Chapitre · 02</p>
                <p class="mt-3 font-serif text-sm italic text-stone-500">La frustration qu'on ne dit pas toujours</p>
            </div>

            <div class="relative z-10 mt-10 opacity-0 transition-all duration-1000 delay-100" :class="shown ? 'opacity-100 translate-y-0' : 'translate-y-8 opacity-0'">
                <span class="mb-6 inline-flex items-center justify-center rounded-full border border-accent/35 bg-white px-4 py-2 text-accent shadow-sm">
                    <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span class="text-xs font-bold uppercase tracking-widest">On est passés par là</span>
                </span>

                <h2 class="font-serif text-[clamp(1.75rem,3.5vw,2.75rem)] font-bold leading-[1.15] text-stone-900">
                    Marre de perdre vos week-ends sur des notices incompréhensibles&nbsp;?
                </h2>
                <p class="mt-6 font-serif text-xl font-normal leading-relaxed text-stone-600 md:text-2xl">
                    Peur de rater les découpes de votre plan de travail&nbsp;?
                </p>
            </div>

            <div class="relative z-10 mt-12 max-w-md border-l-2 border-accent pl-6 opacity-0 transition-all duration-1000 delay-200" :class="shown ? 'opacity-100 translate-y-0' : 'translate-y-8 opacity-0'">
                <p class="text-base leading-relaxed text-stone-600 lg:text-lg">
                    Vous n'êtes pas seul — et ce n'est pas une fatalité. Un professionnel prend le relais pour que vous profitiez du <span class="font-medium text-stone-900">résultat</span>, pas du stress.
                </p>
                <a href="tel:{{ config('dhs.phone_e164') }}" class="group mt-10 inline-flex items-center gap-2 text-sm font-bold uppercase tracking-[0.2em] text-accent transition-colors hover:text-stone-900">
                    M'appeler directement au {{ config('dhs.phone_display') }}
                    <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- 5. NOS DOMAINES D'EXPERTISE (Center-Image Layout) --}}
<section class="relative w-full overflow-hidden bg-gradient-to-b from-[#fafaf8] to-white px-6 py-24 text-stone-800 lg:px-12 lg:py-32" x-data="{ shown: false }" x-intersect.once="shown = true">

    <div class="pointer-events-none absolute left-10 top-20 h-64 w-64 rounded-full bg-accent/10 blur-3xl transition-transform duration-1000 ease-out" :class="shown ? 'translate-y-0' : '-translate-y-12'"></div>
    <div class="pointer-events-none absolute bottom-20 right-10 h-80 w-80 rounded-full bg-stone-300/30 blur-3xl transition-transform duration-1000 delay-300 ease-out" :class="shown ? 'translate-y-0' : 'translate-y-12'"></div>

    <div class="container relative z-10 mx-auto max-w-7xl">

        <div class="mb-20 flex flex-col gap-8 opacity-0 transition-all duration-1000 lg:mb-28 lg:flex-row lg:items-end lg:justify-between lg:gap-12" :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'">
            <div class="max-w-3xl">
                <div class="mb-6 flex items-center gap-4">
                    <span class="h-px w-8 bg-accent"></span>
                    <p class="font-mono text-[10px] font-bold uppercase tracking-[0.4em] text-accent">Notre Signature</p>
                </div>
                <h2 class="font-serif text-[clamp(2.5rem,5.5vw,4.5rem)] font-bold leading-[1.05] tracking-tight text-stone-900">
                    Là où l'exigence <br>
                    <span class="font-normal italic text-stone-400">prend <span class="relative inline-block text-accent">forme.<span class="absolute -bottom-2 left-0 h-px w-full bg-accent/30"></span></span></span>
                </h2>
            </div>
            <div class="relative max-w-sm lg:pb-3">
                <svg class="absolute -left-6 -top-6 -z-10 h-12 w-12 text-stone-100" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                <p class="text-[15px] leading-relaxed text-stone-500">
                    De la conception minutieuse à la pose millimétrée, nous n'avons qu'un seul objectif : faire de votre intérieur un lieu qui vous ressemble, sans le moindre compromis.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 items-center gap-12 md:grid-cols-3 lg:gap-8">

            <div class="space-y-12 text-right lg:space-y-16">
                <div class="group flex flex-col items-end opacity-0 transition-all duration-700 delay-100 hover:-translate-y-1" :class="shown ? 'translate-x-0 opacity-100' : '-translate-x-8 opacity-0'">
                    <div class="mb-4 flex items-center justify-end gap-4">
                        <h3 class="font-serif text-xl font-bold text-stone-900 transition-colors group-hover:text-accent">Cuisines Sur-Mesure</h3>
                        <div class="relative rounded-lg bg-accent/10 p-3 text-accent transition-colors group-hover:bg-accent/20">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        </div>
                    </div>
                    <p class="mb-2 pl-12 text-sm leading-relaxed text-stone-600">Pose minutieuse de caissons, raccordements, électroménager et finitions parfaites.</p>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-accent">Dès 350 €</span>
                </div>
                <div class="group flex flex-col items-end opacity-0 transition-all duration-700 delay-200 hover:-translate-y-1" :class="shown ? 'translate-x-0 opacity-100' : '-translate-x-8 opacity-0'">
                    <div class="mb-4 flex items-center justify-end gap-4">
                        <h3 class="font-serif text-xl font-bold text-stone-900 transition-colors group-hover:text-accent">Dressings</h3>
                        <div class="relative rounded-lg bg-accent/10 p-3 text-accent transition-colors group-hover:bg-accent/20">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2z"/></svg>
                        </div>
                    </div>
                    <p class="mb-2 pl-12 text-sm leading-relaxed text-stone-600">Armoires et penderies posées au millimètre près, pour un rangement parfaitement optimisé.</p>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-accent">Sur Devis</span>
                </div>
            </div>

            <div class="order-first mb-8 flex items-center justify-center opacity-0 transition-all duration-1000 delay-300 md:order-none md:mb-0" :class="shown ? 'scale-100 opacity-100' : 'scale-90 opacity-0'">
                <div class="relative w-full max-w-[280px] lg:max-w-xs">
                    <div class="group relative overflow-hidden rounded-md shadow-2xl transition-transform duration-500 hover:scale-[1.03]">
                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800&q=85" alt="Installation aménagement sur-mesure" class="aspect-[3/4] w-full object-cover" loading="lazy">
                        <div class="absolute inset-0 flex items-end justify-center bg-gradient-to-t from-stone-900/70 to-transparent p-6 opacity-0 transition-opacity duration-500 group-hover:opacity-100">
                            <a href="{{ route('realisations') }}" class="flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-bold text-stone-900 transition-transform hover:scale-105">
                                Notre Portfolio <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>
                    <div class="absolute inset-0 -z-10 -m-3 rounded-md border-4 border-stone-200/80 transition-all duration-500"></div>
                </div>
            </div>

            <div class="space-y-12 lg:space-y-16">
                <div class="group flex flex-col opacity-0 transition-all duration-700 delay-400 hover:-translate-y-1" :class="shown ? 'translate-x-0 opacity-100' : 'translate-x-8 opacity-0'">
                    <div class="mb-4 flex items-center gap-4">
                        <div class="relative rounded-lg bg-accent/10 p-3 text-accent transition-colors group-hover:bg-accent/20">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <h3 class="font-serif text-xl font-bold text-stone-900 transition-colors group-hover:text-accent">Montage Mobilier</h3>
                    </div>
                    <p class="mb-2 pr-12 text-sm leading-relaxed text-stone-600">Assemblage rapide et solide de tous vos meubles en kit. Partenaire certifié IKEA TaskRabbit.</p>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-accent">Forfait Fixe</span>
                </div>
                <div class="group flex flex-col opacity-0 transition-all duration-700 delay-500 hover:-translate-y-1" :class="shown ? 'translate-x-0 opacity-100' : 'translate-x-8 opacity-0'">
                    <div class="mb-4 flex items-center gap-4">
                        <div class="relative rounded-lg bg-accent/10 p-3 text-accent transition-colors group-hover:bg-accent/20">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                        </div>
                        <h3 class="font-serif text-xl font-bold text-stone-900 transition-colors group-hover:text-accent">Bricolage</h3>
                    </div>
                    <p class="mb-2 pr-12 text-sm leading-relaxed text-stone-600">Finitions, fixations murales, plomberie légère : le coup de main pro pour finaliser votre intérieur.</p>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-accent">Dès 50 €</span>
                </div>
            </div>
        </div>

    </div>
</section>

{{-- 6A. RÉALISATIONS — grille visuelle --}}
<section class="relative py-24 lg:py-32 overflow-hidden border-t border-stone-200/80 bg-[#fafaf8] text-stone-900"
    x-data="{ shown: false }"
    x-intersect.once="shown = true"
>
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_70%_50%_at_50%_0%,rgba(209,188,111,0.06),transparent_50%)]"></div>
    <div class="container relative z-10 mx-auto px-6 lg:px-12">
        <div class="text-center mb-16 max-w-3xl mx-auto opacity-0 transition-all duration-700" :class="shown ? 'opacity-100 translate-y-0' : 'translate-y-6 opacity-0'">
            <p class="text-accent font-bold tracking-widest uppercase text-sm mb-4">Portfolio</p>
            <h2 class="text-3xl lg:text-5xl font-serif font-bold mb-4 text-stone-900">Quelques <span class="italic text-accent">réalisations</span></h2>
            <p class="text-stone-600 text-lg">Cuisines, dressings et intérieurs soignés — aperçu de notre savoir-faire.</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3 md:gap-4">
            @php
            $realImgs = [
                ['src' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=900&q=80', 'alt' => 'Cuisine luxe'],
                ['src' => 'https://images.unsplash.com/photo-1600566752355-35792bedcfea?w=900&q=80', 'alt' => 'Cuisine moderne'],
                ['src' => 'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?w=900&q=80', 'alt' => 'Dressing'],
                ['src' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=900&q=80', 'alt' => 'Cuisine îlot'],
                ['src' => 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?w=900&q=80', 'alt' => 'Salon aménagement'],
                ['src' => 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?w=900&q=80', 'alt' => 'Cuisine bois'],
            ];
            @endphp
            @foreach($realImgs as $i => $img)
            <a href="{{ route('realisations') }}" class="group relative aspect-[4/3] overflow-hidden rounded-sm border border-stone-200/90 bg-white shadow-sm opacity-0 transition-all duration-700"
               style="transition-delay: {{ $i * 80 }}ms;"
               :class="shown ? 'opacity-100 translate-y-0' : 'translate-y-8 opacity-0'">
                <img src="{{ $img['src'] }}" alt="{{ $img['alt'] }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105 grayscale-[15%] group-hover:grayscale-0" loading="lazy">
                <div class="absolute inset-0 bg-stone-900/0 opacity-0 group-hover:bg-stone-900/25 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center">
                    <span class="translate-y-2 text-stone-900 text-xs font-bold uppercase tracking-widest border border-stone-900/20 bg-white/95 px-4 py-2 opacity-0 shadow-lg group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">Voir la galerie</span>
                </div>
            </a>
            @endforeach
        </div>
        <div class="text-center mt-12">
            <a href="{{ route('realisations') }}" class="inline-flex items-center gap-2 text-accent font-bold uppercase tracking-widest text-sm hover:text-stone-900 transition-colors border-b border-accent pb-1">
                Toute la galerie <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</section>

{{-- 6B. AVIS (carousel témoignages) --}}
<section class="py-24 lg:py-32 bg-white relative overflow-hidden border-t border-gray-100"
        x-data="{
            active: 0,
            timer: null,
            testimonials: [
                {
                    quote: 'Mehdi a transformé notre espace de vie. L\'installation de notre cuisine a été réalisée avec une précision d\'orfèvre. Le souci du détail est remarquable.',
                    name: 'Sophie Laurent',
                    designation: 'Installation de cuisine',
                    src: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=800&q=80'
                },
                {
                    quote: 'Le montage de notre dressing XXL semblait impossible. DREAM\'S HOUSE l\'a fait en une journée, proprement et solidement. Un vrai professionnel !',
                    name: 'Marc & Elodie',
                    designation: 'Montage de Dressing',
                    src: 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=800&q=80'
                },
                {
                    quote: 'Réactif, ponctuel et extrêmement minutieux. Il a repris toute l\'installation de nos meubles de salle de bain et a réglé nos problèmes.',
                    name: 'Thomas Dubois',
                    designation: 'Bricolage & Finitions',
                    src: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=800&q=80'
                }
            ],
            next() {
                this.active = (this.active + 1) % this.testimonials.length;
                this.resetTimer();
            },
            prev() {
                this.active = (this.active - 1 + this.testimonials.length) % this.testimonials.length;
                this.resetTimer();
            },
            resetTimer() {
                clearInterval(this.timer);
                this.timer = setInterval(() => {
                    this.active = (this.active + 1) % this.testimonials.length;
                }, 6000);
            }
        }"
        x-init="resetTimer()"
    >
        <div class="container mx-auto px-6 lg:px-12 max-w-6xl">
            <div class="text-center mb-16">
                <h2 class="text-3xl lg:text-5xl font-serif font-bold text-black mb-4">Ils m'ont fait <span class="italic text-accent">confiance</span></h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-16 lg:gap-24 items-center">

                <div class="relative h-[400px] lg:h-[500px] w-full flex justify-center items-center perspective-1000">
                    <template x-for="(item, index) in testimonials" :key="index">
                        <div
                            class="absolute w-full max-w-[320px] aspect-[4/5] rounded-sm border border-gray-100 overflow-hidden shadow-2xl transition-all duration-700 ease-out origin-bottom"
                            :class="{
                                'opacity-100 z-30 scale-100 translate-y-0 rotate-0': active === index,
                                'opacity-40 z-20 scale-95 translate-y-8 -rotate-6': active === (index - 1 + testimonials.length) % testimonials.length,
                                'opacity-0 z-10 scale-90 translate-y-16 rotate-6': active !== index && active !== (index - 1 + testimonials.length) % testimonials.length
                            }"
                        >
                            <img :src="item.src" :alt="item.name" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-stone-200 transition-opacity duration-700" :class="active === index ? 'opacity-0' : 'opacity-25'"></div>
                        </div>
                    </template>
                </div>

                <div class="flex flex-col justify-center">
                    <div class="relative h-[280px] lg:h-[220px] w-full">
                        <template x-for="(item, index) in testimonials" :key="index">
                            <div
                                x-show="active === index"
                                x-transition:enter="transition ease-out duration-500 delay-200"
                                x-transition:enter-start="opacity-0 translate-y-8"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-300"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 -translate-y-8"
                                class="absolute inset-0 w-full"
                            >
                                <h3 class="text-2xl lg:text-4xl font-bold text-black mb-2" x-text="item.name"></h3>
                                <p class="text-sm font-bold text-accent uppercase tracking-widest mb-6" x-text="item.designation"></p>

                                <p class="text-xl lg:text-2xl text-gray-600 leading-relaxed font-serif italic relative">
                                    <span class="text-6xl text-accent/20 absolute -top-4 -left-6 z-[-1] font-sans">"</span>
                                    <span x-text="item.quote"></span>
                                </p>
                            </div>
                        </template>
                    </div>

                    <div class="flex gap-4 mt-4 lg:mt-8 z-40 relative">
                        <button @click="prev()" class="h-12 w-12 rounded-sm border border-stone-300 bg-white text-stone-800 flex items-center justify-center hover:bg-accent hover:border-accent hover:text-black transition-all duration-300 group shadow-sm">
                            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <button @click="next()" class="h-12 w-12 rounded-sm border border-stone-300 bg-white text-stone-800 flex items-center justify-center hover:bg-accent hover:border-accent hover:text-black transition-all duration-300 group shadow-sm">
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </section>

{{-- 7. PROCESSUS COMPACT & RÉASSURANCE --}}
<section class="border-t border-stone-100 bg-white py-20 lg:py-28" x-data="{ shown: false }" x-intersect.once="shown = true">
    <div class="container mx-auto max-w-5xl px-6 lg:px-12">
        <div class="mb-16 text-center opacity-0 transition-all duration-700" :class="shown ? 'opacity-100 translate-y-0' : 'translate-y-8 opacity-0'">
            <h2 class="mb-6 font-serif text-3xl font-bold text-stone-900 lg:text-5xl">Notre méthode <span class="italic text-accent">en 3 étapes</span></h2>

            <div class="flex flex-wrap justify-center gap-6 text-xs font-bold uppercase tracking-widest text-stone-400 md:gap-10">
                <span class="flex items-center gap-2">
                    <svg class="h-4 w-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Garantie Décennale
                </span>
                <span class="flex items-center gap-2">
                    <svg class="h-4 w-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Sous 72h
                </span>
                <span class="flex items-center gap-2">
                    <svg class="h-4 w-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    SAV Inclus
                </span>
            </div>
        </div>

        <div class="relative grid grid-cols-1 gap-12 md:grid-cols-3">
            <div class="absolute left-[15%] right-[15%] top-8 hidden h-px bg-stone-200 md:block" aria-hidden="true"></div>

            <div class="relative text-center opacity-0 transition-all duration-700 delay-100" :class="shown ? 'opacity-100 translate-y-0' : 'translate-y-8 opacity-0'">
                <div class="relative z-10 mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full border-4 border-white bg-stone-100 font-serif text-2xl font-bold text-stone-900 shadow-sm">1</div>
                <h3 class="mb-3 text-xl font-bold text-stone-900">Étude & Devis</h3>
                <p class="px-4 text-sm leading-relaxed text-stone-500">Échange sur votre projet, prise de mesures et devis transparent sans surprise.</p>
            </div>

            <div class="relative text-center opacity-0 transition-all duration-700 delay-200" :class="shown ? 'opacity-100 translate-y-0' : 'translate-y-8 opacity-0'">
                <div class="relative z-10 mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full border-4 border-white bg-accent font-serif text-2xl font-bold text-stone-900 shadow-md">2</div>
                <h3 class="mb-3 text-xl font-bold text-stone-900">Installation</h3>
                <p class="px-4 text-sm leading-relaxed text-stone-500">Pose soignée, protection de votre intérieur et respect minutieux des délais.</p>
            </div>

            <div class="relative text-center opacity-0 transition-all duration-700 delay-300" :class="shown ? 'opacity-100 translate-y-0' : 'translate-y-8 opacity-0'">
                <div class="relative z-10 mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full border-4 border-white bg-stone-900 font-serif text-2xl font-bold text-white shadow-sm">3</div>
                <h3 class="mb-3 text-xl font-bold text-stone-900">Remise des clés</h3>
                <p class="px-4 text-sm leading-relaxed text-stone-500">Contrôle final ensemble et nettoyage du chantier. Profitez de votre espace.</p>
            </div>
        </div>
    </div>
</section>

{{-- FAQ — rassurance avant CTA final --}}
<section class="border-t border-stone-100 bg-[#f7f6f3] py-20 lg:py-28" x-data="{ open: 0 }">
    <div class="container mx-auto max-w-3xl px-6 lg:px-12">
        <div class="mb-12 text-center">
            <p class="font-mono text-[10px] font-bold uppercase tracking-[0.35em] text-accent">Questions fréquentes</p>
            <h2 class="mt-3 font-serif text-3xl font-bold text-stone-900 lg:text-4xl">Tout ce qu'il faut savoir avant de <span class="italic text-accent">lancer</span> le projet</h2>
        </div>
        @php
        $faqs = [
            ['q' => 'Quel est le délai pour obtenir un devis ?', 'a' => 'Nous répondons sous 24h ouvrées après votre demande. Pour les projets cuisine ou dressing, une visite sur place peut être proposée pour un chiffrage précis.'],
            ['q' => 'Intervenez-vous chez moi ?', 'a' => 'Oui, dans tout le Haut-Rhin (68) : Mulhouse, Colmar, Saint-Louis, Cernay, et communes alentours. Déplacement inclus dans le devis selon votre localisation.'],
            ['q' => 'Montez-vous les meubles IKEA et autres marques ?', 'a' => 'Oui — montage de meubles en kit toutes marques. Partenaire IKEA TaskRabbit pour une pose rapide et soignée.'],
            ['q' => 'Proposez-vous une garantie ?', 'a' => 'Les travaux concernés sont couverts par la garantie décennale lorsqu\'ils s\'y appliquent. Chaque chantier fait l\'objet d\'un contrôle final avec vous.'],
        ];
        @endphp
        <div class="divide-y divide-stone-200/90 rounded-sm border border-stone-200/90 bg-white">
            @foreach ($faqs as $i => $faq)
            <button type="button" @click="open = open === {{ $i }} ? -1 : {{ $i }}" class="flex w-full items-start justify-between gap-4 px-6 py-5 text-left transition-colors hover:bg-stone-50/80">
                <span class="font-serif text-lg font-semibold text-stone-900">{{ $faq['q'] }}</span>
                <span class="mt-1 shrink-0 font-mono text-accent" x-text="open === {{ $i }} ? '−' : '+'"></span>
            </button>
            <div x-show="open === {{ $i }}" x-cloak x-transition class="px-6 pb-5">
                <p class="text-sm leading-relaxed text-stone-600">{{ $faq['a'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 8. CTA FINAL IMMERSIF --}}
<section class="relative overflow-hidden bg-stone-900 py-24 text-center text-white lg:py-36" x-data="{ shown: false }" x-intersect.once="shown = true">
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(209,188,111,0.15),transparent_60%)]"></div>

    <div class="container relative z-10 mx-auto px-6 opacity-0 transition-all duration-1000" :class="shown ? 'translate-y-0 scale-100 opacity-100' : 'translate-y-12 scale-95 opacity-0'">
        <h2 class="mb-8 font-serif text-4xl font-bold sm:text-5xl lg:text-7xl">
            Prêt à <span class="italic text-accent">transformer</span> votre intérieur ?
        </h2>
        <p class="mx-auto mb-12 max-w-2xl text-lg text-stone-400 lg:text-xl">
            Confiez-nous votre cuisine ou votre dressing dans le Haut-Rhin. Devis 100% gratuit et réponse sous 24h.
        </p>
        <div class="mt-8 flex flex-col items-center justify-center gap-4 sm:flex-row">
            <a href="{{ route('contact') }}" class="inline-flex w-full items-center justify-center rounded-sm bg-accent px-10 py-5 text-sm font-bold uppercase tracking-widest text-stone-900 shadow-[0_0_40px_rgba(209,188,111,0.25)] transition-all hover:scale-105 hover:bg-white sm:w-auto">
                Discutons de votre projet
            </a>
            <a href="tel:{{ config('dhs.phone_e164') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-sm border border-stone-700 bg-transparent px-10 py-5 text-sm font-bold uppercase tracking-widest text-white transition-all hover:border-white hover:bg-white hover:text-stone-900 sm:w-auto">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                Appeler le {{ config('dhs.phone_display') }}
            </a>
        </div>
    </div>
</section>

@endsection

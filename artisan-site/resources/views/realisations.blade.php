@extends('layouts.app')

@section('title', 'Notre Portfolio | DREAM\'S HOUSE SERVICES')

@push('styles')
<style>
    @keyframes dh-shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }
    .dh-shimmer {
        position: relative;
    }
    .dh-shimmer::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(105deg, transparent 40%, rgba(209,188,111,0.12) 50%, transparent 60%);
        animation: dh-shimmer 8s ease-in-out infinite;
    }
    @keyframes dh-marquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .dh-marquee-track {
        animation: dh-marquee 32s linear infinite;
    }
</style>
@endpush

@section('content')

    {{-- HERO — plein écran, direction éditoriale sombre / or --}}
    <section
        class="relative min-h-[100svh] overflow-hidden bg-[#0a0908] text-[#f4f1ea]"
        x-data="{ hero: false }"
        x-intersect.once="hero = true"
    >
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_80%_60%_at_20%_20%,rgba(209,188,111,0.09),transparent_55%)]"></div>
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_50%_40%_at_90%_80%,rgba(80,70,60,0.35),transparent_50%)]"></div>
        <div class="pointer-events-none absolute inset-0 opacity-[0.35] mix-blend-soft-light" style="background-image: url('data:image/svg+xml,%3Csvg viewBox=%220 0 256 256%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cfilter id=%22n%22%3E%3CfeTurbulence type=%22fractalNoise%22 baseFrequency=%220.85%22 numOctaves=%224%22 stitchTiles=%22stitch%22/%3E%3C/filter%3E%3Crect width=%22100%25%22 height=%22100%25%22 filter=%22url(%23n)%22 opacity=%220.04%22/%3E%3C/svg%3E');"></div>
        <div class="pointer-events-none absolute inset-0 bg-[linear-gradient(to_bottom,rgba(10,9,8,0)_0%,#0a0908_100%)]"></div>

        <div class="relative z-10 mx-auto flex min-h-[100svh] max-w-[1600px] flex-col justify-center px-6 pb-24 pt-28 lg:flex-row lg:items-center lg:gap-16 lg:px-12 lg:pb-16 lg:pt-24">
            <div class="max-w-2xl flex-1 lg:max-w-none">
                <div
                    class="mb-10 flex items-center gap-3 transition-all duration-1000"
                    :class="hero ? 'translate-y-0 opacity-100' : 'translate-y-6 opacity-0'"
                >
                    <span class="h-px w-12 bg-accent"></span>
                    <p class="font-mono text-[10px] font-bold uppercase tracking-[0.55em] text-accent">Portfolio — Haut-Rhin</p>
                </div>

                <h1 class="font-serif font-medium leading-[0.92] tracking-tight">
                    <span
                        class="block text-[clamp(2.75rem,9vw,7rem)] text-white transition-all duration-1000 delay-100"
                        :class="hero ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'"
                    >Matière</span>
                    <span
                        class="my-1 block text-[clamp(2rem,6vw,4rem)] text-stone-600 transition-all duration-1000 delay-150"
                        :class="hero ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'"
                    >&</span>
                    <span
                        class="block bg-gradient-to-r from-accent via-[#e8d9a8] to-accent bg-clip-text text-[clamp(3rem,11vw,8.5rem)] italic text-transparent transition-all duration-1000 delay-200"
                        :class="hero ? 'translate-y-0 opacity-100' : 'translate-y-10 opacity-0'"
                    >précision</span>
                </h1>

                <p
                    class="mt-10 max-w-md text-sm leading-relaxed text-stone-500 transition-all duration-1000 delay-300 md:text-base"
                    :class="hero ? 'translate-y-0 opacity-100' : 'translate-y-6 opacity-0'"
                >
                    Chaque projet est une pièce unique : cuisines, dressings, mobilier. Une sélection de réalisations pour mesurer notre exigence — du premier trait à la dernière vis.
                </p>

                <div
                    class="mt-12 flex flex-wrap items-center gap-8 transition-all duration-1000 delay-[400ms]"
                    :class="hero ? 'translate-y-0 opacity-100' : 'translate-y-6 opacity-0'"
                >
                    <a href="#selection-travaux" class="group inline-flex items-center gap-3 border border-white/15 bg-white/[0.03] px-6 py-3.5 text-[11px] font-bold uppercase tracking-[0.25em] text-white backdrop-blur-sm transition-all hover:border-accent/50 hover:bg-accent/10">
                        Parcourir
                        <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <div class="flex items-baseline gap-2 font-mono text-[10px] uppercase tracking-[0.3em] text-stone-600">
                        <span class="text-accent">06</span>
                        <span>espaces</span>
                    </div>
                </div>
            </div>

            <div
                class="relative mt-16 flex flex-1 justify-center lg:mt-0 lg:justify-end"
            >
                <div
                    class="relative w-full max-w-md transition-all duration-[1200ms] delay-200 lg:max-w-lg"
                    :class="hero ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'"
                >
                    <div class="dh-shimmer pointer-events-none absolute -inset-3 rounded-sm border border-white/[0.08]"></div>
                    <div class="relative aspect-[4/5] overflow-hidden rounded-sm">
                        <img
                            src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80"
                            alt="Cuisine contemporaine sur-mesure"
                            class="h-full w-full object-cover transition-all duration-[1.4s] ease-out"
                            :class="hero ? 'scale-100 grayscale-0' : 'scale-110 grayscale'"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0a0908] via-transparent to-transparent opacity-70"></div>
                        <p class="absolute bottom-6 left-6 right-6 font-mono text-[9px] uppercase tracking-[0.4em] text-white/70">Réf. cuisine — sur-mesure</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="pointer-events-none absolute bottom-8 left-1/2 flex -translate-x-1/2 flex-col items-center gap-3">
            <span class="font-mono text-[9px] uppercase tracking-[0.4em] text-stone-600">Scroll</span>
            <div class="h-12 w-px bg-gradient-to-b from-accent/60 to-transparent"></div>
        </div>
    </section>

    {{-- Marquee texte --}}
    <div class="relative z-20 border-y border-white/5 bg-[#0f0e0c] py-4 text-accent/90">
        <div class="overflow-hidden font-mono text-[11px] font-bold uppercase tracking-[0.35em]">
            <div class="dh-marquee-track flex w-max gap-16 pr-16">
                <span class="flex shrink-0 items-center gap-16"><span>Sur-mesure</span><span class="text-white/20">·</span><span>Haut-Rhin</span><span class="text-white/20">·</span><span>Pose millimétrée</span><span class="text-white/20">·</span><span>Cuisines & dressings</span></span>
                <span class="flex shrink-0 items-center gap-16" aria-hidden="true"><span>Sur-mesure</span><span class="text-white/20">·</span><span>Haut-Rhin</span><span class="text-white/20">·</span><span>Pose millimétrée</span><span class="text-white/20">·</span><span>Cuisines & dressings</span></span>
            </div>
        </div>
    </div>

    {{-- GALERIE + MODALE --}}
    <section
        id="selection-travaux"
        class="relative bg-[#ebe8e2] pb-24 pt-16 lg:pb-32 lg:pt-24"
        x-data="{
            modalOpen: false,
            activeItem: null,
            galleryInView: false,
            items: [
                { id: 1, num: '01', tag: 'Cuisine', title: 'Cuisine Noir & Bois', desc: 'Finition mate anti-traces avec îlot central sur-mesure.', img: 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=82' },
                { id: 2, num: '02', tag: 'Rangement', title: 'Dressing Sous-Pente', desc: 'Optimisation de l\'espace avec penderies escamotables.', img: 'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?auto=format&fit=crop&w=1200&q=82' },
                { id: 3, num: '03', tag: 'Salle de bain', title: 'Meuble Vasque Suspendu', desc: 'Salle de bain épurée et plomberie invisible.', img: 'https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?auto=format&fit=crop&w=1200&q=82' },
                { id: 4, num: '04', tag: 'Cuisine', title: 'Cuisine Minimaliste', desc: 'Poignées invisibles et électroménager encastré.', img: 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?auto=format&fit=crop&w=1200&q=82' },
                { id: 5, num: '05', tag: 'Living', title: 'Aménagement Salon', desc: 'Bibliothèque et meuble TV intégrés.', img: 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&w=1600&q=82' },
                { id: 6, num: '06', tag: 'Détail', title: 'Détail Menuiserie', desc: 'Ajustement parfait des façades.', img: 'https://images.unsplash.com/photo-1581141849291-1125c7b692b5?auto=format&fit=crop&w=1200&q=82' },
            ],
            openModal(item) {
                this.activeItem = item;
                this.modalOpen = true;
                document.body.style.overflow = 'hidden';
            },
            closeModal() {
                this.modalOpen = false;
                setTimeout(() => { this.activeItem = null; }, 300);
                document.body.style.overflow = 'auto';
            }
        }"
    >
        <div class="pointer-events-none absolute inset-0 bg-[linear-gradient(180deg,rgba(255,255,255,0.4)_0%,transparent_35%,transparent_100%)]"></div>
        <div class="pointer-events-none absolute right-0 top-[10%] h-[50vh] w-[45%] max-w-xl bg-[radial-gradient(ellipse_at_top_right,rgba(209,188,111,0.12),transparent_60%)]"></div>

        <div class="relative z-10 mx-auto max-w-7xl px-5 md:px-10">
            <header class="relative mb-16 md:mb-20">
                <div class="pointer-events-none absolute -left-4 top-0 hidden h-[min(100%,14rem)] w-px bg-gradient-to-b from-accent via-accent/40 to-transparent md:block lg:-left-2"></div>

                <div class="relative overflow-hidden rounded-2xl border border-stone-900/[0.07] bg-gradient-to-br from-white/80 via-[#faf9f6] to-[#f0ede6]/90 p-8 shadow-[0_1px_0_0_rgba(255,255,255,0.9)_inset,0_20px_50px_-25px_rgba(0,0,0,0.08)] md:p-10 lg:p-12 lg:rounded-3xl">
                    <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-accent/[0.09] blur-3xl"></div>
                    <div class="pointer-events-none absolute bottom-0 left-1/3 h-px w-2/3 bg-gradient-to-r from-transparent via-stone-900/10 to-transparent"></div>

                    <div class="relative grid gap-10 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-end lg:gap-12 xl:gap-16">
                        <div>
                            <div class="mb-6 flex flex-wrap items-center gap-4">
                                <span class="inline-flex items-center gap-2 rounded-full border border-stone-900/10 bg-white/60 px-3 py-1.5 font-mono text-[9px] font-bold uppercase tracking-[0.4em] text-stone-500 backdrop-blur-sm">
                                    Sélection
                                </span>
                                <span class="hidden h-px w-12 bg-stone-900/15 sm:block" aria-hidden="true"></span>
                                <span class="font-mono text-[10px] font-bold tabular-nums tracking-[0.2em] text-accent">01 — 06</span>
                            </div>

                            <h2 class="font-serif font-medium tracking-tight text-stone-900">
                                <span class="block text-[clamp(2rem,4.5vw,2.75rem)] leading-none text-stone-500/95">Travaux</span>
                                <span class="relative mt-2 block text-[clamp(2.75rem,7vw,4.75rem)] leading-[0.95]">
                                    <span class="bg-gradient-to-br from-accent via-[#c4ae5c] to-accent bg-clip-text italic text-transparent">récents</span>
                                    <span class="absolute -bottom-1 left-0 h-[2px] w-[min(100%,12rem)] rounded-full bg-gradient-to-r from-accent/80 via-accent/30 to-transparent" aria-hidden="true"></span>
                                </span>
                            </h2>
                        </div>

                        <div class="relative max-w-lg lg:max-w-sm lg:border-l lg:border-stone-900/10 lg:pl-10 xl:max-w-md xl:pl-12">
                            <svg class="absolute -left-1 -top-2 h-10 w-10 text-stone-200/80 lg:-left-2" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                            <p class="relative pl-6 text-sm leading-[1.8] text-stone-600 md:text-[15px]">
                                Ouvrez chaque projet pour le détail. Une même ligne directrice : matériaux soignés, assemblages précis, finitions impeccables.
                            </p>
                            <p class="relative mt-5 pl-6 font-mono text-[10px] uppercase tracking-[0.28em] text-stone-400">
                                Haut-Rhin · sur-mesure
                            </p>
                        </div>
                    </div>
                </div>
            </header>

            <div class="relative space-y-8 md:space-y-12" x-intersect.once="galleryInView = true">
                <template x-for="(item, index) in items" :key="item.id">
                    <article
                        role="button"
                        tabindex="0"
                        class="group relative cursor-pointer overflow-hidden rounded-[1.75rem] border border-stone-900/[0.07] bg-white shadow-[0_1px_0_0_rgba(255,255,255,0.9)_inset,0_20px_50px_-28px_rgba(0,0,0,0.12)] transition-all duration-[650ms] ease-out focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-4 focus-visible:ring-offset-[#ebe8e2] md:rounded-[2rem] hover:border-accent/25 hover:shadow-[0_28px_70px_-24px_rgba(0,0,0,0.18),0_0_0_1px_rgba(209,188,111,0.18)]"
                        :class="galleryInView ? 'translate-y-0 opacity-100' : 'translate-y-16 opacity-0'"
                        :style="'transition-delay: ' + (index * 85) + 'ms'"
                        @@click="openModal(item)"
                        @@keydown.enter.prevent="openModal(item)"
                        @@keydown.space.prevent="openModal(item)"
                    >
                        <div
                            class="flex flex-col divide-y divide-stone-200/90 md:min-h-[min(420px,52vh)] md:flex-row md:divide-x md:divide-y-0"
                            :class="index % 2 === 1 ? 'md:flex-row-reverse' : ''"
                        >
                            <div class="relative min-h-[300px] flex-[1.2] overflow-hidden bg-[#0c0b0a] md:min-h-[400px]">
                                <img
                                    :src="item.img"
                                    :alt="item.title"
                                    class="h-full w-full object-cover transition-transform duration-[1.2s] ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.04]"
                                    loading="lazy"
                                    decoding="async"
                                >
                                <div class="pointer-events-none absolute inset-0 bg-gradient-to-tr from-black/25 via-transparent to-transparent opacity-60"></div>
                                <div class="pointer-events-none absolute inset-0 opacity-0 mix-blend-overlay transition-opacity duration-500 group-hover:opacity-100" style="background: radial-gradient(circle at 30% 20%, rgba(209,188,111,0.15), transparent 55%);"></div>
                                <span class="absolute left-5 top-5 inline-flex items-center rounded-md border border-white/20 bg-black/40 px-2.5 py-1 font-mono text-[10px] font-bold tabular-nums text-accent backdrop-blur-md md:left-7 md:top-7" x-text="item.num"></span>
                            </div>

                            <div class="relative flex flex-[0.85] flex-col justify-center bg-gradient-to-br from-white via-[#faf9f7] to-[#f3f0ea] p-8 md:p-10 lg:p-12 xl:p-14">
                                <span class="pointer-events-none absolute right-4 top-4 select-none font-serif text-[clamp(4rem,14vw,7rem)] font-medium leading-none text-stone-200/90 md:right-6 md:top-6" x-text="item.num" aria-hidden="true"></span>

                                <div class="relative z-10 max-w-lg">
                                    <span class="inline-flex rounded-full border border-stone-900/10 bg-white/80 px-3 py-1 font-mono text-[9px] font-bold uppercase tracking-[0.2em] text-stone-600 shadow-sm backdrop-blur-sm" x-text="item.tag"></span>
                                    <h3 class="mt-5 font-serif text-2xl font-semibold leading-[1.15] tracking-tight text-stone-900 md:text-3xl lg:text-[2rem]" x-text="item.title"></h3>
                                    <p class="mt-4 text-[15px] leading-[1.75] text-stone-600" x-text="item.desc"></p>

                                    <span class="mt-8 inline-flex items-center gap-3 font-mono text-[10px] font-bold uppercase tracking-[0.28em] text-accent">
                                        <span class="h-px w-10 bg-accent/60 transition-all duration-300 group-hover:w-14"></span>
                                        Agrandir
                                        <svg class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </article>
                </template>
            </div>
        </div>

        {{-- Modale : téléportée sur <body> pour rester centrée dans la fenêtre (le <main> a transform → fixed était cassé) --}}
        <template x-teleport="body">
            <div
                x-show="modalOpen"
                x-cloak
                class="fixed inset-0 z-[200]"
                style="display: none;"
                @@keydown.escape.window="modalOpen && closeModal()"
            >
                <div
                    x-show="modalOpen"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-300"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="absolute inset-0 bg-[#050504]/92 backdrop-blur-md"
                    @@click="closeModal()"
                ></div>

                <div class="pointer-events-none fixed inset-0 z-[201] flex items-center justify-center overflow-y-auto overflow-x-hidden overscroll-contain px-4 py-10 sm:px-6 sm:py-12 lg:px-10">
                    <div
                        x-show="modalOpen"
                        x-transition:enter="transition ease-out duration-[450ms]"
                        x-transition:enter-start="translate-y-8 scale-[0.96] opacity-0"
                        x-transition:enter-end="translate-y-0 scale-100 opacity-100"
                        x-transition:leave="transition ease-in duration-300"
                        x-transition:leave-start="translate-y-0 scale-100 opacity-100"
                        x-transition:leave-end="translate-y-6 scale-[0.98] opacity-0"
                        class="pointer-events-auto relative my-auto flex w-full max-w-5xl flex-col overflow-hidden rounded-xl border border-white/10 bg-[#121110] shadow-[0_0_0_1px_rgba(209,188,111,0.15),0_40px_100px_-20px_rgba(0,0,0,0.85)] md:max-h-[min(92vh,900px)] md:flex-row md:rounded-2xl"
                        @@click.stop
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="modal-projet-title"
                    >
                        <button type="button" @@click="closeModal()" class="absolute right-3 top-3 z-30 flex h-11 w-11 items-center justify-center rounded-full border border-white/10 bg-black/50 text-white backdrop-blur-md transition-colors hover:border-accent/50 hover:bg-accent hover:text-stone-900 md:right-5 md:top-5">
                            <span class="sr-only">Fermer</span>
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>

                        <template x-if="activeItem">
                            <div class="flex w-full flex-col md:max-h-[min(92vh,900px)] md:flex-row md:min-h-0">
                                <div class="relative h-[38vh] min-h-[260px] w-full shrink-0 overflow-hidden bg-[#0a0908] md:h-auto md:w-3/5 md:min-h-[min(440px,55vh)]">
                                    <img
                                        :src="activeItem.img"
                                        :alt="activeItem.title"
                                        class="absolute inset-0 h-full w-full object-cover"
                                        decoding="async"
                                    >
                                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-black/50 via-transparent to-transparent md:bg-gradient-to-t md:from-black/60 md:via-black/10"></div>
                                    <div class="pointer-events-none absolute inset-0 shadow-[inset_0_0_80px_rgba(0,0,0,0.35)]"></div>
                                    <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-black/70 to-transparent md:h-32"></div>
                                    <span class="absolute bottom-6 left-6 inline-flex items-center rounded-md border border-white/10 bg-black/40 px-2.5 py-1 font-mono text-[10px] font-bold text-accent backdrop-blur-md" x-text="activeItem.num"></span>
                                </div>
                                <div class="flex min-h-0 w-full flex-col justify-center overflow-y-auto border-t border-white/[0.07] bg-[#121110] p-8 md:w-2/5 md:border-l md:border-t-0 md:p-10">
                                    <p class="font-mono text-[10px] font-bold uppercase tracking-[0.35em] text-accent" x-text="activeItem.tag"></p>
                                    <h3 id="modal-projet-title" class="mt-4 font-serif text-2xl font-semibold leading-tight text-white lg:text-[1.75rem]" x-text="activeItem.title"></h3>
                                    <p class="mt-6 text-sm leading-relaxed text-stone-400 lg:text-[15px]" x-text="activeItem.desc"></p>
                                    <a href="{{ route('contact') }}" class="mt-10 inline-flex w-full shrink-0 items-center justify-center gap-2 border border-accent/35 bg-accent/10 py-4 text-[11px] font-bold uppercase tracking-[0.2em] text-accent transition-all hover:scale-[1.01] hover:border-accent hover:bg-accent hover:text-stone-900">
                                        Demander un devis
                                    </a>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </template>
    </section>

    {{-- Transition + CTA --}}
    <div class="h-[12vh] bg-gradient-to-b from-[#ebe8e2] via-[#1a1815] to-[#0a0908]"></div>

    <section class="relative overflow-hidden bg-[#0a0908] py-24 text-center text-[#f4f1ea] lg:py-36" x-data="{ shown: false }" x-intersect.once="shown = true">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_80%_60%_at_50%_100%,rgba(209,188,111,0.12),transparent_55%)]"></div>
        <div class="pointer-events-none absolute left-1/2 top-0 h-px w-[min(90%,48rem)] -translate-x-1/2 bg-gradient-to-r from-transparent via-accent/40 to-transparent"></div>

        <div class="container relative z-10 mx-auto max-w-4xl px-6 opacity-0 transition-all duration-1000" :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-14 opacity-0'">
            <p class="font-mono text-[10px] font-bold uppercase tracking-[0.45em] text-accent">Suite</p>
            <h2 class="mt-6 font-serif text-[clamp(2.25rem,6vw,4.5rem)] font-medium leading-[1.08]">
                Votre pièce <span class="italic text-accent">suivante</span>
            </h2>
            <p class="mx-auto mt-8 max-w-xl text-base leading-relaxed text-stone-500 lg:text-lg">
                Devis gratuit, réponse sous 24h. Parlez-nous de votre projet dans le Haut-Rhin.
            </p>

            <div class="mt-12 flex flex-col items-stretch justify-center gap-4 sm:flex-row sm:items-center">
                <a href="{{ route('contact') }}" class="inline-flex items-center justify-center bg-accent px-10 py-5 text-sm font-bold uppercase tracking-[0.2em] text-stone-900 shadow-[0_0_60px_-10px_rgba(209,188,111,0.5)] transition-all hover:scale-[1.02] hover:bg-white">
                    Discutons du projet
                </a>
                <a href="tel:+33749339015" class="inline-flex items-center justify-center gap-3 border border-white/15 px-10 py-5 text-sm font-bold uppercase tracking-[0.15em] text-white transition-all hover:border-white/40 hover:bg-white/5">
                    <svg class="h-5 w-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    07 49 33 90 15
                </a>
            </div>
        </div>
    </section>

@endsection

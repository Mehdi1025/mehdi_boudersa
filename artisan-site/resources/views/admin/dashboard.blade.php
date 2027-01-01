@extends('layouts.admin')

@section('title', 'Daily Pulse — Command Center')

@section('admin_content')
@php
    $chantiersCount = 3;
    $leads = [
        ['name' => 'Sophie M.', 'intent' => 'Dressing sur mesure — Mulhouse', 'channel' => 'Formulaire site', 'time' => 'Il y a 2 h'],
        ['name' => 'Marc D.', 'intent' => 'Installation cuisine complète', 'channel' => 'Demande de devis', 'time' => 'Il y a 5 h'],
        ['name' => 'Atelier Lumière', 'intent' => 'Bricolage & luminaires', 'channel' => 'Contact direct', 'time' => 'Hier'],
    ];
@endphp

<div class="relative min-h-full" x-data="dailyPulse()">
    {{-- Toast --}}
    <div
        x-show="storyToast"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed bottom-6 left-1/2 z-[60] w-[min(calc(100vw-2rem),22rem)] -translate-x-1/2 rounded-2xl border border-black/[0.06] bg-[#F9F9F7] px-5 py-4 text-center shadow-[0_16px_48px_-12px_rgba(18,18,18,0.18)]"
        x-cloak
    >
        <p class="font-instrument text-base leading-snug text-[#121212]" x-text="storyToast"></p>
        <p class="mt-1.5 font-sans text-[11px] text-[#121212]/45">Action enregistrée (démo).</p>
    </div>

    <div class="mx-auto max-w-5xl px-5 pb-20 pt-8 sm:px-8 sm:pt-10 lg:px-12 lg:pt-12">
        {{-- En-tête de page --}}
        <header class="mb-10 sm:mb-12">
            <p class="font-mono-technical text-[10px] font-semibold uppercase tracking-[0.35em] text-[#D1BC6F]">Daily Pulse</p>
            <h1 class="sr-only">Tableau de bord Daily Pulse</h1>
        </header>

        {{-- Focus du jour --}}
        <div
            class="mb-10 flex max-w-full flex-col gap-3 rounded-2xl border border-[#D1BC6F]/20 bg-[#D1BC6F]/[0.08] px-4 py-3 sm:mb-12 sm:flex-row sm:items-center sm:gap-4 sm:px-5 sm:py-3.5 opacity-0 animate-fade-in"
        >
            <div class="flex flex-wrap items-center gap-3">
                <span class="relative flex h-2 w-2 shrink-0">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#D1BC6F] opacity-60"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-[#D1BC6F]"></span>
                </span>
                <p class="font-sans text-[11px] font-semibold uppercase leading-snug tracking-[0.2em] text-[#121212]/80 sm:tracking-[0.18em]">
                    Prochain RDV · Sophie M. · <span class="font-mono-technical tracking-normal text-[#D1BC6F]">14h00</span> · Mulhouse
                </p>
            </div>
            <a
                href="https://www.google.com/maps/search/?api=1&amp;query=Mulhouse"
                target="_blank"
                rel="noopener noreferrer"
                class="shrink-0 font-mono-technical text-[10px] font-medium uppercase tracking-wide text-[#121212]/55 underline decoration-[#D1BC6F]/50 underline-offset-4 transition hover:text-[#121212] sm:ml-auto"
            >
                Itinéraire →
            </a>
        </div>

        {{-- Salutation --}}
        <section class="mb-14 sm:mb-16">
            <p class="font-instrument text-[clamp(1.65rem,4.5vw,2.5rem)] leading-[1.28] tracking-[-0.02em] text-[#121212]">
                Bonjour Mehdi,<br class="hidden sm:inline" />
                <span class="text-[#121212]/75"> aujourd'hui le ciel est </span>
                <span class="whitespace-nowrap text-[#D1BC6F]" x-text="weatherText">…</span><span class="text-[#121212]/75">,</span>
            </p>
            <p class="mt-4 font-instrument text-[clamp(1.65rem,4.5vw,2.5rem)] leading-[1.28] tracking-[-0.02em] text-[#121212]">
                <span class="font-mono-technical text-[0.85em] font-semibold tabular-nums">{{ $chantiersCount }}</span>
                <span class="text-[#121212]/75"> chantiers vous attendent.</span>
            </p>
            <p class="mt-6 flex items-center gap-2 font-mono-technical text-xs text-[#121212]/35">
                <span class="inline-block h-px w-8 bg-[#D1BC6F]/40"></span>
                Mulhouse · météo actualisée
            </p>
        </section>

        {{-- Bloc Performance (carte unique) --}}
        <section aria-labelledby="perf-heading" class="mb-16 sm:mb-20">
            <div class="overflow-hidden rounded-3xl border border-black/[0.06] bg-[#F9F9F7] shadow-[0_1px_0_0_rgba(18,18,18,0.04)]">
                <div class="border-b border-black/[0.05] px-6 py-5 sm:px-8 sm:py-6">
                    <h2 id="perf-heading" class="font-instrument text-xl text-[#121212] sm:text-2xl">Performance du mois</h2>
                    <p class="mt-1.5 max-w-xl font-sans text-sm leading-relaxed text-[#121212]/45">Rentabilité et trésorerie prévisionnelle — survolez le miroir pour le détail.</p>
                </div>

                <div class="grid gap-10 p-6 sm:gap-12 sm:p-8 lg:grid-cols-2 lg:items-center lg:gap-0 lg:p-10">
                    {{-- Profit-Mirror --}}
                    <div class="flex justify-center lg:justify-center lg:border-r lg:border-black/[0.05] lg:pr-10">
                        <div
                            class="relative"
                            @mouseenter="mirrorHover = true"
                            @mouseleave="mirrorHover = false"
                        >
                            <div
                                class="relative flex aspect-square w-[min(100%,260px)] max-w-[280px] items-center justify-center rounded-full p-[3px] shadow-[0_24px_64px_-28px_rgba(209,188,111,0.55)] transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] sm:w-[min(100%,280px)]"
                                :class="mirrorHover ? 'scale-[1.03]' : 'scale-100'"
                                style="background: linear-gradient(145deg, rgba(209,188,111,0.9) 0%, rgba(209,188,111,0.2) 42%, #F9F9F7 100%);"
                            >
                                <div class="flex h-full w-full flex-col items-center justify-center rounded-full bg-[#F9F9F7] p-6 sm:p-8">
                                    <span class="font-mono-technical text-[10px] font-semibold uppercase tracking-[0.25em] text-[#121212]/30">Profit-Mirror</span>
                                    <span class="mt-3 font-mono-technical text-[clamp(2.5rem,8vw,3.25rem)] font-semibold leading-none tabular-nums tracking-tight text-[#121212]">78%</span>
                                    <span class="mt-2 font-sans text-sm text-[#121212]/45">marge nette</span>
                                </div>
                            </div>

                            <div
                                x-show="mirrorHover"
                                x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 scale-[0.97]"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-200"
                                x-transition:leave-start="opacity-100"
                                x-transition:leave-end="opacity-0"
                                class="absolute inset-0 flex flex-col justify-center rounded-full border border-white/90 bg-white/95 px-6 py-5 shadow-inner backdrop-blur-sm sm:px-8"
                                x-cloak
                            >
                                <p class="font-mono-technical text-[10px] font-semibold uppercase tracking-[0.2em] text-[#D1BC6F]">Synthèse</p>
                                <ul class="mt-4 space-y-2.5 font-mono-technical text-sm tabular-nums text-[#121212]">
                                    <li class="flex justify-between gap-6"><span class="text-[#121212]/45">CA</span><span>48 920 €</span></li>
                                    <li class="flex justify-between gap-6"><span class="text-[#121212]/45">Charges</span><span>10 760 €</span></li>
                                    <li class="flex justify-between gap-6 border-t border-black/[0.06] pt-3 font-semibold"><span class="text-[#121212]/45">Marge</span><span class="text-[#D1BC6F]">38 160 €</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    {{-- Trésorerie --}}
                    <div class="flex flex-col justify-center lg:pl-4">
                        <h3 class="font-instrument text-lg text-[#121212]">Flux à 15 jours</h3>
                        <p class="mt-1 font-sans text-xs leading-relaxed text-[#121212]/40">Acomptes et soldes de fin de chantier attendus.</p>
                        <div class="mt-8 flex items-end justify-center gap-10 sm:justify-start sm:gap-12">
                            @foreach ([['h' => 52, 'l' => 'J+5', 'tone' => 'gold'], ['h' => 30, 'l' => 'J+9', 'tone' => 'pearl'], ['h' => 68, 'l' => 'J+14', 'tone' => 'gold']] as $bar)
                                <div class="flex flex-col items-center gap-3">
                                    <div class="flex h-28 w-2 flex-col justify-end overflow-hidden rounded-full bg-[#ececea]/70">
                                        <div
                                            class="w-full rounded-full {{ $bar['tone'] === 'gold' ? 'bg-gradient-to-t from-[#D1BC6F] to-[#D1BC6F]/25' : 'bg-gradient-to-t from-[#c4c4c0] to-[#f0f0ee]' }}"
                                            style="height: {{ $bar['h'] }}%"
                                        ></div>
                                    </div>
                                    <span class="font-mono-technical text-[9px] uppercase tracking-wider text-[#121212]/35">{{ $bar['l'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Smart-Pipeline --}}
        <section id="smart-pipeline" class="scroll-mt-24">
            <div class="mb-8 border-b border-black/[0.05] pb-6">
                <p class="font-mono-technical text-[10px] font-semibold uppercase tracking-[0.35em] text-[#D1BC6F]">Intentions</p>
                <h2 class="mt-2 font-instrument text-2xl text-[#121212] sm:text-[1.75rem]">Smart-Pipeline</h2>
                <p class="mt-2 max-w-lg font-sans text-sm text-[#121212]/45">Leads issus du site — réponse en un geste.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
                @foreach ($leads as $lead)
                    <article class="group flex flex-col rounded-2xl border border-black/[0.06] bg-[#FFFFFF] p-6 shadow-[0_2px_16px_-4px_rgba(18,18,18,0.06)] transition duration-300 ease-out hover:-translate-y-0.5 hover:border-[#D1BC6F]/35 hover:shadow-[0_12px_40px_-16px_rgba(209,188,111,0.18)]">
                        <div class="flex items-center justify-between gap-3">
                            <span class="rounded-full bg-[#F9F9F7] px-2.5 py-1 font-mono-technical text-[9px] font-semibold uppercase tracking-wider text-[#121212]/40">Lead</span>
                            <span class="font-mono-technical text-[10px] text-[#121212]/30">{{ $lead['time'] }}</span>
                        </div>

                        <div class="mt-5 flex items-start justify-between gap-3">
                            <p class="min-w-0 flex-1 font-instrument text-lg leading-snug text-[#121212]">{{ $lead['name'] }}</p>
                            <div class="flex shrink-0 gap-1.5 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                <a
                                    href="https://wa.me/33749339015?text={{ rawurlencode('Bonjour, je reprends votre demande DREAM\'S HOUSE.') }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex h-8 w-8 items-center justify-center rounded-full bg-[#F9F9F7] text-[#128C7E] ring-1 ring-black/[0.05] transition hover:bg-[#ecfdf5]"
                                    title="WhatsApp"
                                    @click="quickPing({{ json_encode('WhatsApp — '.$lead['name']) }})"
                                >
                                    <i data-lucide="message-circle" class="h-3.5 w-3.5"></i>
                                </a>
                                <a
                                    href="tel:+33749339015"
                                    class="flex h-8 w-8 items-center justify-center rounded-full bg-[#121212] text-white transition hover:bg-[#121212]/90"
                                    title="Appeler"
                                    @click="quickPing({{ json_encode('Appel — '.$lead['name']) }})"
                                >
                                    <i data-lucide="phone" class="h-3.5 w-3.5"></i>
                                </a>
                            </div>
                        </div>

                        <p class="mt-3 flex-1 font-sans text-sm leading-relaxed text-[#121212]/55">{{ $lead['intent'] }}</p>
                        <p class="mt-3 font-mono-technical text-[10px] text-[#121212]/30">{{ $lead['channel'] }}</p>

                        <button
                            type="button"
                            class="mt-6 flex w-full items-center justify-center gap-2 rounded-lg bg-[#121212] py-3 font-sans text-[11px] font-semibold uppercase tracking-[0.15em] text-white transition hover:bg-[#2a2624]"
                            @click="openStory({{ json_encode($lead['name']) }})"
                        >
                            <i data-lucide="sparkles" class="h-3.5 w-3.5 text-[#D1BC6F]"></i>
                            Story du projet
                        </button>
                    </article>
                @endforeach
            </div>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
function dailyPulse() {
    return {
        weatherText: '…',
        mirrorHover: false,
        storyToast: null,
        init() {
            this.loadWeather();
        },
        async loadWeather() {
            try {
                const r = await fetch('https://api.open-meteo.com/v1/forecast?latitude=47.7485&longitude=7.3359&current_weather=true');
                const d = await r.json();
                const code = d.current_weather?.weathercode ?? 0;
                this.weatherText = this.mapWeatherFr(code);
            } catch (e) {
                this.weatherText = 'dégagé';
            }
            this.$nextTick(() => { if (typeof lucide !== 'undefined') lucide.createIcons(); });
        },
        mapWeatherFr(code) {
            if (code === 0) return 'dégagé';
            if ([1, 2, 3].includes(code)) return 'nuageux';
            if ([45, 48].includes(code)) return 'brumeux';
            if ([51, 53, 55, 56, 57].includes(code)) return 'bruineux';
            if ([61, 63, 65, 66, 67, 80, 81, 82].includes(code)) return 'pluvieux';
            if ([71, 73, 75, 77, 85, 86].includes(code)) return 'enneigé';
            if ([95, 96, 99].includes(code)) return 'orageux';
            return 'agréable';
        },
        openStory(name) {
            this.storyToast = 'Story créée pour ' + name;
            clearTimeout(this._toastTimer);
            this._toastTimer = setTimeout(() => { this.storyToast = null; }, 4200);
            this.$nextTick(() => { if (typeof lucide !== 'undefined') lucide.createIcons(); });
        },
        quickPing(message) {
            this.storyToast = message;
            clearTimeout(this._toastTimer);
            this._toastTimer = setTimeout(() => { this.storyToast = null; }, 2800);
            this.$nextTick(() => { if (typeof lucide !== 'undefined') lucide.createIcons(); });
        }
    };
}
</script>
@endpush

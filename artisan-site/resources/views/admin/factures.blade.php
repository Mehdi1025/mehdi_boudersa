@extends('layouts.admin')

@section('title', 'Finance Hub — Command Center')

@section('admin_content')
@php
    $factures = [
        ['ref' => 'F-2026-0142', 'client' => 'Sophie Martin', 'montant' => '1 180 €', 'date' => '02/04/2026', 'statut' => 'paye', 'label' => 'Payé'],
        ['ref' => 'F-2026-0138', 'client' => 'SARL Atelier Nord', 'montant' => '4 200 €', 'date' => '28/03/2026', 'statut' => 'attente', 'label' => 'En attente'],
        ['ref' => 'F-2026-0121', 'client' => 'Marc Dubois', 'montant' => '890 €', 'date' => '15/03/2026', 'statut' => 'retard', 'label' => 'Retard'],
        ['ref' => 'F-2026-0115', 'client' => 'Famille Haas', 'montant' => '2 450 €', 'date' => '10/03/2026', 'statut' => 'paye', 'label' => 'Payé'],
        ['ref' => 'F-2026-0099', 'client' => 'Julie R.', 'montant' => '3 100 €', 'date' => '22/02/2026', 'statut' => 'attente', 'label' => 'En attente'],
    ];
    $nbRetards = collect($factures)->where('statut', 'retard')->count();
    $badgeDot = [
        'paye' => ['border' => 'border-emerald-200', 'dot' => 'bg-emerald-500', 'text' => 'text-emerald-900'],
        'attente' => ['border' => 'border-orange-200', 'dot' => 'bg-orange-500', 'text' => 'text-orange-900'],
        'retard' => ['border' => 'border-red-200', 'dot' => 'bg-red-500', 'text' => 'text-red-900'],
    ];
@endphp

<div
    class="mx-auto max-w-5xl px-5 pb-20 pt-8 sm:px-8 lg:px-12 lg:pt-10"
    x-data="financeHub()"
    x-init="$nextTick(() => { if (typeof lucide !== 'undefined') lucide.createIcons(); })"
>
    <header class="mb-10 flex flex-col gap-6 sm:mb-12 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="font-mono-technical text-[10px] font-semibold uppercase tracking-[0.35em] text-[#D1BC6F]">Finance Hub</p>
            <h1 class="mt-2 font-instrument text-3xl tracking-tight text-[#121212] sm:text-4xl">Factures & encaissements</h1>
            <p class="mt-2 font-sans text-sm text-[#121212]/45">Vue consolidée — données de démonstration.</p>
        </div>
        <button
            type="button"
            class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-black/[0.08] bg-white px-5 py-2.5 font-sans text-sm font-semibold text-[#121212] shadow-sm transition hover:bg-[#F9F9F7]"
            @click="createOpen = !createOpen; $nextTick(() => { if (typeof lucide !== 'undefined') lucide.createIcons(); })"
        >
            <i data-lucide="plus" class="h-4 w-4"></i>
            Nouveau devis
        </button>
    </header>

    {{-- KPIs --}}
    <div class="mb-10 grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-black/[0.06] bg-[#F9F9F7] px-6 py-6 shadow-[0_1px_0_0_rgba(18,18,18,0.04)]">
            <p class="font-sans text-[11px] font-medium uppercase tracking-wider text-[#121212]/45">Total encaissé · Avril</p>
            <p class="mt-3 font-instrument text-3xl tracking-tight text-[#121212] sm:text-[2rem]">12 420 €</p>
            <span class="mt-3 inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 font-mono-technical text-[11px] font-semibold text-emerald-700 ring-1 ring-emerald-200/80">+12 %</span>
        </div>
        <div class="rounded-2xl border border-black/[0.06] bg-[#F9F9F7] px-6 py-6 shadow-[0_1px_0_0_rgba(18,18,18,0.04)]">
            <p class="font-sans text-[11px] font-medium uppercase tracking-wider text-[#121212]/45">En attente</p>
            <p class="mt-3 font-mono-technical text-3xl font-semibold tabular-nums tracking-tight text-stone-500 sm:text-[2rem]">7 300 €</p>
        </div>
        <div class="rounded-2xl border border-black/[0.06] bg-[#F9F9F7] px-6 py-6 shadow-[0_1px_0_0_rgba(18,18,18,0.04)]">
            <p class="font-sans text-[11px] font-medium uppercase tracking-wider text-[#121212]/45">Retards</p>
            <div class="mt-3 flex items-center gap-3">
                <p class="font-mono-technical text-3xl font-semibold tabular-nums tracking-tight text-[#121212] sm:text-[2rem]">{{ $nbRetards }}</p>
                @if ($nbRetards > 0)
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-500 opacity-75"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-red-500"></span>
                    </span>
                @endif
            </div>
            <p class="mt-2 font-sans text-xs text-[#121212]/35">facture(s) à relancer</p>
        </div>
    </div>

    {{-- Recherche & filtres --}}
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
        <div class="relative min-w-0 flex-1">
            <i data-lucide="search" class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-[#121212]/25"></i>
            <input
                type="search"
                x-model="q"
                placeholder="Rechercher un client ou une réf…"
                class="w-full rounded-full border border-black/[0.08] bg-white py-3 pl-11 pr-4 font-sans text-sm text-[#121212] placeholder:text-[#121212]/35 shadow-sm transition focus:border-[#D1BC6F]/50 focus:outline-none focus:ring-1 focus:ring-[#D1BC6F]/30"
            />
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" class="rounded-full px-4 py-2 font-sans text-xs font-semibold transition" :class="filter === 'paye' ? 'bg-[#121212] text-white' : 'bg-white text-[#121212]/55 ring-1 ring-black/[0.08] hover:bg-[#F9F9F7]'" @click="filter = 'paye'">Payé</button>
            <button type="button" class="rounded-full px-4 py-2 font-sans text-xs font-semibold transition" :class="filter === 'attente' ? 'bg-[#121212] text-white' : 'bg-white text-[#121212]/55 ring-1 ring-black/[0.08] hover:bg-[#F9F9F7]'" @click="filter = 'attente'">En attente</button>
            <button type="button" class="rounded-full px-4 py-2 font-sans text-xs font-semibold transition" :class="filter === 'retard' ? 'bg-[#121212] text-white' : 'bg-white text-[#121212]/55 ring-1 ring-black/[0.08] hover:bg-[#F9F9F7]'" @click="filter = 'retard'">Retard</button>
            <button type="button" class="ml-1 font-sans text-[11px] text-[#121212]/40 underline decoration-[#121212]/20 underline-offset-2 transition hover:text-[#121212]" @click="filter = 'tous'">Tout afficher</button>
        </div>
    </div>

    {{-- Panneau devis --}}
    <div
        x-show="createOpen"
        x-transition
        x-cloak
        class="mb-10 overflow-hidden rounded-2xl border border-black/[0.06] bg-white shadow-sm"
    >
        <div class="border-b border-black/[0.05] px-6 py-4">
            <h2 class="font-instrument text-lg text-[#121212]">Nouveau devis</h2>
            <p class="font-sans text-xs text-[#121212]/45">Simulation — non enregistré.</p>
        </div>
        <form class="grid gap-5 p-6 sm:grid-cols-2" onsubmit="return false;">
            <div class="sm:col-span-2">
                <label class="block font-sans text-[11px] font-semibold uppercase tracking-wider text-[#121212]/45">Client</label>
                <input type="text" class="mt-1.5 w-full rounded-xl border border-black/[0.08] bg-white px-4 py-2.5 font-sans text-sm focus:border-[#D1BC6F]/50 focus:outline-none focus:ring-1 focus:ring-[#D1BC6F]/30" placeholder="Nom ou société">
            </div>
            <div>
                <label class="block font-sans text-[11px] font-semibold uppercase tracking-wider text-[#121212]/45">Montant TTC</label>
                <input type="text" class="mt-1.5 w-full rounded-xl border border-black/[0.08] px-4 py-2.5 font-mono-technical text-sm tabular-nums focus:border-[#D1BC6F]/50 focus:outline-none focus:ring-1 focus:ring-[#D1BC6F]/30" placeholder="0,00 €">
            </div>
            <div class="flex flex-wrap gap-3 sm:col-span-2">
                <button type="button" class="rounded-xl bg-[#121212] px-5 py-2.5 font-sans text-sm font-semibold text-white hover:bg-[#121212]/90">Enregistrer</button>
                <button type="button" class="rounded-xl border border-black/[0.08] px-5 py-2.5 font-sans text-sm text-[#121212]/60 hover:bg-[#F9F9F7]" @click="createOpen = false">Annuler</button>
            </div>
        </form>
    </div>

    {{-- Tableau --}}
    <div class="overflow-hidden rounded-2xl border border-black/[0.06] bg-white shadow-[0_1px_0_0_rgba(18,18,18,0.04)]">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left text-sm">
                <thead>
                    <tr class="border-b border-black/[0.06]">
                        <th class="px-6 py-4 font-mono-technical text-[10px] font-semibold uppercase tracking-[0.15em] text-[#121212]/40">Référence</th>
                        <th class="px-6 py-4 font-sans text-[10px] font-semibold uppercase tracking-[0.15em] text-[#121212]/40">Client</th>
                        <th class="px-6 py-4 font-sans text-[10px] font-semibold uppercase tracking-[0.15em] text-[#121212]/40">Montant</th>
                        <th class="px-6 py-4 font-sans text-[10px] font-semibold uppercase tracking-[0.15em] text-[#121212]/40">Date</th>
                        <th class="px-6 py-4 font-sans text-[10px] font-semibold uppercase tracking-[0.15em] text-[#121212]/40">Statut</th>
                        <th class="w-32 px-4 py-4"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($factures as $f)
                        <tr
                            class="group border-b border-black/[0.05] transition-colors hover:bg-stone-50/50"
                            x-show="rowVisible(@js($f['statut']), @js($f['client']), @js($f['ref']))"
                        >
                            <td class="whitespace-nowrap px-6 py-5 font-mono-technical text-xs text-[#D1BC6F]">{{ $f['ref'] }}</td>
                            <td class="px-6 py-5 font-sans text-[#121212]">{{ $f['client'] }}</td>
                            <td class="px-6 py-5 font-mono-technical tabular-nums text-[#121212]/80">{{ $f['montant'] }}</td>
                            <td class="px-6 py-5 font-sans text-[#121212]/45">{{ $f['date'] }}</td>
                            <td class="px-6 py-5">
                                @php $bd = $badgeDot[$f['statut']]; @endphp
                                <span class="inline-flex items-center gap-2 rounded-full border {{ $bd['border'] }} bg-white px-3 py-1.5 text-[10px] font-semibold uppercase tracking-wide {{ $bd['text'] }}">
                                    <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $bd['dot'] }}"></span>
                                    {{ $f['label'] }}
                                </span>
                            </td>
                            <td class="px-4 py-5 text-right">
                                <div class="flex justify-end gap-0.5 opacity-0 transition-opacity duration-200 group-hover:opacity-100">
                                    <button type="button" class="rounded-lg p-2 text-[#121212]/40 transition hover:bg-[#F9F9F7] hover:text-[#121212]" title="PDF">
                                        <i data-lucide="file-down" class="h-4 w-4"></i>
                                    </button>
                                    <button type="button" class="rounded-lg p-2 text-[#121212]/40 transition hover:bg-[#F9F9F7] hover:text-[#121212]" title="Relance">
                                        <i data-lucide="mail" class="h-4 w-4"></i>
                                    </button>
                                    <button type="button" class="rounded-lg p-2 text-[#121212]/40 transition hover:bg-[#F9F9F7] hover:text-emerald-600" title="Valider">
                                        <i data-lucide="check-circle" class="h-4 w-4"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function financeHub() {
    return {
        createOpen: false,
        q: '',
        filter: 'tous',
        rowVisible(statut, client, ref) {
            const needle = (this.q || '').trim().toLowerCase();
            const okQ = !needle || client.toLowerCase().includes(needle) || ref.toLowerCase().includes(needle);
            const okF = this.filter === 'tous' || this.filter === statut;
            return okQ && okF;
        }
    };
}
</script>
@endpush

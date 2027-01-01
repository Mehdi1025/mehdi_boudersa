<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', "Command Center — DREAM'S HOUSE SERVICES")</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
    <style>
        .font-instrument { font-family: 'Instrument Serif', Georgia, 'Times New Roman', serif; }
        .font-mono-technical { font-family: ui-monospace, 'SF Mono', Menlo, Monaco, Consolas, monospace; }
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
    </style>
    @stack('styles')
</head>
<body
    class="min-h-screen bg-[#FFFFFF] text-[#121212] antialiased"
    x-data="{ sidebarOpen: false }"
    x-init="$watch('sidebarOpen', v => { document.body.classList.toggle('overflow-hidden', v && window.innerWidth < 1024); })"
    @resize.window="if (window.innerWidth >= 1024) sidebarOpen = false"
>
    <header class="sticky top-0 z-30 flex h-14 shrink-0 items-center justify-between border-b border-black/[0.06] bg-[#FFFFFF]/90 px-4 backdrop-blur-md lg:hidden">
        <button
            type="button"
            class="inline-flex h-10 w-10 items-center justify-center rounded-2xl text-[#121212]/60 transition hover:bg-[#F9F9F7] hover:text-[#121212]"
            @click="sidebarOpen = true"
            aria-label="Ouvrir le menu"
        >
            <i data-lucide="menu" class="h-5 w-5"></i>
        </button>
        <span class="font-instrument text-lg tracking-tight text-[#121212]">Command Center</span>
        <a href="{{ route('home') }}" class="rounded-full px-3 py-1 text-xs font-medium text-[#121212]/50 transition hover:text-[#D1BC6F]">Site</a>
    </header>

    <div
        x-show="sidebarOpen"
        x-transition.opacity.duration.300ms
        class="fixed inset-0 z-40 bg-[#121212]/15 backdrop-blur-[2px] lg:hidden"
        @click="sidebarOpen = false"
        x-cloak
    ></div>

    {{-- Sidebar flottante (glass) — décollée des bords --}}
    <aside
        class="fixed left-4 top-4 z-50 flex h-[calc(100vh-2rem)] w-[min(280px,calc(100vw-2rem))] flex-col overflow-hidden rounded-3xl border border-white/70 bg-white/65 shadow-[0_8px_40px_-12px_rgba(18,18,18,0.12),0_2px_12px_-4px_rgba(18,18,18,0.06)] backdrop-blur-xl transition-transform duration-500 ease-out lg:left-6 lg:top-6 lg:h-[calc(100vh-3rem)]"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-[calc(100%+2rem)] lg:translate-x-0'"
    >
            <div class="flex items-center justify-between gap-2 border-b border-black/[0.06] px-5 py-5">
                <a href="{{ route('admin.dashboard') }}" class="group min-w-0" @click="sidebarOpen = false">
                    <span class="block truncate font-instrument text-xl tracking-tight text-[#121212]">Artisan</span>
                    <span class="mt-0.5 block text-[10px] font-medium uppercase tracking-[0.28em] text-[#121212]/40 transition group-hover:text-[#D1BC6F]">Command Center</span>
                </a>
                <button type="button" class="rounded-2xl p-2 text-[#121212]/40 transition hover:bg-white/50 hover:text-[#121212] lg:hidden" @click="sidebarOpen = false" aria-label="Fermer">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <nav class="flex min-h-0 flex-1 flex-col gap-1 overflow-y-auto px-3 py-5">
                @php
                    $nav = [
                        ['route' => 'admin.dashboard', 'label' => 'Daily Pulse', 'icon' => 'activity'],
                        ['route' => 'admin.pipeline', 'label' => 'Pipeline', 'icon' => 'git-branch'],
                        ['route' => 'admin.portfolio', 'label' => 'Portfolio', 'icon' => 'images'],
                        ['route' => 'admin.factures', 'label' => 'Factures', 'icon' => 'file-text'],
                        ['route' => 'admin.planning', 'label' => 'Planning', 'icon' => 'calendar'],
                        ['route' => null, 'href' => route('admin.dashboard').'#smart-pipeline', 'label' => 'Clients', 'icon' => 'users'],
                    ];
                @endphp
                @foreach ($nav as $item)
                    @php
                        $active = isset($item['route']) && $item['route'] ? request()->routeIs($item['route']) : false;
                        $href = $item['href'] ?? route($item['route']);
                    @endphp
                    <a
                        href="{{ $href }}"
                        class="group relative flex items-center gap-3 rounded-2xl py-2.5 pl-4 pr-3 text-sm font-medium transition-all duration-300 {{ $active ? 'bg-[#F9F9F7] text-[#121212] shadow-sm' : 'text-[#121212]/45 hover:bg-[#F9F9F7]/80 hover:text-[#121212]' }}"
                        @click="sidebarOpen = false"
                    >
                        @if ($active)
                            <span class="absolute left-1.5 top-1/2 h-7 w-[3px] -translate-y-1/2 rounded-full bg-[#D1BC6F]" aria-hidden="true"></span>
                        @endif
                        <i data-lucide="{{ $item['icon'] }}" class="h-[18px] w-[18px] shrink-0 {{ $active ? 'text-[#D1BC6F]' : 'text-[#121212]/35 group-hover:text-[#121212]/55' }}"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-black/[0.06] p-4">
                <div class="flex items-center gap-3 rounded-2xl border border-black/[0.05] bg-white/50 p-3 shadow-sm">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#F9F9F7] shadow-inner ring-1 ring-black/[0.04]">
                        <span class="font-instrument text-sm text-[#D1BC6F]">MB</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-sans text-sm font-semibold text-[#121212]">Mehdi Boudersa</p>
                        <p class="truncate font-sans text-[11px] text-[#121212]/45">Artisan — Haut-Rhin</p>
                    </div>
                    <a href="{{ route('home') }}" class="shrink-0 rounded-xl p-2 text-[#121212]/35 transition hover:bg-white hover:text-[#D1BC6F]" title="Site public">
                        <i data-lucide="external-link" class="h-4 w-4"></i>
                    </a>
                </div>
            </div>
    </aside>

    {{-- Contenu : fondu d'entrée + marge pour sidebar flottante --}}
    <main class="min-h-[calc(100vh-3.5rem)] w-full overflow-y-auto lg:min-h-screen lg:pl-[328px]">
        <div
            x-data="{ show: false }"
            x-init="$nextTick(() => { show = true })"
            x-show="show"
            x-transition:enter="transition ease-out duration-500"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="min-h-full"
        >
            @yield('admin_content')
        </div>
    </main>

    <style>[x-cloak]{display:none!important}</style>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });
    </script>
    @stack('scripts')
</body>
</html>

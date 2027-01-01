<div class="fixed bottom-0 left-0 right-0 z-40 border-t border-stone-200/90 bg-white/95 p-3 shadow-[0_-8px_30px_rgba(0,0,0,0.08)] backdrop-blur-md sm:hidden">
    <div class="mx-auto flex max-w-lg gap-2">
        <a href="tel:{{ config('dhs.phone_e164') }}"
           class="flex flex-1 items-center justify-center gap-2 rounded-sm border border-stone-200 bg-white py-3 text-xs font-bold uppercase tracking-wider text-stone-900">
            <svg class="h-4 w-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            Appeler
        </a>
        <a href="{{ route('contact') }}"
           class="flex flex-1 items-center justify-center rounded-sm bg-stone-900 py-3 text-xs font-bold uppercase tracking-wider text-white">
            Devis gratuit
        </a>
    </div>
</div>
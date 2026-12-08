@php
    $storiesUrl = $storiesUrl ?? route('stories.index');
@endphp

{{-- BARRA STORIE --}}
<div data-stories-strip
    class="relative z-20 flex shrink-0 items-center gap-4 overflow-x-auto border-b border-white/[0.06] bg-[#0f0f0f]/95 px-4 py-3 backdrop-blur-xl"
    data-stories-url="{{ $storiesUrl }}" style="scrollbar-width:none; -ms-overflow-style:none;">
    <div data-stories-list class="flex items-center gap-5">
        @auth
            <a href="{{ route('stories.create') }}" data-story-create
                class="group flex w-16 shrink-0 flex-col items-center gap-1.5" aria-label="Crea una storia">
                <span
                    class="rounded-full p-[2px] transition group-hover:scale-105"
                    style="background: linear-gradient(135deg, var(--accent), #d946ef, #fbbf24);">
                    <span
                        class="flex h-14 w-14 items-center justify-center rounded-full bg-[#1a1a1a] ring-2 ring-[#0f0f0f] text-white transition group-hover:bg-[#232323]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24">
                            <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                <path d="M12 5v14M5 12h14" />
                            </g>
                        </svg>
                    </span>
                </span>
                <span class="w-full truncate text-center text-[10px] font-medium text-zinc-300">Crea</span>
            </a>
        @endauth
        <div data-stories-loading class="flex items-center gap-2 text-xs text-zinc-500">
            <svg class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>
            <span>{{ __('stories.loading') }}</span>
        </div>
    </div>
    <style>[data-stories-strip]::-webkit-scrollbar { display: none; }</style>
</div>

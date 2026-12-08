@php
    $moreMenuPosition = $moreMenuPosition ?? 'absolute right-6 bottom-40 z-[90]';
    $shareUrl = $shareUrl ?? route('reels.show', $video);
@endphp

<div id="more-menu-{{ $video->id }}" data-more-menu-floating
    class="{{ $moreMenuPosition }} hidden w-64 rounded-2xl border border-white/[0.08] bg-[#1a1a1a]/95 p-1.5 text-[13px] text-zinc-200 shadow-2xl backdrop-blur-xl">
    <button type="button" data-more-action="floating-player"
        class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left transition-colors hover:bg-white/[0.06] hover:text-white">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
            stroke-width="1.5" viewBox="0 0 24 24">
            <path d="M21 11V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8" />
            <rect x="14" y="13" width="7" height="5" rx="1" />
        </svg>
        <span>Floating player</span>
    </button>
    <button type="button" data-more-action="copy-link" data-share-url="{{ $shareUrl }}"
        data-share-endpoint="{{ route('videos.share', $video) }}"
        data-share-count-target="[data-share-count='{{ $video->id }}']"
        class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left transition-colors hover:bg-white/[0.06] hover:text-white">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
            stroke-width="1.5" viewBox="0 0 24 24">
            <path d="M13.828 10.172a4 4 0 0 0-5.656 0l-4 4a4 4 0 1 0 5.656 5.656l1.102-1.101" />
            <path d="M10.172 13.828a4 4 0 0 0 5.656 0l4-4a4 4 0 1 0-5.656-5.656l-1.1 1.1" />
        </svg>
        <span>Copia link</span>
    </button>

    <div class="relative">
        <button type="button" data-more-submenu="quality-menu-{{ $video->id }}"
            class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left transition-colors hover:bg-white/[0.06] hover:text-white">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M4 6h10M18 6h2M4 12h4M12 12h8M4 18h13M19 18h1" />
                <circle cx="16" cy="6" r="2" />
                <circle cx="10" cy="12" r="2" />
                <circle cx="17" cy="18" r="2" />
            </svg>
            <span class="flex-1">Qualità</span>
            <svg class="h-3.5 w-3.5 text-zinc-500 transition-transform" data-submenu-chevron fill="none"
                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                viewBox="0 0 24 24">
                <path d="m6 9 6 6 6-6" />
            </svg>
        </button>
        <div id="quality-menu-{{ $video->id }}" data-submenu class="hidden space-y-0.5 px-2 pb-2">
            <button type="button" data-quality-option="auto"
                class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-zinc-300 transition-colors hover:bg-white/[0.06] hover:text-white">
                <span>Automatica</span>
                <svg class="h-3.5 w-3.5 text-(--accent)" fill="none" stroke="currentColor" stroke-width="2.2"
                    viewBox="0 0 24 24" data-option-check hidden>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </button>
            <button type="button" data-quality-option="720"
                class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-zinc-300 transition-colors hover:bg-white/[0.06] hover:text-white">
                <span>720p</span>
                <svg class="h-3.5 w-3.5 text-(--accent)" fill="none" stroke="currentColor" stroke-width="2.2"
                    viewBox="0 0 24 24" data-option-check hidden>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </button>
            <button type="button" data-quality-option="480"
                class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-zinc-300 transition-colors hover:bg-white/[0.06] hover:text-white">
                <span>480p</span>
                <svg class="h-3.5 w-3.5 text-(--accent)" fill="none" stroke="currentColor" stroke-width="2.2"
                    viewBox="0 0 24 24" data-option-check hidden>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </button>
            <button type="button" data-quality-option="360"
                class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-zinc-300 transition-colors hover:bg-white/[0.06] hover:text-white">
                <span>360p</span>
                <svg class="h-3.5 w-3.5 text-(--accent)" fill="none" stroke="currentColor" stroke-width="2.2"
                    viewBox="0 0 24 24" data-option-check hidden>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </button>
        </div>
    </div>

    <div class="relative">
        <button type="button" data-more-submenu="speed-menu-{{ $video->id }}"
            class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left transition-colors hover:bg-white/[0.06] hover:text-white">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                stroke-width="1.5" viewBox="0 0 24 24">
                <path d="m13 5 7 7-7 7M5 5l7 7-7 7" />
            </svg>
            <span class="flex-1">Velocità</span>
            <span class="text-[11px] font-semibold text-zinc-500" data-speed-current>1x</span>
            <svg class="h-3.5 w-3.5 text-zinc-500 transition-transform" data-submenu-chevron fill="none"
                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                viewBox="0 0 24 24">
                <path d="m6 9 6 6 6-6" />
            </svg>
        </button>
        <div id="speed-menu-{{ $video->id }}" data-submenu class="hidden space-y-0.5 px-2 pb-2">
            @foreach ([0.5, 0.75, 1, 1.25, 1.5, 2] as $spd)
                <button type="button" data-speed-option="{{ $spd }}"
                    class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-zinc-300 transition-colors hover:bg-white/[0.06] hover:text-white">
                    <span>{{ $spd }}x</span>
                    <svg class="h-3.5 w-3.5 text-(--accent)" fill="none" stroke="currentColor" stroke-width="2.2"
                        viewBox="0 0 24 24" data-option-check hidden>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </button>
            @endforeach
        </div>
    </div>

    <div class="my-1 border-t border-white/[0.06]"></div>

    @auth
        @if (!auth()->user()->is($video->user))
            <button type="button" data-more-action="report"
                class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-zinc-200 transition-colors hover:bg-red-500/10 hover:text-red-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="1.5" viewBox="0 0 24 24">
                    <path d="M5 21V4" />
                    <path d="M5 4c3.5-1.5 6 1.5 9.5 0S19 5.5 19 5.5v9c-2.5-1.2-5.5-2-8.5-.5S6 13.5 5 13.5" />
                </svg>
                <span>Segnala</span>
            </button>
            <button type="button" data-more-action="hide-type"
                class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-zinc-200 transition-colors hover:bg-white/[0.06] hover:text-white">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" d="M8 12h8" />
                </svg>
                <span>{{ __("common.hide_this_type") }}</span>
            </button>
        @endif
    @endauth
    <button type="button" data-more-action="not-interested"
        class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-zinc-200 transition-colors hover:bg-white/[0.06] hover:text-white">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
            stroke-width="1.5" viewBox="0 0 24 24">
            <path d="M3 3l18 18" />
            <path d="M10.5 5.2A9.8 9.8 0 0 1 12 5c4.97 0 9 4 10 7a13.7 13.7 0 0 1-3.34 4.05M14.13 14.14A3 3 0 1 1 9.9 9.9" />
            <path d="M6.6 6.6A13.3 13.3 0 0 0 2 12c1 3 5.03 7 10 7a9.8 9.8 0 0 0 4-.82" />
        </svg>
        <span>Non mi interessa</span>
    </button>
</div>

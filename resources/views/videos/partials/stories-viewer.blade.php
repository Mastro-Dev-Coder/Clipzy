{{-- VISUALIZZATORE STORIE (globale) --}}
<div data-stories-viewer role="dialog" aria-modal="true" aria-label="Storie"
    class="fixed inset-0 z-[150] hidden flex-col bg-black/70 backdrop-blur-md"
    data-stories-url="{{ route('stories.index') }}">

    {{-- Header --}}
    <div class="relative z-20 flex items-center gap-3 px-4 pt-4 pb-2">
        <span data-story-creator-avatar
            class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full text-xs font-bold text-white"
            style="background: linear-gradient(135deg, #22d3ee, #f43f5e);"></span>
        <div class="min-w-0 flex-1 leading-tight">
            <p data-story-creator-name class="truncate text-sm font-bold text-white"></p>
            <p data-story-time class="text-[11px] text-zinc-400"></p>
        </div>
        <button type="button" data-story-close aria-label="Chiudi storie"
            class="flex h-8 w-8 items-center justify-center rounded-full bg-white/[0.08] text-white/80 transition hover:bg-white/[0.15] hover:text-white">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z" opacity=".5" />
                <path d="m14.5 9.5-5 5M9.5 9.5l5 5" />
            </svg>
        </button>
    </div>

    {{-- Progress --}}
    <div data-story-segments class="relative z-20 flex gap-1.5 px-4"></div>

    {{-- Media --}}
    <div data-story-media
        class="relative z-10 flex min-h-0 flex-1 items-center justify-center px-4 py-2">
        <video data-story-video class="hidden max-h-full max-w-full rounded-xl object-contain" playsinline preload="auto"
            controlslist="nodownload noplaybackrate" disablepictureinpicture></video>
        <audio data-story-audio class="hidden" preload="none" loop></audio>
        <div data-story-frame
            class="relative hidden h-full max-h-full w-full max-w-[46vh] overflow-hidden rounded-[20px] bg-black"
            style="aspect-ratio: 9 / 16;">
            <img data-story-image src="" alt="" class="hidden h-full w-full object-cover">
            <div data-story-canvas-bg class="absolute inset-0"></div>
            <div data-story-overlay class="pointer-events-none absolute inset-0 z-10"></div>
            <div data-story-effect class="pointer-events-none absolute inset-0 z-20"></div>
        </div>
        <button type="button" data-story-prev aria-label="Storia precedente"
            class="absolute left-2 top-1/2 z-30 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/10 bg-black/45 text-white/85 shadow-lg shadow-black/40 backdrop-blur-md transition duration-200 hover:scale-105 hover:bg-white/15 hover:text-white active:scale-95">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M4 12h16" opacity=".5" />
                <path d="m10 6-6 6 6 6" />
            </svg>
        </button>
        <button type="button" data-story-next aria-label="Storia successiva"
            class="absolute right-2 top-1/2 z-30 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/10 bg-black/45 text-white/85 shadow-lg shadow-black/40 backdrop-blur-md transition duration-200 hover:scale-105 hover:bg-white/15 hover:text-white active:scale-95">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M20 12H4" opacity=".5" />
                <path d="m14 6 6 6-6 6" />
            </svg>
        </button>
    </div>

    {{-- Rispondi: dock centrato sotto la storia, largo quanto la storia --}}
    <div data-story-reply-bar class="relative z-20 mx-auto w-full max-w-[46vh] px-3 pb-3">
        <div class="flex flex-col gap-1.5 rounded-2xl border border-white/10 bg-black/45 p-2 shadow-xl shadow-black/40 backdrop-blur-md">
            {{-- Quick emoji, come nei commenti (sempre visibili) --}}
            <div data-story-reply-emoji class="flex items-center justify-center gap-1"></div>

            {{-- Stato invio risposta --}}
            <div data-story-reply-status
                class="hidden items-center justify-center gap-1.5 py-0.5 text-[11px] font-bold text-white/90">
                <svg data-story-reply-status-spinner class="h-3.5 w-3.5 animate-spin" fill="none"
                    viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <svg data-story-reply-status-check class="hidden h-4 w-4" fill="none" stroke="currentColor"
                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M5 13l4 4L19 7"></path>
                </svg>
                <span data-story-reply-status-text>Invio risposta...</span>
            </div>

            {{-- Barra risposta --}}
            <div class="flex items-center gap-1">
                <button type="button" data-story-reply-emoji-btn aria-label="Emoji"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-white/85 transition hover:bg-white/10 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M8.5 14.5a5 5 0 0 0 7 0" opacity=".6" />
                        <path d="M9 9.5h.01M15 9.5h.01" stroke-width="2.4" />
                    </svg>
                </button>
                <input type="text" data-story-reply-input maxlength="500" autocomplete="off"
                    placeholder="{{ __("stories.reply_story_ph") }}"
                    class="h-9 min-w-0 flex-1 bg-transparent px-1 text-sm text-white placeholder:text-zinc-400 focus:outline-none disabled:opacity-50" />
                <button type="button" data-story-reply-gif-btn aria-label="GIF e sticker"
                    class="flex h-9 shrink-0 items-center justify-center rounded-full bg-white/[0.08] px-2.5 text-[10px] font-bold text-white/85 transition hover:bg-white/15 disabled:opacity-50">
                    GIF
                </button>
                <button type="button" data-story-reply-send aria-label="Invia risposta"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-white transition hover:opacity-85 active:scale-90 disabled:opacity-50"
                    style="background: var(--accent);">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.75 3.75 21 12 3.75 20.25 6 12z"/></svg>
                </button>
            </div>

            {{-- Picker emoji --}}
            <div data-story-reply-emoji-picker class="hidden overflow-hidden rounded-xl border border-white/10 bg-[#1a1a1a]/95 backdrop-blur-xl"
                style="height: 240px;"></div>

            {{-- GIF / Stickers --}}
            <div data-story-reply-gif-panel class="hidden rounded-xl border border-white/10 bg-[#1a1a1a]/95 p-2.5 backdrop-blur-xl">
                <div class="mb-2 flex gap-2">
                    <input type="text" data-story-reply-gif-search placeholder="{{ __("stories.gif_sticker_ph") }}"
                        class="flex-1 rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-xs text-white placeholder:text-zinc-500 focus:border-(--accent)/40 focus:outline-none">
                    <button type="button" data-story-reply-gif-search-btn
                        class="rounded-lg bg-white/10 px-3 py-1.5 text-xs text-zinc-400 transition-colors hover:bg-white/20">{{ __('common.search') }}</button>
                </div>
                <div class="mb-2 flex gap-1 rounded-lg bg-white/5 p-1">
                    <button type="button" data-reply-media-tab="gif"
                        class="flex-1 rounded-md py-1.5 text-[10px] font-bold uppercase tracking-wider text-white transition-colors">GIF</button>
                    <button type="button" data-reply-media-tab="sticker"
                        class="flex-1 rounded-md py-1.5 text-[10px] font-bold uppercase tracking-wider text-zinc-400 transition-colors">Stickers</button>
                </div>
                <div data-story-reply-gif-results class="grid max-h-44 grid-cols-4 gap-2 overflow-y-auto custom-scrollbar"></div>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="relative z-20 flex items-center justify-between gap-3 px-5 pb-6 pt-1">
        <div class="flex min-w-0 items-center gap-2.5 text-white">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/[0.08]">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" style="color: var(--accent);">
                    <path d="M9 18.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" fill="currentColor"
                        stroke="none" opacity=".5" />
                    <path d="M9 18.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" />
                    <path d="M21 15.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" fill="currentColor"
                        stroke="none" opacity=".5" />
                    <path d="M21 15.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" />
                    <path stroke-linecap="round" d="M9 18.5V8l12-2v9.5" opacity=".5" />
                </svg>
            </span>
            <span class="truncate text-sm font-medium" data-story-sound-title></span>
        </div>
        <div class="flex shrink-0 items-center gap-1.5">
            <button type="button" data-story-like aria-label="Mi piace"
                class="flex h-10 items-center gap-1.5 rounded-full bg-white/[0.08] px-3 text-white transition hover:bg-white/[0.15]">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path
                        d="M12 5.5C7.5.826 2 4.275 2 9.138s4.02 7.454 6.962 9.774C10 19.729 11 20.5 12 20.5"
                        opacity=".5" />
                    <path
                        d="M12 5.5C16.5.826 22 4.275 22 9.138s-4.02 7.454-6.962 9.774C14 19.729 13 20.5 12 20.5" />
                </svg>
                <span data-story-like-count class="text-[13px] font-semibold tabular-nums"></span>
            </button>
            <button type="button" data-story-toggle aria-label="Play/Pausa"
                class="flex h-10 w-10 items-center justify-center rounded-full bg-white/[0.08] text-white transition hover:bg-white/[0.15]">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7"
                    stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"
                    data-story-icon-playing>
                    <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3h1A2.5 2.5 0 0 1 10 5.5v13A2.5 2.5 0 0 1 7.5 21h-1A2.5 2.5 0 0 1 4 18.5v-13Z"
                        fill="currentColor" opacity=".85" stroke="none" />
                    <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3h1A2.5 2.5 0 0 1 10 5.5v13A2.5 2.5 0 0 1 7.5 21h-1A2.5 2.5 0 0 1 4 18.5v-13Z" />
                    <path d="M14 5.5A2.5 2.5 0 0 1 16.5 3h1A2.5 2.5 0 0 1 20 5.5v13a2.5 2.5 0 0 1-2.5 2.5h-1a2.5 2.5 0 0 1-2.5-2.5v-13Z"
                        fill="currentColor" opacity=".85" stroke="none" />
                    <path d="M14 5.5A2.5 2.5 0 0 1 16.5 3h1A2.5 2.5 0 0 1 20 5.5v13a2.5 2.5 0 0 1-2.5 2.5h-1a2.5 2.5 0 0 1-2.5-2.5v-13Z" />
                </svg>
                <svg class="hidden h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7"
                    stroke-linejoin="round" viewBox="0 0 24 24" data-story-icon-paused>
                    <path d="M5 4.87c0-1.078 1.16-1.744 2.09-1.199l13.19 7.63c.92.533.92 1.866 0 2.398L7.09 21.329C6.16 21.874 5 21.208 5 20.13V4.87Z"
                        fill="currentColor" opacity=".85" stroke="none" />
                    <path d="M5 4.87c0-1.078 1.16-1.744 2.09-1.199l13.19 7.63c.92.533.92 1.866 0 2.398L7.09 21.329C6.16 21.874 5 21.208 5 20.13V4.87Z" />
                </svg>
            </button>
            <button type="button" data-story-mute aria-label="Attiva/disattiva audio"
                class="flex h-10 w-10 items-center justify-center rounded-full bg-white/[0.08] text-white transition hover:bg-white/[0.15]">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" data-mute-off>
                    <path d="M2 10v4a2 2 0 0 0 2 2h2l4.5 4.1a1 1 0 0 0 1.7-.73V4.63a1 1 0 0 0-1.7-.73L6 8H4a2 2 0 0 0-2 2Z"
                        fill="currentColor" opacity=".4" stroke="none" />
                    <path d="M2 10v4a2 2 0 0 0 2 2h2l4.5 4.1a1 1 0 0 0 1.7-.73V4.63a1 1 0 0 0-1.7-.73L6 8H4a2 2 0 0 0-2 2Z" />
                    <path d="M16 8.5a5.66 5.66 0 0 1 0 7" opacity=".5" />
                    <path d="M18.5 6a9.4 9.4 0 0 1 0 12" opacity=".5" />
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" class="hidden" data-mute-on>
                    <path d="M2 10v4a2 2 0 0 0 2 2h2l4.5 4.1a1 1 0 0 0 1.7-.73V4.63a1 1 0 0 0-1.7-.73L6 8H4a2 2 0 0 0-2 2Z"
                        fill="currentColor" opacity=".4" stroke="none" />
                    <path d="M2 10v4a2 2 0 0 0 2 2h2l4.5 4.1a1 1 0 0 0 1.7-.73V4.63a1 1 0 0 0-1.7-.73L6 8H4a2 2 0 0 0-2 2Z" />
                    <path stroke-linecap="round" d="m16 9.5 5 5m0-5-5 5" />
                </svg>
            </button>
        </div>
    </div>
</div>

<style>
    @keyframes story-avatar-pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.55; }
    }

    @keyframes story-viewer-in {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    [data-stories-viewer] {
        animation: story-viewer-in 300ms ease-out;
    }

    .story-media-exit {
        animation: story-media-exit 150ms ease-in forwards;
    }

    .story-media-enter {
        animation: story-media-enter 480ms cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    @keyframes story-media-exit {
        from { opacity: 1; }
        to { opacity: 0; transform: scale(0.99); }
    }

    @keyframes story-media-enter {
        from {
            opacity: 0;
            transform: translateX(calc(3% * var(--story-slide-dir, 1))) scale(0.98);
        }
        to {
            opacity: 1;
            transform: translateX(0) scale(1);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        [data-stories-viewer],
        .story-media-exit,
        .story-media-enter {
            animation: none;
        }
    }
</style>

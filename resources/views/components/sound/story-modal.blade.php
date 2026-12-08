@props([
    'sounds' => null,
    'viralSounds' => null,
    'trendingSounds' => [],
    'savedSounds' => null,
    'savedSoundIds' => [],
    'recentSounds' => null,
])

<div data-story-sound-modal
    class="fixed inset-0 z-[180] hidden items-center justify-center bg-black/85 p-4 backdrop-blur-sm"
    data-saved-sound-ids="{{ json_encode($savedSoundIds) }}"
    data-search-url="{{ route('sounds.search') }}"
    data-tracks-url="{{ route('music.tracks') }}">

    <div class="relative flex max-h-[86vh] w-full max-w-md flex-col overflow-hidden rounded-2xl border border-white/10 bg-[#111113] shadow-2xl shadow-black/60">
        {{-- HEADER --}}
        <div class="flex items-center justify-between border-b border-white/[0.06] px-4 py-3">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-(--accent)/15">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                        stroke-linejoin="round" class="text-(--accent)">
                        <path d="M9 18.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" fill="currentColor" stroke="none" opacity=".5" />
                        <path d="M9 18.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" />
                        <path d="M21 15.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" fill="currentColor" stroke="none" opacity=".5" />
                        <path d="M21 15.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" />
                        <path stroke-linecap="round" d="M9 18.5V8l12-2v9.5" opacity=".5" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-sm font-bold text-white">Musica della storia</p>
                    <p class="truncate text-[10px] text-zinc-500">Aggiungi una canzone come nei reel</p>
                </div>
            </div>
            <button type="button" data-story-sound-close aria-label="Chiudi musica"
                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/[0.06] text-zinc-300 transition hover:bg-white/[0.12] hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                        <path d="m6 6 12 12M18 6 6 18" />
                    </g>
                </svg>
            </button>
        </div>

        {{-- CONTENT --}}
        <div class="min-h-0 flex-1 overflow-y-auto custom-scrollbar p-3">
            <x-sound.selector :sounds="$sounds" :viralSounds="$viralSounds" :trendingSounds="$trendingSounds"
                :savedSounds="$savedSounds" :savedSoundIds="$savedSoundIds" :recentSounds="$recentSounds"
                title="{{ __("stories.add_song") }}" subtitle="{{ __("stories.choose_music") }}" />
        </div>

        {{-- FOOTER --}}
        <div class="flex items-center justify-end gap-2 border-t border-white/[0.06] px-4 py-2.5">
            <button type="button" data-story-sound-clear
                class="rounded-lg bg-white/[0.06] px-3.5 py-2 text-xs font-semibold text-zinc-300 transition hover:bg-white/[0.12] hover:text-white">Nessuna
                musica</button>
            <button type="button" data-story-sound-close
                class="rounded-lg bg-(--accent) px-4 py-2 text-xs font-semibold text-(--accent-foreground) transition hover:opacity-90">Fatto</button>
        </div>
    </div>

    <audio id="sound-preview-player" preload="none" class="hidden"></audio>
</div>

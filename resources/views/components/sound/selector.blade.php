@props([
    'sounds' => null,
    'viralSounds' => null,
    'trendingSounds' => [],
    'savedSounds' => null,
    'savedSoundIds' => [],
    'recentSounds' => null,
    'title' => 'Suono del reel',
    'subtitle' => "Scegli l'audio del tuo contenuto",
    'badgeLabel' => 'Original sound',
])

<aside id="sound-sidebar"
    class="rounded-2xl border border-white/[0.08] bg-[#1c1c1c] p-4 overflow-hidden">
    {{-- HEADER --}}
    <div class="mb-4 flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-(--accent)/15">
                <svg viewBox="0 0 24 24" class="h-4 w-4 text-(--accent)" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <path d="M9 18V5l12-2v13" />
                    <circle cx="6" cy="18" r="3" />
                    <circle cx="18" cy="16" r="3" />
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-white">{{ $title }}</p>
                <p class="truncate text-[10px] text-zinc-500">{{ $subtitle }}</p>
            </div>
        </div>
        <span id="sound-selected-badge"
            class="shrink-0 rounded-full border border-(--accent)/40 bg-(--accent)/10 px-2.5 py-1 text-[10px] font-semibold text-(--accent)">{{ $badgeLabel }}</span>
    </div>

    <input type="hidden" name="sound_id" id="sound-id-input" value="{{ old('sound_id') }}">
    <input type="hidden" name="sound_title" id="sound-title-input" value="{{ old('sound_title') }}">

    {{-- TAB (3 schede) --}}
    <div class="relative mb-3">
        <button type="button" id="sound-tab-scroll-left"
            class="sound-tab-arrow absolute left-0 top-1/2 z-10 -translate-y-1/2 flex items-center justify-center rounded-full bg-white/[0.06] text-zinc-400 shadow-sm transition-all hover:bg-white/[0.1] hover:text-white"
            style="width:24px;height:24px;">
            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M15 18l-6-6 6-6" />
            </svg>
        </button>
        <div class="flex gap-1 overflow-x-auto scrollbar-none scroll-smooth px-6" id="sound-tab-scroll">
            <x-sound.tab-button target="for-you" active>
                <svg viewBox="0 0 24 24" class="-mt-0.5 inline h-3.5 w-3.5" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2z" />
                    <path d="M9 18V5l12-2v13" />
                    <circle cx="6" cy="18" r="3" />
                    <circle cx="18" cy="16" r="3" />
                </svg>
                Per te
            </x-sound.tab-button>
            <x-sound.tab-button target="saved">
                <svg viewBox="0 0 24 24" class="-mt-0.5 inline h-3.5 w-3.5" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <path
                        d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                </svg>
                Preferiti
            </x-sound.tab-button>
            <x-sound.tab-button target="recent">
                <svg viewBox="0 0 24 24" class="-mt-0.5 inline h-3.5 w-3.5" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <circle cx="12" cy="12" r="10" />
                    <polyline points="12 6 12 12 16 14" />
                </svg>
                Usati di recente
            </x-sound.tab-button>
        </div>
        <button type="button" id="sound-tab-scroll-right"
            class="sound-tab-arrow absolute right-0 top-1/2 z-10 -translate-y-1/2 flex items-center justify-center rounded-full bg-white/[0.06] text-zinc-400 shadow-sm transition-all hover:bg-white/[0.1] hover:text-white"
            style="width:24px;height:24px;">
            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M9 18l6-6-6-6" />
            </svg>
        </button>
    </div>

    {{-- RICERCA (sotto le 3 schede) --}}
    <div class="relative mb-3">
        <svg viewBox="0 0 24 24"
            class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-500"
            fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8" />
            <line x1="21" y1="21" x2="16.65" y2="16.65" />
        </svg>
        <input type="text" id="sound-search" placeholder="{{ __("common.sounds_search_ph") }}"
            class="w-full rounded-xl border border-white/[0.08] bg-white/[0.04] py-2.5 pl-9 pr-3 text-sm text-white placeholder:text-zinc-500 focus:border-(--accent)/40 focus:outline-none">
    </div>

    <div id="search-section" class="hidden">
        <p
            class="mb-2 flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-zinc-500">
            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 text-(--accent)" fill="none" stroke="currentColor"
                stroke-width="2">
                <circle cx="11" cy="11" r="8" />
                <line x1="21" y1="21" x2="16.65" y2="16.65" />
            </svg>
            Risultati
        </p>
        <div id="search-sounds"
            class="max-h-60 space-y-1 overflow-y-auto scrollbar-none cursor-grab select-none"></div>
    </div>

    <div id="sound-tab-panels">
        {{-- PER TE --}}
        <div id="sound-tab-for-you" class="space-y-3">
            <div class="rounded-xl border border-white/[0.08] bg-white/[0.03] p-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-(--accent)/15">
                        <svg viewBox="0 0 24 24" class="h-5 w-5 text-(--accent)" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M9 18V5l12-2v13" />
                            <circle cx="6" cy="18" r="3" />
                            <circle cx="18" cy="16" r="3" />
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-white">Original sound</p>
                        <p class="mt-0.5 text-xs text-zinc-500">{{ __('sounds.autogen_hint') }}</p>
                    </div>
                </div>
            </div>
            <button type="button" id="sound-use-original"
                class="w-full rounded-xl border border-(--accent)/30 bg-(--accent)/10 px-4 py-2.5 text-sm font-semibold text-(--accent) transition-colors hover:bg-(--accent)/20">Usa
                originale</button>
            <p
                class="flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-zinc-500">
                <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 text-(--accent)" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <polygon points="23,7 16,12 23,17" />
                    <line x1="1" y1="6" x2="1" y2="18" />
                    <line x1="7" y1="5" x2="7" y2="19" />
                    <line x1="13" y1="5" x2="13" y2="19" />
                </svg>
                Suggeriti per te
            </p>
            <x-sound.panel scrollName="for-you">
                @forelse ($trendingSounds as $track)
                    <x-sound.item type="track" :track="$track"
                        iconBg="bg-(--accent)/15" iconColor="text-(--accent)" />
                @empty
                    @foreach ($viralSounds as $sound)
                        <x-sound.item type="db" :sound="$sound" :savedIds="$savedSoundIds"
                            iconBg="bg-(--accent)/15" iconColor="text-(--accent)" />
                    @endforeach
                @endforelse
            </x-sound.panel>
        </div>

        {{-- PREFERITI --}}
        <div id="sound-tab-saved" class="hidden">
            <x-sound.panel scrollName="saved">
                @forelse ($savedSounds as $sound)
                    <x-sound.item type="db" :sound="$sound" :savedIds="$savedSoundIds"
                        iconBg="bg-(--accent)/15" iconColor="text-(--accent)" />
                @empty
                    <div class="flex flex-col items-center gap-2 py-6 text-center">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/[0.04]">
                            <svg viewBox="0 0 24 24" class="h-6 w-6 text-zinc-600" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <path
                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                            </svg>
                        </span>
                        <p class="text-xs text-zinc-500">{{ __('sounds.saved_none') }}</p>
                        <p class="text-[10px] text-zinc-600">{{ __('sounds.saved_hint') }}</p>
                    </div>
                @endforelse
            </x-sound.panel>
        </div>

        {{-- USATI DI RECENTE --}}
        <div id="sound-tab-recent" class="hidden">
            <x-sound.panel scrollName="recent">
                @forelse ($recentSounds as $sound)
                    <x-sound.item type="db" :sound="$sound" :savedIds="$savedSoundIds"
                        iconBg="bg-(--accent)/15" iconColor="text-(--accent)" />
                @empty
                    <div class="flex flex-col items-center gap-2 py-6 text-center">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/[0.04]">
                            <svg viewBox="0 0 24 24" class="h-6 w-6 text-zinc-600" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                        </span>
                        <p class="text-xs text-zinc-500">{{ __('sounds.recent_none') }}</p>
                        <p class="text-[10px] text-zinc-600">{{ __('sounds.recent_hint') }}</p>
                    </div>
                @endforelse
            </x-sound.panel>
        </div>
    </div>

    <x-sound.player-bar />
</aside>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tabScroll = document.getElementById('sound-tab-scroll');
        const leftArrow = document.getElementById('sound-tab-scroll-left');
        const rightArrow = document.getElementById('sound-tab-scroll-right');
        if (!tabScroll || !leftArrow || !rightArrow) return;

        const updateTabArrows = () => {
            const atLeft = tabScroll.scrollLeft <= 4;
            const atRight = tabScroll.scrollLeft + tabScroll.clientWidth >= tabScroll.scrollWidth - 4;
            leftArrow.classList.toggle('hidden', atLeft);
            rightArrow.classList.toggle('hidden', atRight);
        };

        tabScroll.addEventListener('scroll', updateTabArrows);
        updateTabArrows();

        leftArrow.addEventListener('click', () => {
            tabScroll.scrollBy({ left: -200, behavior: 'smooth' });
        });
        rightArrow.addEventListener('click', () => {
            tabScroll.scrollBy({ left: 200, behavior: 'smooth' });
        });

        // === PANEL SCROLL ARROWS ===
        document.querySelectorAll('.sound-scroll-container').forEach(container => {
            const key = container.dataset.scroll;
            const parent = container.closest('.relative');
            if (!parent) return;
            const upBtn = parent.querySelector('.sound-scroll-up[data-scroll="' + key + '"]');
            const downBtn = parent.querySelector('.sound-scroll-down[data-scroll="' + key + '"]');
            if (!upBtn || !downBtn) return;
            const updatePanelArrows = () => {
                const atTop = container.scrollTop <= 4;
                const atBottom = container.scrollTop + container.clientHeight >= container.scrollHeight - 4;
                upBtn.classList.toggle('hidden', atTop);
                downBtn.classList.toggle('hidden', atBottom);
            };
            container.addEventListener('scroll', updatePanelArrows);
            updatePanelArrows();
            upBtn.addEventListener('click', () => {
                const h = container.querySelector('.sound-item')?.offsetHeight || 56;
                container.scrollBy({ top: -h * 3, behavior: 'smooth' });
            });
            downBtn.addEventListener('click', () => {
                const h = container.querySelector('.sound-item')?.offsetHeight || 56;
                container.scrollBy({ top: h * 3, behavior: 'smooth' });
            });

            // === DRAG TO SCROLL ===
            let isDragging = false;
            let startY = 0;
            let startScroll = 0;
            container.addEventListener('mousedown', (e) => {
                if (e.button !== 0) return;
                isDragging = true;
                startY = e.clientY;
                startScroll = container.scrollTop;
                container.classList.add('cursor-grabbing');
                container.classList.remove('cursor-grab');
            });
            document.addEventListener('mousemove', (e) => {
                if (!isDragging) return;
                const delta = e.clientY - startY;
                container.scrollTop = startScroll - delta;
            });
            document.addEventListener('mouseup', () => {
                if (!isDragging) return;
                isDragging = false;
                container.classList.remove('cursor-grabbing');
            });
        });
    });
</script>

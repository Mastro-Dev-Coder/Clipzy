<div id="sound-player-bar"
    class="mt-3 hidden rounded-xl border border-white/[0.08] bg-white/[0.04] p-3 backdrop-blur">
    <div class="flex items-center gap-3">
        <button type="button" id="player-play-btn"
            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-(--accent)/15 text-(--accent) transition-colors hover:bg-(--accent)/20">
            <svg viewBox="0 0 24 24" class="ml-0.5 h-4 w-4" fill="currentColor">
                <polygon points="5,3 19,12 5,21" />
            </svg>
        </button>
        <div class="min-w-0 flex-1">
            <span id="player-title" class="block truncate text-sm font-semibold text-white">Title</span>
            <span id="player-creator" class="block truncate text-[11px] text-zinc-500">Artist</span>
        </div>
        <button type="button" id="player-close-btn"
            class="shrink-0 rounded-full p-1.5 text-zinc-500 transition-colors hover:bg-white/[0.08] hover:text-zinc-300">
            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>
    <div class="mt-2.5 h-1 w-full overflow-hidden rounded-full bg-white/[0.08]">
        <div id="player-progress" class="h-full w-0 rounded-full bg-(--accent) transition-[width] duration-200"></div>
    </div>
    <div class="mt-1 flex justify-between text-[10px] font-medium text-zinc-500">
        <span id="player-current">0:00</span>
        <span id="player-duration">0:30</span>
    </div>
</div>

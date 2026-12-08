@props([
    'scrollName' => 'default',
    'maxHeight' => 'max-h-60',
])

<div class="relative group">
    <button type="button"
        class="sound-scroll-up absolute -top-1 right-0 z-10 flex h-5 w-5 items-center justify-center rounded-full bg-white/[0.06] text-zinc-400 transition-all hover:bg-white/[0.1] hover:text-white"
        data-scroll="{{ $scrollName }}" data-dir="up">
        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5">
            <polyline points="18,15 12,9 6,15" />
        </svg>
    </button>
    <div class="sound-scroll-container space-y-1 overflow-y-auto scrollbar-none cursor-grab select-none {{ $maxHeight }}"
        data-scroll="{{ $scrollName }}">
        {{ $slot }}
    </div>
    <button type="button"
        class="sound-scroll-down absolute bottom-0 right-0 z-10 flex h-5 w-5 items-center justify-center rounded-full bg-white/[0.06] text-zinc-400 transition-all hover:bg-white/[0.1] hover:text-white"
        data-scroll="{{ $scrollName }}" data-dir="down">
        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5">
            <polyline points="6,9 12,15 18,9" />
        </svg>
    </button>
</div>

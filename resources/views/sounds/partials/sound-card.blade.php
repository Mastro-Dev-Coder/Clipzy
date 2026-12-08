<a href="{{ route('sounds.show', $sound) }}"
    class="group block rounded-2xl border border-zinc-200/60 bg-white/80 dark:border-zinc-700/20 dark:bg-zinc-900/15 p-5 backdrop-blur-xl transition-all duration-300 hover:-translate-y-0.5 hover:border-zinc-300/60 dark:hover:border-zinc-600/30 hover:shadow-lg hover:shadow-rose-500/10">
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0 flex-1">
            <p class="truncate text-base font-semibold text-zinc-800 dark:text-zinc-100">{{ $sound->title }}</p>
            <p class="mt-0.5 truncate text-sm text-zinc-500">{{ $sound->creator_name ?: 'Original creator' }}</p>
        </div>
        <span
            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-zinc-200/60 bg-white/80 text-zinc-500 dark:border-zinc-600/30 dark:bg-zinc-800/40 dark:text-zinc-400 backdrop-blur-sm">
            <x-icon.solar name="music-note-2" class="h-4.5 w-4.5" />
        </span>
    </div>

    <div class="mt-4 flex items-center gap-2">
        <span
            class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200/60 bg-white/80 px-3 py-1.5 text-xs font-medium text-zinc-700 dark:border-zinc-600/30 dark:bg-zinc-800/40 dark:text-zinc-300 backdrop-blur-sm">
            <x-icon.solar name="play-circle" class="h-3.5 w-3.5 text-(--accent)" />
            {{ number_format($sound->uses_count) }} uses
        </span>
        @if ($sound->audio_url)
            <span
                class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200/60 bg-white/80 px-3 py-1.5 text-xs font-medium text-cyan-600 dark:border-zinc-600/30 dark:bg-zinc-800/40 dark:text-(--accent) backdrop-blur-sm">
                <x-icon.solar name="check-circle" class="h-3.5 w-3.5" />
                Audio
            </span>
        @endif
    </div>
</a>

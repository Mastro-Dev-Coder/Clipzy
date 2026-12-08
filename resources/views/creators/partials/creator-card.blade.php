<a href="{{ route('profile.show', $creator) }}" class="group block rounded-2xl border border-zinc-200/60 bg-white/80 dark:border-zinc-700/20 dark:bg-zinc-900/15 p-5 backdrop-blur-xl transition-all duration-300 hover:-translate-y-0.5 hover:border-zinc-300/60 dark:hover:border-zinc-600/30 hover:shadow-lg hover:shadow-sky-500/5">
    <div class="flex items-start gap-4">
        <span data-story-avatar="{{ $creator->id }}" class="relative flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-sky-400 to-violet-500 text-sm font-bold text-white shadow-lg shadow-sky-500/20 overflow-hidden">
            @if ($creator->avatar_url)
                <img src="{{ $creator->avatar_url }}" alt="{{ $creator->username }}" class="h-full w-full object-cover">
            @else
                {{ $creator->initials() }}
            @endif
        </span>
        <div class="min-w-0 flex-1">
            <p class="truncate text-base font-semibold text-zinc-800 dark:text-zinc-100">{{ '@' . $creator->username }}</p>
            <p class="mt-0.5 truncate text-sm text-zinc-500">{{ $creator->name }}</p>
        </div>
    </div>
    <div class="mt-4 flex items-center gap-2">
        <span class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200/60 bg-zinc-100 px-3 py-1.5 text-xs font-medium text-zinc-700 backdrop-blur-sm dark:border-zinc-600/30 dark:bg-zinc-800/40 dark:text-zinc-300">
            <x-icon.solar name="users-group-rounded" class="h-3.5 w-3.5 text-sky-400" />
            {{ number_format($creator->followers_count) }}
        </span>
        <span class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200/60 bg-zinc-100 px-3 py-1.5 text-xs font-medium text-zinc-700 backdrop-blur-sm dark:border-zinc-600/30 dark:bg-zinc-800/40 dark:text-zinc-300">
            <x-icon.solar name="video-frame" class="h-3.5 w-3.5 text-violet-400" />
            {{ number_format($creator->videos_count) }}
        </span>
    </div>
</a>
<a href="{{ route('videos.show', $video) }}"
    class="group overflow-hidden rounded-[26px] border border-zinc-200/60 bg-white/90 dark:border-white/10 dark:bg-[#171a1f]/92 shadow-[0_18px_45px_rgba(0,0,0,0.22)] backdrop-blur-2xl hover:border-white/20 transition">
    <div class="aspect-[9/16] overflow-hidden bg-black">
        @if ($video->thumbnail_path)
            <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        @else
            <div class="flex h-full items-center justify-center text-sm text-zinc-500">No thumb</div>
        @endif
    </div>
    <div class="space-y-3 p-4">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-2 flex-1 min-w-0">
                <div data-story-avatar="{{ $video->user->id }}" class="h-8 w-8 rounded-full overflow-hidden flex-shrink-0 border border-white/20">
                    @if ($video->user->avatar_url)
                        <img src="{{ $video->user->avatar_url }}" alt="{{ $video->user->username }}" class="h-full w-full object-cover">
                    @else
                        <div class="h-full w-full bg-gradient-to-br from-cyan-400 to-rose-500 flex items-center justify-center text-[9px] font-bold text-white">
                            {{ $video->user->initials() }}
                        </div>
                    @endif
                </div>
                <div class="min-w-0 flex-1">
                    <p class="line-clamp-1 text-sm font-medium text-white">{{ $video->title }}</p>
                    <p class="text-xs text-zinc-400">{{ '@' . $video->user->username }}</p>
                </div>
            </div>
            <span class="rounded-full border border-zinc-200 bg-zinc-100 px-2.5 py-1 text-[10px] uppercase tracking-[0.2em] text-zinc-500 dark:border-white/10 dark:bg-white/5 dark:text-zinc-400 flex-shrink-0">{{ $video->orientation }}</span>
        </div>
        <div class="flex items-center justify-between text-xs text-zinc-500 dark:text-zinc-400">
            <span class="inline-flex items-center gap-1">
                <x-icon.solar name="eye" class="h-3.5 w-3.5" />
                {{ number_format($video->views_count) }}
            </span>
            <span class="flex items-center gap-1" title="Like">
                <x-icon.solar name="heart" class="h-3.5 w-3.5" />
                {{ number_format($video->likes_count) }}
            </span>
        </div>
    </div>
</a>

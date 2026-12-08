<x-layout :title="'#' . $tag->name . ' · ' . config('app.name')">
    <section class="mx-auto max-w-[1360px]">
        <div class="mb-1 flex items-center justify-between px-1 py-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('hashtags.index') }}" class="flex h-8 w-8 items-center justify-center rounded-lg border border-zinc-200/50 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/50 text-zinc-500 dark:text-zinc-400 shadow-sm transition-colors hover:bg-zinc-100 dark:hover:bg-zinc-800/50">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" class="h-4 w-4 rotate-180"><path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-sky-500 to-violet-500 text-white shadow-lg shadow-sky-500/20">
                    <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" aria-hidden="true">
                        <path d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    </svg>
                </span>
                <div>
                    <h1 class="text-lg font-bold tracking-tight text-zinc-800 dark:text-zinc-100">#{{ $tag->name }}</h1>
                </div>
            </div>
        </div>

        <section class="rounded-2xl border border-zinc-200/50 dark:border-zinc-700/30 bg-white/95 dark:bg-zinc-900/20 p-4 backdrop-blur-xl shadow-sm">
            @if ($videos->count())
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5">
                    @foreach ($videos as $video)
                        <a href="{{ $video->is_reel ? route('reels.show', $video) : route('videos.show', $video) }}"
                           class="group relative aspect-[9/16] overflow-hidden rounded-xl bg-zinc-900">
                            <img src="{{ $video->thumbnail_url }}" alt="" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105" loading="lazy" />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                            <div class="absolute bottom-2 left-2 right-2">
                                <p class="text-xs font-semibold text-white truncate">{{ $video->title }}</p>
                                <p class="text-[10px] text-zinc-300 mt-0.5">{{ '@' . $video->user->username }}</p>
                            </div>
                            <div class="absolute right-2 top-2 flex items-center gap-1 rounded-full bg-black/50 px-2 py-0.5 text-[10px] text-white">
                                <svg viewBox="0 0 24 24" class="h-3 w-3" fill="currentColor"><path d="M12 21s-6.7-4.3-9.2-8A5.6 5.6 0 0 1 12 5a5.6 5.6 0 0 1 9.2 8c-2.5 3.7-9.2 8-9.2 8z" /></svg>
                                {{ number_format($video->likes_count) }}
                            </div>
                        </a>
                    @endforeach
                </div>
                <div class="mt-4">
                    {{ $videos->links() }}
                </div>
            @else
                <div class="py-12 text-center">
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('hashtags.none_videos') }}</p>
                </div>
            @endif
        </section>
    </section>
</x-layout>

<x-layouts.reel :title="'Video · ' . \App\Models\AppSetting::get('site_name')">
    <section class="space-y-6">
        <div class="rounded-xl border border-zinc-700/30 bg-zinc-900/40 p-5 shadow-sm backdrop-blur-xl">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-xl font-bold text-zinc-100">{{ __('common.video') }}</h1>
                </div>
                <div class="flex items-center gap-2">
                    @foreach (['all' => 'Tutti', 'vertical' => 'Verticali', 'horizontal' => 'Orizzontali'] as $key => $label)
                        <a href="{{ route('videos.index', array_merge(request()->only('q'), $key !== 'all' ? ['orientation' => $key] : [])) }}"
                            class="rounded-lg px-3 py-1.5 text-xs font-medium transition-colors {{ request('orientation', 'all') === $key ? 'bg-zinc-800/50 text-zinc-100' : 'text-zinc-500 dark:text-zinc-400 hover:bg-zinc-800/40' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>
            <div class="mt-4">
                <form class="relative max-w-sm">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __("videos.search_ph") }}"
                        class="w-full rounded-lg border border-zinc-600/30 bg-zinc-800/50 px-4 py-2 pl-9 text-sm text-zinc-200 placeholder:text-zinc-500 focus:border-zinc-400 focus:outline-none">
                    <x-icon.solar name="search"
                        class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-zinc-500 dark:text-zinc-400" />
                </form>
            </div>
        </div>

        @if ($videos->isEmpty())
            <div class="rounded-xl border border-zinc-700/30 bg-zinc-900/40 p-16 text-center backdrop-blur-xl">
                <p class="text-base font-semibold text-zinc-100">{{ __('videos.none_found') }}</p>
                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('videos.none_found_hint') }}</p>
            </div>
        @else
            <div class="grid gap-5 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4">
                @foreach ($videos as $video)
                    <a href="{{ route('videos.show', $video) }}"
                        class="group overflow-hidden rounded-xl border border-zinc-700/30 bg-zinc-900/50 backdrop-blur-xl shadow-sm transition-all duration-200 hover:shadow-md">
                        <div class="relative aspect-[9/16] overflow-hidden bg-zinc-800/50">
                            @if ($video->thumbnail_url)
                                <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                            @endif
                            <div
                                class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/50 to-transparent p-3 pt-8">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="inline-flex items-center gap-1 rounded-md bg-black/50 px-1.5 py-0.5 text-[11px] font-medium text-zinc-800 dark:text-white backdrop-blur-sm">
                                        <x-icon.solar name="play" class="h-3 w-3" />
                                        <x-icon.solar name="eye" class="inline h-3 w-3 -mt-0.5" />
                                        {{ number_format($video->views_count) }}
                                    </span>
                                    <span
                                        class="inline-flex items-center gap-1 rounded-md bg-black/50 px-1.5 py-0.5 text-[11px] font-medium text-zinc-800 dark:text-white backdrop-blur-sm">
                                        <x-icon.solar name="heart" class="h-3 w-3" />
                                        {{ number_format($video->likes_count) }}
                                    </span>
                                </div>
                            </div>
                            @if ($video->is_reel)
                                <span
                                    class="absolute left-2 top-2 rounded-md bg-zinc-900/60 px-1.5 py-0.5 text-[10px] font-bold text-zinc-100 backdrop-blur-sm">REEL</span>
                            @endif
                        </div>
                        <div class="p-3">
                            <div class="flex items-start gap-2.5">
                                <div data-story-avatar="{{ $video->user->id }}"
                                    class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-teal-400 to-orange-500 text-[9px] font-bold text-zinc-800 dark:text-white shadow-sm">
                                    {{ $video->user->initials() }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="line-clamp-1 text-sm font-medium text-zinc-100">{{ $video->title }}</p>
                                    <p class="mt-0.5 text-xs text-zinc-500 dark:text-zinc-400">
                                        {{ '@' . $video->user->username }}</p>
                                </div>
                            </div>
                            <p class="mt-2 text-[11px] text-zinc-500">
                                {{ optional($video->published_at)->diffForHumans() }}</p>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($videos->hasPages())
                <div class="rounded-xl border border-zinc-700/30 bg-zinc-900/40 p-4 backdrop-blur-xl">
                    {{ $videos->links() }}
                </div>
            @endif
        @endif
    </section>
</x-layouts.reel>

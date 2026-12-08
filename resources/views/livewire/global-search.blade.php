<div class="relative">
    <div
        class="flex items-center rounded-full border border-(--input-border) bg-(--input-bg) px-4 py-2 focus-within:border-(--text-muted)/60 focus-within:bg-(--bg-hover-strong) transition-all">
        <svg class="h-5 w-5 text-zinc-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <input type="text" wire:model.live.debounce-300ms="query" placeholder="Cerca video, creator, suoni..."
            class="w-full bg-transparent px-2 text-sm placeholder:text-zinc-500 focus:outline-none text-zinc-900 dark:text-white">
        @if ($query)
            <button wire:click="$set('query', '')" type="button"
                class="shrink-0 rounded-full px-1.5 text-zinc-500 transition hover:text-zinc-900 dark:hover:text-white">Ã—</button>
        @endif
    </div>

    @if ($query && count(array_filter($results)))
        <div
            class="absolute left-0 right-0 top-full z-50 mt-2 overflow-hidden rounded-2xl border border-zinc-200/80 bg-white shadow-2xl backdrop-blur-xl dark:border-white/10 dark:bg-[#161619]/95">
            <div class="flex border-b border-zinc-200/70 dark:border-white/[0.08]">
                @foreach (['videos' => 'Video', 'creators' => 'Creator', 'sounds' => 'Suoni'] as $tab => $label)
                    @if (count($results[$tab] ?? []) > 0)
                        <button wire:click="$set('activeTab', '{{ $tab }}')"
                            class="flex-1 px-4 py-3 text-sm font-semibold transition-colors {{ $activeTab === $tab ? 'border-b-2 border-(--accent) text-zinc-900 dark:text-white' : 'text-zinc-500 hover:text-zinc-900 dark:hover:text-zinc-200' }}">
                            {{ $label }}
                        </button>
                    @endif
                @endforeach
            </div>

            <div class="max-h-[70vh] overflow-y-auto custom-scrollbar">
                @if ($activeTab === 'videos' && count($results['videos'] ?? []) > 0)
                    <div class="space-y-1 p-2">
                        @foreach ($results['videos'] as $video)
                            <a href="{{ route('videos.show', $video) }}"
                                class="flex gap-3 rounded-xl p-2 transition hover:bg-zinc-100 dark:hover:bg-white/5">
                                <img src="{{ $video->thumbnail_url }}" alt=""
                                    class="h-12 w-12 shrink-0 rounded-lg object-cover">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-zinc-900 dark:text-white">{{ $video->title }}</p>
                                    <p class="truncate text-xs text-zinc-500">{{ $video->user->username }} ·
                                        {{ number_format($video->views_count) }} {{ __('search.views') }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @elseif ($activeTab === 'creators' && count($results['creators'] ?? []) > 0)
                    <div class="space-y-1 p-2">
                        @foreach ($results['creators'] as $creator)
                            <a href="{{ route('profile.show', $creator) }}"
                                class="flex gap-3 rounded-xl p-2 transition hover:bg-zinc-100 dark:hover:bg-white/5">
                                <div class="shrink-0" data-story-avatar="{{ $creator->id }}">
                                    @if ($creator->avatar_url)
                                        <img src="{{ $creator->avatar_url }}" alt=""
                                            class="h-10 w-10 rounded-full object-cover">
                                    @else
                                        <div
                                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-cyan-400 to-rose-500 text-xs font-bold text-white">
                                            {{ $creator->initials() }}</div>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-zinc-900 dark:text-white">{{ $creator->name }}</p>
                                    <p class="truncate text-xs text-zinc-500">@{{ $creator->username }} ·
                                        {{ number_format($creator->followers_count) }} follower</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @elseif ($activeTab === 'sounds' && count($results['sounds'] ?? []) > 0)
                    <div class="space-y-1 p-2">
                        @foreach ($results['sounds'] as $sound)
                            <a href="{{ route('sounds.show', $sound) }}"
                                class="flex gap-3 rounded-xl p-2 transition hover:bg-zinc-100 dark:hover:bg-white/5">
                                <div
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-purple-400 to-pink-500 text-white">
                                    <x-icon.solar name="music" class="h-5 w-5" />
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-zinc-900 dark:text-white">{{ $sound->title }}</p>
                                    <p class="truncate text-xs text-zinc-500">{{ number_format($sound->uses_count) }} utilizzi</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="p-4 text-center text-sm text-zinc-500">{{ __('search.none') }}</p>
                @endif
            </div>

            <a href="{{ route('explore.index', ['q' => $query]) }}"
                class="block border-t border-zinc-200/70 px-4 py-3 dark:border-white/[0.08] text-center text-xs font-semibold text-(--accent) transition hover:bg-zinc-100 dark:hover:bg-white/5">
                {{ __("common.results_for", ["q" => $query]) }}
            </a>
        </div>
    @endif
</div>

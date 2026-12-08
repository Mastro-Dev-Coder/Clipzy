<x-layout :title="'Discover · ' . \App\Models\AppSetting::get('site_name')">
    <section class="h-full overflow-y-auto custom-scrollbar">
        <div class="mx-auto max-w-[1400px] space-y-6 px-6 py-6">

            {{-- HERO: titolo + ricerca + categorie --}}
            <div
                class="relative overflow-hidden rounded-3xl border border-white/[0.08] bg-gradient-to-br from-[#1a1a1f]/95 via-[#141417]/95 to-[#101013]/95 p-6 backdrop-blur-xl sm:p-8">
                <div class="pointer-events-none absolute -right-24 -top-28 h-80 w-80 rounded-full opacity-30 blur-3xl"
                    style="background: radial-gradient(circle, var(--accent), transparent 65%);"></div>
                <div class="pointer-events-none absolute -bottom-32 -left-16 h-72 w-72 rounded-full opacity-20 blur-3xl"
                    style="background: radial-gradient(circle, var(--accent-2), transparent 65%);"></div>

                <div class="relative">
                    <div class="flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.2em] text-(--accent)">{{ __('explore.title') }}</p>
                            <h1 class="mt-1.5 text-3xl font-bold text-white">Discover</h1>
                            <p class="mt-1 text-sm text-zinc-400">{{ __('explore.subtitle') }}</p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-semibold text-zinc-300">
                                <x-icon.solar name="video-frame" class="h-3.5 w-3.5 text-(--accent)" />
                                {{ __("explore.count_videos", ["count" => number_format($videos->total())]) }}
                            </span>
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-semibold text-zinc-300">
                                <x-icon.solar name="music-note-2" class="h-3.5 w-3.5 text-(--accent)" />
                                {{ number_format($sounds->count()) }} suoni
                            </span>
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-semibold text-zinc-300">
                                <x-icon.solar name="users-group-rounded" class="h-3.5 w-3.5 text-(--accent)" />
                                {{ __("explore.count_creators", ["count" => number_format($users->count())]) }}
                            </span>
                        </div>
                    </div>

                    {{-- Ricerca --}}
                    <form method="GET" action="{{ route('explore.index') }}" class="mt-6 flex gap-3">
                        <input type="hidden" name="tab" value="{{ $tab }}">
                        <div class="relative flex-1">
                            <x-icon.solar name="search"
                                class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-zinc-500" />
                            <input type="text" name="q" value="{{ $q }}"
                                placeholder="{{ __('common.search_ph') }}"
                                class="w-full rounded-2xl border border-white/10 bg-white/5 py-3 pl-11 pr-4 text-sm text-white placeholder:text-zinc-500 transition focus:border-white/30 focus:bg-white/10 focus:outline-none">
                        </div>
                        <button type="submit"
                            class="inline-flex items-center gap-2 rounded-2xl px-5 py-3 text-sm font-semibold text-white transition active:scale-95"
                            style="background: var(--accent-grad); box-shadow: 0 8px 24px rgba(var(--accent-rgb), 0.35);">
                            <x-icon.solar name="search" class="h-4 w-4" />
                            <span>{{ __('common.search') }}</span>
                        </button>
                    </form>

                    {{-- Categorie --}}
                    <div class="mt-5 flex flex-wrap gap-2">
                        @foreach ([
            'trending' => ['label' => 'Trending', 'icon' => 'fire'],
            'recent' => ['label' => 'Recenti', 'icon' => 'clock-circle'],
            'creator' => ['label' => 'Creator', 'icon' => 'users-group-rounded'],
            'sounds' => ['label' => 'Suoni', 'icon' => 'music-note-2'],
            'reels' => ['label' => 'Reels', 'icon' => 'clapperboard-play'],
        ] as $key => $item)
                            <a href="{{ route('explore.index', ['tab' => $key, 'q' => $q]) }}"
                                class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-[13px] font-semibold transition-all duration-200 {{ $tab === $key ? 'text-white' : 'text-zinc-400 hover:bg-white/5 hover:text-white' }}"
                                style="{{ $tab === $key ? 'background: var(--accent-grad); box-shadow: 0 6px 20px rgba(var(--accent-rgb), 0.35);' : '' }}">
                                <x-icon.solar :name="$item['icon']" class="h-4 w-4" />
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- CONTENUTO + SIDEBAR --}}
            <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">

                <div class="min-w-0 space-y-4">
                    @if ($tab === 'creator')
                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @forelse ($users as $creator)
                                @include('creators.partials.creator-card', ['creator' => $creator])
                            @empty
                                <div
                                    class="col-span-full rounded-2xl border border-dashed border-white/10 bg-white/[0.03] p-10 text-center">
                                    <x-icon.solar name="users-group-rounded" class="mx-auto h-10 w-10 text-zinc-600" />
                                    <p class="mt-3 text-sm font-medium text-zinc-400">{{ __('explore.no_creators') }}</p>
                                </div>
                            @endforelse
                        </div>

                    @elseif ($tab === 'sounds')
                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @forelse ($sounds as $sound)
                                @include('sounds.partials.sound-card', ['sound' => $sound])
                            @empty
                                <div
                                    class="col-span-full rounded-2xl border border-dashed border-white/10 bg-white/[0.03] p-10 text-center">
                                    <x-icon.solar name="music-note-2" class="mx-auto h-10 w-10 text-zinc-600" />
                                    <p class="mt-3 text-sm font-medium text-zinc-400">{{ __('explore.no_sounds') }}</p>
                                </div>
                            @endforelse
                        </div>

                    @else
                        @if ($videos->isEmpty())
                            <div
                                class="rounded-2xl border border-dashed border-white/10 bg-white/[0.03] p-10 text-center">
                                <x-icon.solar name="search" class="mx-auto h-10 w-10 text-zinc-600" />
                                <p class="mt-3 text-sm font-medium text-zinc-400">{{ __('explore.no_results') }}</p>
                                <p class="mt-1 text-sm text-zinc-600">Prova con un altro termine o cambia categoria.</p>
                            </div>
                        @else
                            {{-- GRIGLIA MASONRY DI VIDEO/REELS --}}
                            <div class="columns-2 gap-4 md:columns-3 xl:columns-4">
                                @foreach ($videos as $video)
                                    <a href="{{ route('videos.show', $video) }}"
                                        class="group relative mb-4 block break-inside-avoid overflow-hidden rounded-[18px] bg-[#161616] ring-1 ring-white/10 transition-all duration-300 hover:ring-white/25">
                                        <div class="relative aspect-[9/16] overflow-hidden">
                                            @if ($video->thumbnail_path)
                                                <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}"
                                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.04]">
                                            @else
                                                <div
                                                    class="flex h-full items-center justify-center bg-gradient-to-br from-[#1e1e1e] to-[#111] text-zinc-600">
                                                    <x-icon.solar name="video-frame" class="h-8 w-8" />
                                                </div>
                                            @endif

                                            {{-- Overlay play all'hover --}}
                                            <div
                                                class="absolute inset-0 flex items-center justify-center bg-black/0 opacity-0 transition duration-300 group-hover:bg-black/30 group-hover:opacity-100">
                                                <span
                                                    class="flex h-12 w-12 scale-75 items-center justify-center rounded-full bg-white/20 text-white backdrop-blur-md transition duration-300 group-hover:scale-100">
                                                    <x-icon.solar name="play-solid" class="h-5 w-5" />
                                                </span>
                                            </div>

                                            {{-- Badge in alto --}}
                                            <div class="absolute left-3 top-3 flex items-center gap-1.5">
                                                @if ($video->is_reel)
                                                    <span
                                                        class="rounded-full bg-black/55 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-white backdrop-blur-md">Reel</span>
                                                @endif
                                                @if ($tab === 'trending' || $tab === 'recent')
                                                    <span
                                                        class="inline-flex items-center gap-1 rounded-full bg-(--accent)/85 px-2.5 py-1 text-[10px] font-semibold text-white shadow-lg">
                                                        <x-icon.solar name="eye" class="h-3 w-3" />
                                                        {{ number_format($video->views_count) }}
                                                    </span>
                                                @endif
                                            </div>

                                            {{-- Info in basso --}}
                                            <div
                                                class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/90 via-black/45 to-transparent p-3 pt-10">
                                                <div class="flex items-center gap-2">
                                                    <div data-story-avatar="{{ $video->user->id }}"
                                                        class="h-7 w-7 shrink-0 overflow-hidden rounded-full ring-2 ring-white/25">
                                                        @if ($video->user->avatar_url)
                                                            <img src="{{ $video->user->avatar_url }}" alt=""
                                                                class="h-full w-full object-cover">
                                                        @else
                                                            <div
                                                                class="flex h-full w-full items-center justify-center bg-gradient-to-br from-cyan-400 to-rose-500 text-[9px] font-bold text-white">
                                                                {{ $video->user->initials() }}</div>
                                                        @endif
                                                    </div>
                                                    <p class="truncate text-xs font-semibold text-white">
                                                        {{ '@' . $video->user->username }}</p>
                                                </div>
                                                <p class="mt-1 line-clamp-1 text-[12px] text-zinc-300">
                                                    {{ \Illuminate\Support\Str::limit($video->title, 44) }}</p>
                                                <div class="mt-1.5 flex items-center gap-3 text-[11px] font-medium text-zinc-200">
                                                    <span class="inline-flex items-center gap-1">
                                                        <x-icon.solar name="heart" class="h-3.5 w-3.5 text-(--accent)" />
                                                        {{ number_format($video->likes_count) }}
                                                    </span>
                                                    <span class="inline-flex items-center gap-1">
                                                        <x-icon.solar name="chat-round-dots" class="h-3.5 w-3.5" />
                                                        {{ number_format($video->comments_count) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>

                            @if ($videos->hasPages())
                                <div class="pt-3">{{ $videos->links() }}</div>
                            @endif
                        @endif
                    @endif
                </div>

                {{-- SIDEBAR --}}
                <aside class="space-y-4">
                    <div class="rounded-2xl border border-white/[0.08] bg-[#161619]/90 p-4 backdrop-blur-xl">
                        <div class="mb-2 flex items-center justify-between">
                            <p class="inline-flex items-center gap-2 text-sm font-semibold text-white">
                                <x-icon.solar name="live" class="h-4 w-4 text-rose-500" />
                                Live adesso
                            </p>
                            @if ($liveNow->isNotEmpty())
                                <a href="{{ route('live.index') }}"
                                    class="text-xs font-medium text-zinc-400 transition hover:text-white">{{ __('common.view_all') }}</a>
                            @endif
                        </div>
                        <div class="space-y-1">
                            @forelse ($liveNow as $live)
                                <a href="{{ route('live.show', $live) }}"
                                    class="group flex items-center gap-3 rounded-xl p-2 transition hover:bg-white/5">
                                    <div class="relative shrink-0">
                                        <div data-story-avatar="{{ $live->user->id }}"
                                            class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-rose-400 to-cyan-400 text-xs font-semibold text-white">
                                            {{ $live->user->initials() }}</div>
                                        <span class="absolute -bottom-0.5 -right-0.5 flex h-3 w-3">
                                            <span
                                                class="absolute inline-flex h-full w-full animate-ping rounded-full bg-rose-500 opacity-75"></span>
                                            <span class="relative inline-flex h-3 w-3 rounded-full bg-rose-500"></span>
                                        </span>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-white">
                                            {{ '@' . $live->user->username }}</p>
                                        <p class="text-xs text-zinc-500">
                                            {{ number_format($live->viewers_count ?? 0) }} spettatori</p>
                                    </div>
                                    <span
                                        class="shrink-0 rounded-full bg-rose-500 px-2.5 py-1 text-[10px] font-bold text-white shadow-lg shadow-rose-500/25">LIVE</span>
                                </a>
                            @empty
                                <p class="py-3 text-sm text-zinc-500">{{ __('explore.no_live') }}</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="rounded-2xl border border-white/[0.08] bg-[#161619]/90 p-4 backdrop-blur-xl">
                        <div class="mb-2 flex items-center justify-between">
                            <p class="inline-flex items-center gap-2 text-sm font-semibold text-white">
                                <x-icon.solar name="music-note-2" class="h-4 w-4 text-(--accent)" />
                                Suoni popolari
                            </p>
                            <a href="{{ route('sounds.index') }}"
                                class="text-xs font-medium text-zinc-400 transition hover:text-white">{{ __('common.view_all') }}</a>
                        </div>
                        <div class="space-y-1">
                            @forelse ($sounds->take(6) as $sound)
                                <a href="{{ route('sounds.show', $sound) }}"
                                    class="group flex items-center gap-3 rounded-xl p-2 transition hover:bg-white/5">
                                    <span
                                        class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-(--accent)/15 text-(--accent)">
                                        <x-icon.solar name="music" class="h-5 w-5" />
                                        <span
                                            class="absolute inset-0 flex items-center justify-center rounded-xl bg-black/40 opacity-0 transition group-hover:opacity-100">
                                            <x-icon.solar name="play-solid" class="h-4 w-4 text-white" />
                                        </span>
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-white">{{ $sound->title }}</p>
                                        <p class="truncate text-xs text-zinc-500">
                                            {{ $sound->creator_name ?: __('sounds.original_creator') }}</p>
                                    </div>
                                    <span
                                        class="shrink-0 rounded-full bg-white/5 px-2.5 py-1 text-[10px] font-semibold text-zinc-400">{{ number_format($sound->uses_count) }}</span>
                                </a>
                            @empty
                                <p class="py-3 text-sm text-zinc-500">{{ __('explore.no_sounds') }}</p>
                            @endforelse
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layout>

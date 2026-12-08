<x-layout :title="'LIVE · ' . \App\Models\AppSetting::get('site_name')">
    <section class="h-full overflow-y-auto custom-scrollbar px-6 py-6 space-y-6">

        @if ($activeLives->isNotEmpty())
            <section class="rounded-2xl border border-white/[0.08] bg-[#1a1a1a]/80 backdrop-blur-xl p-5">
                <div class="mb-4 flex items-center gap-2 px-1">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-rose-500"></span>
                    <h2 class="text-sm font-semibold text-white">In diretta ora</h2>
                    <span class="ml-auto rounded-full bg-rose-500/10 px-2 py-0.5 text-[11px] font-medium text-rose-400">{{ $activeLives->total() }} live</span>
                </div>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($activeLives as $live)
                        <a href="{{ route('live.show', $live) }}" class="group relative overflow-hidden rounded-xl border border-white/[0.08] bg-white/5 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-rose-500/10">
                            <div class="relative aspect-video overflow-hidden bg-zinc-800">
                                @if ($live->thumbnail_path)
                                    <img src="{{ $live->thumbnailUrl() }}" alt="{{ $live->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                @else
                                    <div class="flex h-full items-center justify-center bg-gradient-to-br from-rose-600/30 to-pink-600/30">
                                        <div class="flex items-center gap-2 text-rose-400">
                                            <span class="h-2 w-2 animate-pulse rounded-full bg-rose-500"></span>
                                            <span class="text-xs font-bold uppercase tracking-wider">{{ __('live.title') }}</span>
                                        </div>
                                    </div>
                                @endif
                                <div class="absolute left-2 top-2 flex items-center gap-1.5 rounded-full bg-rose-500 px-2 py-0.5 text-[10px] font-bold text-white shadow-lg">
                                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-white"></span>
                                    LIVE
                                </div>
                                <div class="absolute bottom-2 right-2 flex items-center gap-1 rounded-full bg-black/60 px-2 py-0.5 text-[11px] font-medium text-white backdrop-blur-sm">
                                    <x-icon.solar name="eye" class="h-3 w-3" />
                                    {{ number_format($live->viewers_count) }}
                                </div>
                            </div>
                            <div class="p-3">
                                <div class="flex items-start gap-2.5">
                                    <span data-story-avatar="{{ $live->user->id }}" class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-rose-400 to-pink-500 text-[9px] font-bold text-white shadow-sm">
                                        {{ $live->user->initials() }}
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="line-clamp-1 text-sm font-medium text-white">{{ $live->title ?: 'Senza titolo' }}</p>
                                        <p class="mt-0.5 text-xs text-zinc-400">{{ '@' . $live->user->username }}</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
                @if ($activeLives->hasPages())
                    <div class="mt-4 border-t border-white/10 pt-4">{{ $activeLives->links() }}</div>
                @endif
            </section>
        @else
            <section class="flex flex-col items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-6 py-20 text-center backdrop-blur-xl">
                <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-rose-500/10 text-rose-400">
                    <x-icon.solar name="live" class="h-8 w-8" />
                </span>
                <h3 class="mt-4 text-lg font-semibold text-white">{{ __('live.none_title') }}</h3>
                <p class="mt-1 max-w-sm text-sm text-zinc-500">{{ __('live.none_hint') }}</p>
                @auth
                    <a href="{{ route('live.create') }}" class="mt-4 inline-flex items-center gap-2 rounded-lg bg-rose-500 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-rose-600">
                        <x-icon.solar name="play" class="h-4 w-4" />
                        Inizia una live
                    </a>
                @endauth
            </section>
        @endif

        @if ($endedLives->isNotEmpty())
            <section class="rounded-2xl border border-white/[0.08] bg-[#1a1a1a]/80 backdrop-blur-xl p-5">
                <h2 class="mb-4 px-1 text-sm font-semibold text-zinc-400">{{ __('live.recent') }}</h2>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($endedLives as $live)
                        <a href="{{ route('live.show', $live) }}" class="group relative overflow-hidden rounded-xl border border-white/[0.08] bg-white/5 opacity-60 transition-all duration-200 hover:opacity-100">
                            <div class="relative aspect-video overflow-hidden bg-zinc-800">
                                @if ($live->thumbnail_path)
                                    <img src="{{ $live->thumbnailUrl() }}" alt="{{ $live->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                @else
                                    <div class="flex h-full items-center justify-center bg-gradient-to-br from-zinc-700/30 to-zinc-600/30">
                                        <x-icon.solar name="play" class="h-8 w-8 text-zinc-500" />
                                    </div>
                                @endif
                                <div class="absolute bottom-2 right-2 flex items-center gap-1 rounded-full bg-black/60 px-2 py-0.5 text-[10px] font-medium text-zinc-400 backdrop-blur-sm">
                                    <x-icon.solar name="clock-circle" class="h-3 w-3" />
                                    {{ $live->duration ? gmdate('H:i:s', $live->duration) : 'Terminata' }}
                                </div>
                            </div>
                            <div class="p-3">
                                <p class="line-clamp-1 text-sm font-medium text-white">{{ $live->title ?: 'Senza titolo' }}</p>
                                <p class="mt-0.5 text-xs text-zinc-400">{{ '@' . $live->user->username }} · {{ $live->viewers_count }} spettatori</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </section>
</x-layout>

<div class="space-y-6">
    <div class="flex items-center gap-3">
        <input type="text" wire:model.live.debounce-300ms="search" 
            placeholder="{{ __("live.search_ph") }}" 
            class="flex-1 rounded-lg border border-zinc-600/30 bg-zinc-800/50 px-4 py-2.5 text-sm text-zinc-200 placeholder:text-zinc-500 focus:border-zinc-400 focus:outline-none">
        <select wire:model.live="sortBy" class="rounded-lg border border-zinc-600/30 bg-zinc-800/50 px-3 py-2.5 text-sm text-zinc-700 dark:text-zinc-300 focus:outline-none">
            <option value="started_at">Piu recenti</option>
            <option value="viewers_count">Piu visti</option>
            <option value="likes_count">Piu apprezzati</option>
        </select>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse ($lives as $live)
            <a href="{{ route('live.show', $live) }}" class="group relative overflow-hidden rounded-xl border border-zinc-700/30 bg-zinc-900/50 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-rose-500/10">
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
                            <p class="line-clamp-1 text-sm font-medium text-zinc-800 dark:text-zinc-100">{{ $live->title ?: 'Senza titolo' }}</p>
                            <p class="mt-0.5 text-xs text-zinc-500 dark:text-zinc-400">{{ '@' . $live->user->username }}</p>
                        </div>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full flex flex-col items-center justify-center py-16 text-center">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-zinc-800/40 text-zinc-500">
                    <x-icon.solar name="live" class="h-7 w-7" />
                </span>
                <p class="mt-3 text-sm font-medium text-zinc-500 dark:text-zinc-400">{{ __('live.none_list') }}</p>
                <p class="text-xs text-zinc-500">{{ __('live.none_list_hint') }}</p>
            </div>
        @endforelse
    </div>

    @if ($lives->hasPages())
        <div class="border-t border-zinc-700/20 pt-4">{{ $lives->links() }}</div>
    @endif
</div>

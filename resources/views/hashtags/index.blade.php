<x-layout :title="'Hashtag · ' . config('app.name')">
    <section class="h-full overflow-y-auto custom-scrollbar px-6 py-6">
        <div class="mx-auto max-w-[1360px] space-y-6">
            <div class="mb-1 flex items-center justify-between px-1 py-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-sky-500 to-violet-500 text-white shadow-lg shadow-sky-500/20">
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" aria-hidden="true">
                            <path d="M12 3.75L13.88 8.12L18.25 10L13.88 11.88L12 16.25L10.12 11.88L5.75 10L10.12 8.12L12 3.75Z" class="stroke-current opacity-30" stroke-width="1.5" stroke-linejoin="round"></path>
                            <path d="M18.5 4.5L19 5.67L20.17 6.17L19 6.67L18.5 7.83L18 6.67L16.83 6.17L18 5.67L18.5 4.5Z" class="stroke-current" stroke-width="1.5" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                    <div>
                        <h1 class="text-lg font-bold tracking-tight text-white">{{ __('hashtags.title') }}</h1>
                    </div>
                </div>
            </div>

            <section class="rounded-2xl border border-white/[0.08] bg-[#1a1a1a]/80 backdrop-blur-xl p-5">
                @if ($tags->count())
                    <div class="flex flex-wrap gap-2">
                        @foreach ($tags as $tag)
                            <a href="{{ route('hashtags.show', $tag->slug) }}"
                               class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium text-zinc-300 transition-colors hover:bg-white/10 hover:text-white">
                                #{{ $tag->name }}
                                <span class="text-[10px] text-zinc-500">{{ number_format($tag->videos_count) }}</span>
                            </a>
                        @endforeach
                    </div>
                    <div class="mt-4">
                        {{ $tags->links() }}
                    </div>
                @else
                    <div class="py-12 text-center">
                        <svg class="mx-auto h-10 w-10 text-zinc-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" stroke-linecap="round" />
                        </svg>
                        <p class="mt-3 text-sm text-zinc-500">{{ __('hashtags.none') }}</p>
                        <p class="mt-1 text-xs text-zinc-600">{{ __('hashtags.hint') }}</p>
                    </div>
                @endif
            </section>
        </div>
    </section>
</x-layout>

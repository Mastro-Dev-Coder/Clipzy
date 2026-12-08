<div class="flex items-start gap-2.5">
    <a href="{{ route('profile.show', $comment->user) }}"
       class="relative h-8 w-8 shrink-0 overflow-hidden rounded-full bg-gradient-to-br from-rose-400 to-cyan-400">
        @if ($comment->user->avatar_path)
            <img src="{{ asset('storage/' . $comment->user->avatar_path) }}"
                 alt="{{ $comment->user->username }}"
                 class="h-full w-full rounded-full object-cover">
        @else
            <span class="flex h-full w-full items-center justify-center text-[9px] font-bold text-white">
                {{ $comment->user->initials() }}
            </span>
        @endif
    </a>
    <div class="min-w-0 flex-1">
        <div class="flex items-center justify-between gap-1">
            <div class="flex items-center gap-2 min-w-0">
                <a href="{{ route('profile.show', $comment->user) }}"
                   class="truncate text-xs font-semibold text-zinc-100 hover:underline dark:text-zinc-200">
                    {{ $comment->user->username }}
                </a>
                <span class="shrink-0 text-[10px] text-zinc-500">{{ $comment->created_at->diffForHumans() }}</span>
            </div>
            <div class="flex items-center gap-0.5 shrink-0">
                <form method="POST" action="{{ route('comments.like', $comment) }}" data-async-form
                      data-count-target="[data-comment-like-count='{{ $comment->video_id }}-{{ $comment->id }}']">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center gap-0.5 rounded-lg px-1.5 py-1 transition-all hover:scale-110 {{ $comment->is_liked ?? false ? 'text-rose-400' : 'text-zinc-500 hover:text-pink-400' }}"
                        data-comment-like-button>
                        <svg class="h-3 w-3" fill="{{ $comment->is_liked ?? false ? 'currentColor' : 'none' }}"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                        <span data-comment-like-count="{{ $comment->video_id }}-{{ $comment->id }}"
                              class="text-[10px] font-semibold">{{ number_format($comment->likes_count) }}</span>
                    </button>
                </form>
                <div class="relative" data-comment-menu>
                    <button type="button" data-comment-menu-btn
                        class="inline-flex items-center justify-center rounded-lg px-1 py-1 text-zinc-500 hover:text-zinc-300 hover:bg-white/10 transition-colors">
                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="5" r="1.5"/>
                            <circle cx="12" cy="12" r="1.5"/>
                            <circle cx="12" cy="19" r="1.5"/>
                        </svg>
                    </button>
                    <div data-comment-menu-dropdown
                        class="absolute right-0 top-full z-50 mt-1 min-w-[140px] rounded-lg bg-zinc-800 py-1 shadow-xl ring-1 ring-white/10 hidden">
                        @auth
                            @if (auth()->id() === $comment->user_id)
                                <form method="POST" action="{{ route('comments.destroy', $comment) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="w-full px-3 py-1.5 text-left text-[11px] text-zinc-300 hover:bg-white/10 hover:text-red-400 transition-colors">{{ __('common.delete') }}</button>
                                </form>
                            @else
                                <button type="button"
                                    class="w-full px-3 py-1.5 text-left text-[11px] text-zinc-300 hover:bg-white/10 transition-colors">Segnala</button>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
        @if ($comment->body && $comment->type !== 'sticker')
            <p class="mt-1 text-[11px] leading-4 text-zinc-400">{{ $comment->body }}</p>
        @endif
        @if (in_array($comment->type, ['gif', 'sticker']) && $comment->gif_url)
            <div class="mt-1.5">
                <img src="{{ $comment->gif_url }}" alt="" class="max-w-[140px] rounded-lg" loading="lazy">
            </div>
        @elseif ($comment->type === 'sticker')
            <div class="mt-1.5 text-3xl leading-none">{{ $comment->body }}</div>
        @elseif ($comment->body)
            <p class="mt-1 text-[11px] leading-4 text-zinc-400">{{ $comment->body }}</p>
        @endif
        <div class="mt-1.5 flex items-center gap-3">
            @auth
                <button type="button"
                    class="inline-flex items-center gap-1 text-[10px] font-medium text-zinc-500 hover:text-sky-400 transition-colors"
                    data-reply-toggle="reply-{{ $comment->id }}">
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                    </svg>
                    {{ __("videos.reply_btn") }}
                </button>
            @endauth
        </div>
        @if ($comment->replies->isNotEmpty())
            <div class="mt-2 space-y-2 border-l border-white/[0.08] dark:border-zinc-700/30 pl-3" data-comment-replies="{{ $comment->id }}">
                @foreach ($comment->replies as $reply)
                    @include('videos.partials.comment-row', ['comment' => $reply])
                @endforeach
            </div>
        @endif
        @auth
            <form method="POST" action="{{ route('comments.store', $comment->video) }}" data-async-form
                  data-comment-list-target="[data-comment-replies='{{ $comment->id }}']"
                  class="mt-2 hidden items-end gap-2 rounded-lg bg-white/[0.04] p-2"
                  data-reply-form="reply-{{ $comment->id }}">
                @csrf
                <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                <textarea name="body" rows="1" data-comment-input
                    class="min-h-[28px] flex-1 resize-none rounded-md bg-transparent px-2 py-1 text-xs text-zinc-200 placeholder:text-zinc-500 focus:outline-none"
                    placeholder="{{ __("videos.reply_user_ph", ["user" => $comment->user->username]) }}"></textarea>
                <button type="submit"
                    class="rounded-md bg-sky-600/80 px-2 py-1 text-[11px] font-semibold text-white backdrop-blur hover:bg-sky-600 transition-colors">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                </button>
            </form>
        @endauth
        <div class="hidden" data-comment-replies="{{ $comment->id }}"></div>
    </div>
</div>
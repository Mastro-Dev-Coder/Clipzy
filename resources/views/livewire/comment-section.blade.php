<div class="flex h-full flex-col">
    <div data-comment-list="{{ $video->id }}"
        class="flex-1 min-h-0 overflow-y-auto custom-scrollbar space-y-4 px-4 py-3"
        wire:poll.7s.visible="syncTick">
        @forelse ($comments as $comment)
            <div wire:key="comment-{{ $comment->id }}" class="animate-comment-in rounded-xl">
                <div class="flex items-start gap-3">
                    <a href="{{ route('profile.show', $comment->user) }}" class="shrink-0">
                        <div data-story-avatar="{{ $comment->user->id }}" class="h-8 w-8 overflow-hidden rounded-full bg-zinc-800">
                            @if ($comment->user->avatar_path)
                                <img src="{{ asset('storage/' . $comment->user->avatar_path) }}"
                                     alt="{{ $comment->user->username }}"
                                     class="h-full w-full object-cover">
                            @else
                                <span class="flex h-full w-full items-center justify-center text-[10px] font-bold text-white bg-gradient-to-br from-rose-500 to-cyan-500">
                                    {{ $comment->user->initials() }}
                                </span>
                            @endif
                        </div>
                    </a>

                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('profile.show', $comment->user) }}"
                               class="text-[13px] font-bold text-zinc-900 dark:text-white hover:underline">
                                {{ $comment->user->username }}
                            </a>
                            @if ($comment->video->user_id === $comment->user_id)
                                <span class="inline-flex items-center rounded bg-(--accent) px-1.5 py-0.5 text-[9px] font-bold text-white leading-none">{{ __("comments.author") }}</span>
                            @endif
                            <span class="text-[11px] text-zinc-500">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>

                        @if ($editingId === $comment->id)
                            <form wire:submit.prevent="updateComment({{ $comment->id }})"
                                class="relative mt-2 rounded-xl border border-(--border-medium) bg-(--bg-card) p-2.5">
                                @include('videos.partials.comment-toolbar', ['typePrefix' => 'edit'])
                                <input type="hidden" wire:model="editBody" data-comment-input-sync>
                                <div
                                    class="mt-1.5 flex items-center gap-2 rounded-full bg-(--input-bg) border border-(--input-border) px-3.5 py-1.5 focus-within:border-(--border-strong) transition">
                                    <div class="flex-1 min-w-0">
                                        <div data-comment-input data-placeholder="{{ __("comments.edit_comment") }}" contenteditable="true" wire:ignore
                                            role="textbox" aria-multiline="true"
                                            class="empty max-h-[72px] overflow-y-auto text-[13px] text-zinc-900 dark:text-white outline-none custom-scrollbar">{{ $comment->body }}</div>
                                    </div>
                                    <button type="submit" aria-label="Save edit"
                                        class="shrink-0 text-(--accent) transition hover:text-zinc-900 dark:hover:text-white active:scale-90">
                                        <x-icon.solar name="check-circle" class="h-[18px] w-[18px]" />
                                    </button>
                                </div>
                                <div data-media-attachment wire:ignore
                                    class="mt-2 hidden items-center gap-2 rounded-xl bg-(--bg-hover) p-2">
                                    <img data-media-attachment-img class="h-11 w-16 rounded-lg object-cover" alt="media">
                                    <span data-media-attachment-label
                                        class="text-[11px] font-bold uppercase tracking-wider text-zinc-300"></span>
                                    <button type="button" data-clear-media class="ml-auto p-1 text-zinc-500 hover:text-zinc-900 dark:hover:text-white transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" d="m14.5 9.5-5 5m0-5l5 5"/></svg>
                                    </button>
                                </div>
                                <div class="mt-2 flex justify-end gap-2">
                                    <button type="button" wire:click="cancelEdit"
                                        class="rounded-md bg-(--bg-hover) border border-(--border-medium) px-3 py-1 text-xs text-(--text-secondary) hover:text-zinc-900 dark:hover:text-white transition-colors">{{ __("comments.cancel") }}</button>
                                </div>
                            </form>
                        @else
                            @if ($comment->body)
                                <p class="mt-1 text-[13px] leading-5 text-zinc-300">{{ $comment->body }}</p>
                            @endif
                            @if (in_array($comment->type, ['gif', 'sticker']) && $comment->gif_url)
                                <div class="{{ $comment->body ? 'mt-2' : 'mt-1' }}">
                                    <img src="{{ $comment->gif_url }}" alt="" class="max-w-[180px] rounded-lg" loading="lazy">
                                </div>
                            @endif
                        @endif

                        <div class="mt-2 flex items-center gap-4">
                            <button type="button" wire:click="toggleLike({{ $comment->id }})"
                                class="inline-flex items-center gap-1.5 transition-colors {{ $comment->is_liked ? 'text-(--accent)' : 'text-zinc-500 hover:text-zinc-900 dark:hover:text-white hover:text-white' }}">
                                @if ($comment->is_liked)
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                    </svg>
                                @else
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                    </svg>
                                @endif
                                <span class="text-[11px] font-medium">{{ number_format($comment->likes_count ?? 0) }}</span>
                            </button>
                            @auth
                                <button type="button" wire:click="startReply({{ $comment->id }})"
                                    class="text-[11px] font-medium text-zinc-500 hover:text-zinc-900 dark:hover:text-white transition-colors">{{ __("comments.reply") }}</button>
                                @if (auth()->id() === $comment->user_id)
                                    <button type="button" wire:click="startEdit({{ $comment->id }})"
                                        class="text-zinc-500 hover:text-zinc-900 dark:hover:text-white transition-colors" aria-label="{{ __("comments.edit_comment_aria") }}" title="{{ __("comments.edit_short") }}">
                                        <x-icon.solar name="pen-2" class="h-4 w-4" />
                                    </button>
                                    <button type="button" wire:click="deleteComment({{ $comment->id }})"
                                        wire:confirm="{{ __("comments.confirm_delete_comment") }}"
                                        class="text-zinc-500 hover:text-(--accent) transition-colors"
                                        aria-label="Delete comment" title="Delete">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                    </button>
                                @endif
                            @endauth
                            @if ($comment->author_liked && $comment->video->user_id !== $comment->user_id)
                                <span class="inline-flex items-center gap-1">
                                    <span class="relative shrink-0">
                                        <span class="block h-4 w-4 overflow-hidden rounded-full bg-zinc-800">
                                            @if ($comment->video->user->avatar_path)
                                                <img src="{{ asset('storage/' . $comment->video->user->avatar_path) }}" alt="" class="h-full w-full object-cover">
                                            @else
                                                <span class="flex h-full w-full items-center justify-center text-[6px] font-bold text-white bg-gradient-to-br from-rose-500 to-cyan-500">{{ $comment->video->user->initials() }}</span>
                                            @endif
                                        </span>
                                        <svg class="absolute -bottom-0.5 -left-0.5 h-2 w-2 text-(--accent) drop-shadow-sm" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                                    </span>
                                    <span class="text-[10px] text-zinc-500">{{ __("comments.author") }}</span>
                                </span>
                            @endif
                        </div>
                    </div>

                    @auth
                        @if (auth()->id() !== $comment->user_id)
                            <div class="shrink-0 relative" x-data="{ open: false }">
                                <button type="button" @click="open = !open" @click.outside="open = false"
                                    class="p-1 text-zinc-500 hover:text-zinc-900 dark:hover:text-white transition-colors">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                        <circle cx="12" cy="5" r="2"/>
                                        <circle cx="12" cy="12" r="2"/>
                                        <circle cx="12" cy="19" r="2"/>
                                    </svg>
                                </button>
                                <div x-show="open" x-cloak x-transition
                                    class="absolute right-0 top-full z-50 mt-1 min-w-[120px] rounded-lg border border-(--border-medium) bg-(--bg-secondary) py-1 shadow-xl">
                                    <button type="button"
                                        class="w-full px-3 py-1.5 text-left text-xs text-(--text-secondary) hover:bg-zinc-100 dark:hover:bg-white/10 transition-colors">{{ __("common.report") }}</button>
                                </div>
                            </div>
                        @endif
                    @endauth
                </div>

                {{-- REPLIES --}}
                @if ($comment->replies->isNotEmpty())
                    <div class="ml-11 mt-2">
                        @php $repliesOpen = in_array($comment->id, $expandedReplies); @endphp
                        <button type="button" wire:click="toggleReplies({{ $comment->id }})"
                            class="inline-flex items-center gap-1.5 text-[11px] font-medium text-zinc-500 hover:text-zinc-900 dark:hover:text-white transition-colors">
                            <span>{{ $repliesOpen ? __('comments.hide_replies') : ($comment->replies->count() === 1 ? __('comments.show_replies_one') : trans_choice('comments.show_replies', $comment->replies->count(), ['count' => $comment->replies->count()])) }}</span>
                            <svg class="h-3 w-3 transition-transform duration-200 {{ $repliesOpen ? 'rotate-180' : '' }}"
                                 fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        @if ($repliesOpen)
                        <div data-comment-replies="{{ $comment->id }}" class="mt-2 space-y-3 border-l-2 border-zinc-800 pl-4">
            @foreach ($comment->replies as $reply)
                <div class="flex items-start gap-2.5 animate-comment-in" wire:key="reply-{{ $reply->id }}">
                                    <a href="{{ route('profile.show', $reply->user) }}" class="shrink-0">
                                        <div data-story-avatar="{{ $reply->user->id }}" class="h-6 w-6 overflow-hidden rounded-full bg-zinc-800">
                                            @if ($reply->user->avatar_path)
                                                <img src="{{ asset('storage/' . $reply->user->avatar_path) }}"
                                                     alt="{{ $reply->user->username }}"
                                                     class="h-full w-full object-cover">
                                            @else
                                                <span class="flex h-full w-full items-center justify-center text-[8px] font-bold text-white bg-gradient-to-br from-rose-500 to-cyan-500">
                                                    {{ $reply->user->initials() }}
                                                </span>
                                            @endif
                                        </div>
                                    </a>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('profile.show', $reply->user) }}"
                                               class="text-[11px] font-bold text-zinc-900 dark:text-white hover:underline">
                                                {{ $reply->user->username }}
                                            </a>
                                            @if ($comment->video->user_id === $reply->user_id)
                                                <span class="inline-flex items-center rounded bg-(--accent) px-1 py-0.5 text-[8px] font-bold text-white leading-none">{{ __("comments.author") }}</span>
                                            @endif
                                            <span class="text-[10px] text-zinc-500">{{ $reply->created_at->diffForHumans() }}</span>
                                        </div>
                                        @if ($editingId === $reply->id)
                                            <form wire:submit.prevent="updateComment({{ $reply->id }})"
                                                class="relative mt-1.5 rounded-xl border border-(--border-medium) bg-(--bg-card) p-2">
                                                @include('videos.partials.comment-toolbar', ['typePrefix' => 'edit'])
                                                <input type="hidden" wire:model="editBody" data-comment-input-sync>
                                                <div
                                                    class="mt-1.5 flex items-center gap-2 rounded-full bg-(--input-bg) border border-(--input-border) px-3 py-1.5 focus-within:border-(--border-strong) transition">
                                                    <div class="flex-1 min-w-0">
                                                        <div data-comment-input data-placeholder="{{ __("comments.edit_reply") }}" contenteditable="true" wire:ignore
                                                            role="textbox" aria-multiline="true"
                                                            class="empty max-h-[60px] overflow-y-auto text-[12px] text-zinc-900 dark:text-white outline-none custom-scrollbar">{{ $reply->body }}</div>
                                                    </div>
                                                    <button type="submit" aria-label="Save edit"
                                                        class="shrink-0 text-(--accent) transition hover:text-zinc-900 dark:hover:text-white active:scale-90">
                                                        <x-icon.solar name="check-circle" class="h-4 w-4" />
                                                    </button>
                                                </div>
                                                <div data-media-attachment wire:ignore
                                                    class="mt-1.5 hidden items-center gap-2 rounded-xl bg-(--bg-hover) p-2">
                                                    <img data-media-attachment-img class="h-11 w-16 rounded-lg object-cover" alt="media">
                                                    <span data-media-attachment-label
                                                        class="text-[11px] font-bold uppercase tracking-wider text-zinc-300"></span>
                                                    <button type="button" data-clear-media class="ml-auto p-1 text-zinc-500 hover:text-zinc-900 dark:hover:text-white transition">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" d="m14.5 9.5-5 5m0-5l5 5"/></svg>
                                                    </button>
                                                </div>
                                                <div class="mt-1.5 flex justify-end gap-2">
                                                    <button type="button" wire:click="cancelEdit"
                                                        class="rounded-md bg-(--bg-hover) border border-(--border-medium) px-2 py-0.5 text-[10px] text-(--text-secondary) hover:text-zinc-900 dark:hover:text-white transition-colors">{{ __("comments.cancel") }}</button>
                                                </div>
                                            </form>
                                        @else
                                            @if ($reply->body)
                                                <p class="mt-0.5 text-[11px] leading-4 text-zinc-400">{{ $reply->body }}</p>
                                            @endif
                                            @if (in_array($reply->type, ['gif', 'sticker']) && $reply->gif_url)
                                                <div class="{{ $reply->body ? 'mt-1' : 'mt-0.5' }}">
                                                    <img src="{{ $reply->gif_url }}" alt="" class="max-w-[100px] rounded-lg" loading="lazy">
                                                </div>
                                            @endif
                                        @endif
                                        <div class="mt-1 flex items-center gap-2">
                                            <button type="button" wire:click="toggleLike({{ $reply->id }})"
                                                class="inline-flex items-center gap-1 transition-colors {{ $reply->is_liked ? 'text-(--accent)' : 'text-zinc-500 hover:text-zinc-900 dark:hover:text-white hover:text-white' }}">
                                                @if ($reply->is_liked)
                                                    <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                                    </svg>
                                                @else
                                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                                    </svg>
                                                @endif
                                                <span class="text-[9px] font-medium">{{ number_format($reply->likes_count ?? 0) }}</span>
                                            </button>
                                            @if (auth()->id() === $reply->user_id)
                                                <button type="button" wire:click="startEdit({{ $reply->id }})"
                                                    class="text-zinc-500 hover:text-zinc-900 dark:hover:text-white transition-colors"
                                                    aria-label="{{ __("comments.edit_reply_aria") }}" title="{{ __("comments.edit_short") }}">
                                                    <x-icon.solar name="pen-2" class="h-3.5 w-3.5" />
                                                </button>
                                                <button type="button" wire:click="deleteComment({{ $reply->id }})"
                                                    wire:confirm="{{ __("comments.confirm_delete_reply") }}"
                                                    class="text-zinc-500 hover:text-(--accent) transition-colors"
                                                    aria-label="Delete reply" title="Delete">
                                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                                        stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                    </svg>
                                                </button>
                                            @endif
                                            @if ($reply->author_liked && $comment->video->user_id !== $reply->user_id)
                                                <span class="inline-flex items-center gap-0.5">
                                                    <span class="relative shrink-0">
                                                        <span class="block h-3.5 w-3.5 overflow-hidden rounded-full bg-zinc-800">
                                                            @if ($comment->video->user->avatar_path)
                                                                <img src="{{ asset('storage/' . $comment->video->user->avatar_path) }}" alt="" class="h-full w-full object-cover">
                                                            @else
                                                                <span class="flex h-full w-full items-center justify-center text-[5px] font-bold text-white bg-gradient-to-br from-rose-500 to-cyan-500">{{ $comment->video->user->initials() }}</span>
                                                            @endif
                                                        </span>
                                                        <svg class="absolute -bottom-0.5 -left-0.5 h-1.5 w-1.5 text-(--accent) drop-shadow-sm" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                                                    </span>
                                                    <span class="text-[9px] text-zinc-500">{{ __("comments.author") }}</span>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                @endif

                {{-- REPLY INPUT --}}
                @auth
                    @if ($replyToId === $comment->id)
                        <div class="ml-11 mt-2">
                            <div class="relative rounded-xl border border-(--border-medium) bg-(--bg-card) p-2">
                                <div class="flex items-center gap-2">
                                    <div data-story-avatar="{{ auth()->id() }}" class="h-6 w-6 shrink-0 overflow-hidden rounded-full bg-zinc-800">
                                        @if (auth()->user()->avatar_path)
                                            <img src="{{ asset('storage/' . auth()->user()->avatar_path) }}"
                                                 class="h-full w-full object-cover">
                                        @else
                                            <span class="flex h-full w-full items-center justify-center text-[8px] font-bold text-white bg-gradient-to-br from-rose-500 to-cyan-500">
                                                {{ auth()->user()->initials() }}
                                            </span>
                                        @endif
                                    </div>

                                    <form wire:submit.prevent="addReply({{ $comment->id }})"
                                        data-composer-form
                                        class="flex min-w-0 flex-1 flex-col gap-1.5">
                                        @include('videos.partials.comment-toolbar', ['typePrefix' => 'reply'])
                                        <input type="hidden" wire:model="replyBody" data-comment-input-sync>

                                        <div class="flex items-center gap-2 rounded-full bg-(--input-bg) border border-(--input-border) px-3 py-1.5 focus-within:border-(--border-strong) transition">
                                            <div data-reply-input="{{ $comment->id }}" data-comment-input
                                                data-placeholder="{{ __("comments.reply_placeholder") }}" contenteditable="true"
                                                role="textbox" aria-multiline="true" wire:ignore
                                                class="empty flex-1 max-h-[60px] overflow-y-auto text-[12px] text-zinc-900 dark:text-white outline-none custom-scrollbar"></div>
                                            <button type="button" wire:click="cancelReply" aria-label="Annulla risposta"
                                                title="Annulla (Esc)"
                                                class="shrink-0 text-zinc-500 hover:text-zinc-900 dark:hover:text-white transition active:scale-90">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24">
                                                    <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m6 6 12 12M18 6 6 18"/>
                                                </svg>
                                            </button>
                                            <button type="submit" aria-label="Invia risposta"
                                                class="shrink-0 text-(--accent) transition hover:text-zinc-900 dark:hover:text-white active:scale-90 disabled:opacity-40"
                                                wire:loading.attr="disabled" wire:target="addReply({{ $comment->id }})">
                                                <x-icon.solar name="send" class="h-4 w-4" />
                                            </button>
                                        </div>

                                        <div data-media-attachment wire:ignore
                                            class="hidden items-center gap-2 rounded-xl bg-(--bg-hover) p-2">
                                            <img data-media-attachment-img class="h-9 w-14 rounded-lg object-cover" alt="media">
                                            <span data-media-attachment-label
                                                class="text-[10px] font-bold uppercase tracking-wider text-zinc-300"></span>
                                            <button type="button" data-clear-media class="ml-auto p-1 text-zinc-500 hover:text-zinc-900 dark:hover:text-white transition">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" d="m14.5 9.5-5 5m0-5l5 5"/></svg>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                @endauth
            </div>
        @empty
            <div class="flex flex-col items-center justify-center py-8 text-center">
                <svg class="h-12 w-12 text-zinc-700" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0011.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155"/>
                </svg>
                        <p class="mt-3 text-sm font-semibold text-zinc-400">{{ __('comments.none_yet') }}</p>
                        <p class="mt-1 text-xs text-zinc-600 dark:text-zinc-400">{{ __('comments.be_first') }}</p>
            </div>
        @endforelse
    </div>

    @auth
        <form wire:submit.prevent="addComment" data-livewire-comment-form
            class="relative shrink-0 border-t border-(--border-subtle) bg-(--bg-secondary) px-4 py-3">
            @include('videos.partials.comment-toolbar')
            <input type="hidden" wire:model="newCommentBody" data-comment-input-sync>

            <div class="flex items-center gap-2.5">
                <div data-story-avatar="{{ auth()->id() }}" class="h-8 w-8 shrink-0 rounded-full overflow-hidden bg-(--bg-active)">
                    @if (auth()->user()->avatar_path)
                        <img src="{{ asset('storage/' . auth()->user()->avatar_path) }}" class="h-full w-full object-cover" />
                    @else
                        <div
                            class="flex h-full w-full items-center justify-center bg-gradient-to-br from-cyan-400 to-rose-500 text-[10px] font-bold text-white">{{ auth()->user()->initials() }}</div>
                    @endif
                </div>
                <div
                    class="flex flex-1 min-w-0 items-center gap-2 rounded-full bg-(--input-bg) border border-(--input-border) px-3.5 py-1.5 focus-within:border-(--border-strong) transition">
                    <div data-comment-input data-placeholder="{{ __("comments.add_comment") }}" contenteditable="true" wire:ignore
                        role="textbox" aria-multiline="true"
                        class="empty flex-1 max-h-[72px] overflow-y-auto text-[13px] text-zinc-900 dark:text-white outline-none custom-scrollbar"></div>
                    <button type="submit" aria-label="Send comment"
                        class="shrink-0 text-(--accent) transition hover:text-zinc-900 dark:hover:text-white active:scale-90">
                        <x-icon.solar name="send" class="h-[18px] w-[18px]" />
                    </button>
                </div>
            </div>

            <div data-media-attachment wire:ignore class="mt-2 hidden items-center gap-2 rounded-xl bg-(--bg-hover) p-2">
                <img data-media-attachment-img class="h-11 w-16 rounded-lg object-cover" alt="media">
                <span data-media-attachment-label
                    class="text-[11px] font-bold uppercase tracking-wider text-zinc-300"></span>
                <button type="button" data-clear-media class="ml-auto p-1 text-zinc-500 hover:text-zinc-900 dark:hover:text-white transition">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" d="m14.5 9.5-5 5m0-5l5 5"/></svg>
                </button>
            </div>
        </form>
    @else
        <div class="shrink-0 border-t border-(--border-subtle) px-4 py-3">
            <a href="{{ route('login') }}"
                class="flex items-center justify-center rounded-full bg-(--accent) py-2.5 text-[13px] font-bold text-white hover:opacity-90 transition">
                Log in to comment
            </a>
        </div>
    @endauth
</div>

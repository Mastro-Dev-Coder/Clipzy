<div data-reposts-list>
    @php
        $sectionLabels = [
            'friends' => 'Amici',
            'following' => 'Seguiti',
            'followers' => 'Follower',
            'others' => 'Altri',
        ];
        $hasAny = collect($groups)->flatten()->isNotEmpty();
    @endphp

    @foreach ($groups as $key => $groupReposts)
        @if (count($groupReposts))
            <div class="mt-3 first:mt-0">
                <p class="px-1 py-1.5 text-[10px] font-bold uppercase tracking-wider text-zinc-500">
                    {{ $sectionLabels[$key] }} · {{ count($groupReposts) }}</p>
                @foreach ($groupReposts as $repost)
                    <div class="flex gap-3 border-b border-white/[0.05] py-3.5" wire:key="repost-{{ $repost->id }}">
                        <a href="{{ route('profile.show', $repost->user) }}" class="shrink-0">
                            <div class="h-9 w-9 overflow-hidden rounded-full ring-2 ring-white/10">
                                @if ($repost->user->avatar_path)
                                    <img src="{{ asset('storage/' . $repost->user->avatar_path) }}"
                                        class="h-full w-full object-cover" />
                                @else
                                    <div
                                        class="flex h-full w-full items-center justify-center bg-gradient-to-br from-cyan-400 to-rose-500 text-[10px] font-bold text-white">
                                        {{ $repost->user->initials() }}</div>
                                @endif
                            </div>
                        </a>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <a href="{{ route('profile.show', $repost->user) }}"
                                        class="truncate text-[13px] font-bold text-white hover:underline">{{ $repost->user->name ?: $repost->user->username }}</a>
                                    <p class="truncate text-[11px] text-zinc-400">{{ '@' . $repost->user->username }} ·
                                        {{ $repost->created_at->diffForHumans() }}</p>
                                </div>
                                <button type="button" wire:click="toggleLike({{ $repost->id }})"
                                    aria-label="{{ $repost->is_liked ? 'Togli mi piace' : 'Mi piace' }}"
                                    class="flex shrink-0 items-center gap-1 rounded-full px-2 py-1 text-[11px] font-semibold transition active:scale-95 {{ $repost->is_liked ? 'bg-(--accent)/15 text-(--accent)' : 'bg-white/[0.06] text-zinc-300 hover:bg-white/[0.1]' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24">
                                        <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5">
                                            <path
                                                d="M12 5.5C7.5.826 2 4.275 2 9.138s4.02 7.454 6.962 9.774C10 19.729 11 20.5 12 20.5" />
                                            <path
                                                d="M12 5.5C16.5.826 22 4.275 22 9.138s-4.02 7.454-6.962 9.774C14 19.729 13 20.5 12 20.5"
                                                opacity=".5" />
                                        </g>
                                    </svg>
                                    <span class="tabular-nums">{{ number_format($repost->likes_count) }}</span>
                                </button>
                            </div>
                            <p class="mt-1 flex items-center gap-1.5 text-[11px] text-zinc-500">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24">
                                    <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.8">
                                        <path d="M17 3l4 4-4 4" />
                                        <path d="M21 7H8.5a4 4 0 0 0-4 4v1" />
                                        <path d="M7 21l-4-4 4-4" />
                                        <path d="M3 17h12.5a4 4 0 0 0 4-4v-1" />
                                    </g>
                                </svg>
                                Ha ripubblicato il reel
                            </p>

                            {{-- Risposte --}}
                            <div class="mt-2 space-y-1.5">
                                @foreach ($repost->replies as $reply)
                                    <div class="flex items-start gap-2" wire:key="repost-reply-{{ $reply->id }}">
                                        <div class="h-5 w-5 shrink-0 overflow-hidden rounded-full ring-1 ring-white/10">
                                            @if ($reply->user->avatar_path)
                                                <img src="{{ asset('storage/' . $reply->user->avatar_path) }}"
                                                    class="h-full w-full object-cover" />
                                            @else
                                                <div
                                                    class="flex h-full w-full items-center justify-center bg-gradient-to-br from-cyan-400 to-rose-500 text-[7px] font-bold text-white">
                                                    {{ $reply->user->initials() }}</div>
                                            @endif
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-[12px] leading-snug text-zinc-300">
                                                <span
                                                    class="font-semibold text-white">{{ $reply->user->name ?: $reply->user->username }}</span>
                                                {{ $reply->body }}
                                            </p>
                                            <div class="flex items-center gap-2 text-[10px] text-zinc-500">
                                                <span>{{ $reply->created_at->diffForHumans() }}</span>
                                                @auth
                                                    @if (Auth::id() === $reply->user_id)
                                                        <button type="button"
                                                            wire:click="deleteReply({{ $reply->id }})"
                                                            class="transition-colors hover:text-red-400">{{ __('common.delete') }}</button>
                                                    @endif
                                                @endauth
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                <form wire:submit="addReply({{ $repost->id }})" class="flex items-center gap-2 pt-1">
                                    <input wire:model="replyBody.{{ $repost->id }}"
                                        placeholder="{{ __("feed.repost_ph") }}"
                                        aria-label="{{ __("chat.reply_title") }}"
                                        class="h-8 w-full rounded-full border border-white/[0.08] bg-white/[0.04] px-3.5 text-[12px] text-white placeholder:text-zinc-500 focus:border-(--accent)/40 focus:outline-none" />
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    @endforeach

    @if (!$hasAny)
        <p class="py-10 text-center text-sm text-zinc-500">{{ __('common.reposts_none') }}</p>
    @endif
</div>

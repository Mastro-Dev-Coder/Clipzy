@php
    $isMine = $message->sender_id === auth()->id();
    $msgTime = $message->created_at->format('H:i');
    $msgTimeIso = $message->created_at->toIso8601String();
    $msgRead = $message->is_read && $isMine;
    $isEdited = $message->edited_at !== null;
    $localStickerUrls = [
        'love' => '/images/stickers/heart.svg',
        'fire' => '/images/stickers/fire.svg',
        'wow' => '/images/stickers/wow.svg',
        'lol' => '/images/stickers/lol.svg',
        'star' => '/images/stickers/star.svg',
        'laugh' => '/images/stickers/laugh.svg',
        'sad' => '/images/stickers/sad.svg',
        'kiss' => '/images/stickers/kiss.svg',
        'party' => '/images/stickers/party.svg',
        'cool' => '/images/stickers/cool.svg',
        'clap' => '/images/stickers/clap.svg',
        'cat' => '/images/stickers/cat.svg',
    ];
    $reactionGroups = $message->reactions ? $message->reactions->groupBy('emoji') : collect();
    $myReactions = $message->reactions
        ? $message->reactions->where('user_id', auth()->id())->pluck('emoji')->map(fn ($e) => (string) $e)->all()
        : [];
@endphp
@if ($showDateDivider ?? false)
    <div class="my-4 flex justify-center">
        <span class="rounded-full border border-white/[0.08] bg-white/5 px-3 py-1 text-[10px] font-semibold uppercase tracking-wide text-zinc-400">
            {{ $message->created_at->format('d M Y') }}
        </span>
    </div>
@endif

@if ($message->isDeletedForEveryone())
    <div class="message-group flex items-end gap-2 {{ $isMine ? 'justify-end' : 'justify-start' }}"
        data-message-id="{{ $message->id }}" data-msg-time-iso="{{ $msgTimeIso }}">
        <div class="max-w-[75%] {{ $isMine ? 'order-1' : '' }}">
            <div class="msg-bubble comic-bubble rounded-2xl px-4 py-2 text-xs italic text-zinc-400 {{ $isMine ? 'msg-own rounded-br-md' : 'msg-other rounded-bl-md' }} {{ $theme->bubbleClass($isMine) }}">
                <span class="flex items-center gap-1.5">
                    <x-icon.solar name="close-circle" class="h-3.5 w-3.5" />
                    Messaggio eliminato
                </span>
            </div>
        </div>
    </div>
@else
    <div class="message-group flex items-end gap-2 {{ $isMine ? 'justify-end' : 'justify-start' }}"
        data-message-id="{{ $message->id }}" data-sender-id="{{ $message->sender_id }}" data-message-body="{{ e($message->body ?? '') }}" data-msg-time-iso="{{ $msgTimeIso }}" @if ($isUnread ?? false) data-unread-message @endif>
        @if (!$isMine && ($isNewSender ?? false))
            <span data-story-avatar="{{ $message->sender->id }}"
                class="mb-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-teal-400 to-orange-500 text-[7px] font-bold text-white">{{ $message->sender->initials() }}</span>
        @elseif (!$isMine)
            <span class="w-6 shrink-0"></span>
        @endif

        @if ($isMine)
            <div class="msg-actions order-first flex items-center gap-0.5 self-center">
                <button type="button" data-msg-action="reply" title="{{ __("chat.reply_title") }}"
                    class="inline-flex h-7 w-7 items-center justify-center rounded-full text-zinc-500 transition-colors hover:bg-white/10 hover:text-white">
                    <x-icon.solar name="reply" class="h-3.5 w-3.5" />
                </button>
                <button type="button" data-msg-action="react" title="Reagisci"
                    class="inline-flex h-7 w-7 items-center justify-center rounded-full text-zinc-500 transition-colors hover:bg-white/10 hover:text-white">
                    <x-icon.solar name="smile" class="h-3.5 w-3.5" />
                </button>
                <button type="button" data-msg-action="edit" title="{{ __("chat.edit_msg") }}"
                    class="inline-flex h-7 w-7 items-center justify-center rounded-full text-zinc-500 transition-colors hover:bg-white/10 hover:text-white">
                    <x-icon.solar name="pen-2" class="h-3.5 w-3.5" />
                </button>
                <button type="button" data-msg-action="delete" title="{{ __("chat.delete_title") }}"
                    class="inline-flex h-7 w-7 items-center justify-center rounded-full text-zinc-500 transition-colors hover:bg-rose-500/20 hover:text-rose-400">
                    <x-icon.solar name="trash" class="h-3.5 w-3.5" />
                </button>
            </div>
        @endif

        <div class="max-w-[75%] {{ $isMine ? 'order-1' : '' }}">
            @if ($message->reply_to_id && $message->replyTo)
                @php $replyQuote = $message->replyTo; @endphp
                <div class="mb-1 max-w-full overflow-hidden rounded-xl border-l-2 px-2.5 py-1.5 {{ $isMine ? 'ml-auto' : '' }}"
                    style="border-color: var(--accent); background: rgba(255,255,255,0.05);">
                    <p class="truncate text-[10px] font-bold {{ $replyQuote->sender_id === auth()->id() ? 'text-(--accent)' : 'text-zinc-300' }}">
                        {{ $replyQuote->sender?->username ?? 'Utente' }}
                    </p>
                    <p class="truncate text-xs text-zinc-400">
                        @if ($replyQuote->type === 'text')
                            {{ \Illuminate\Support\Str::limit($replyQuote->body, 80) }}
                        @elseif ($replyQuote->type === 'sticker')
                            Sticker
                        @elseif ($replyQuote->type === 'image')
                            Foto
                        @elseif ($replyQuote->type === 'gif')
                            GIF
                        @elseif ($replyQuote->type === 'reel')
                            Reel
                        @else
                            Storia
                        @endif
                    </p>
                </div>
            @endif

            @if ($message->type === 'text')
                @php $textImg = \App\Support\EmojiImage::html($message->body, 'h-9 w-9 object-contain'); @endphp
                <div class="msg-bubble comic-bubble rounded-2xl rounded-br-md px-4 py-2.5 text-sm leading-5 {{ $isMine ? 'msg-own' : 'msg-other rounded-bl-md' }} {{ $theme->bubbleClass($isMine) }}">
                    @if ($textImg)
                        {!! $textImg !!}
                    @else
                        <p>{{ $message->body }}</p>
                    @endif
                    <span class="mt-0.5 flex items-center justify-end gap-1 text-[9px] font-semibold tracking-wide">
                        @if ($isEdited)
                            <span class="opacity-40">modificato</span>
                        @endif
                        <span class="opacity-60">{{ $msgTime }}</span>
                        @if ($isMine)
                            @include('messages.partials.msg-status')
                        @endif
                    </span>
                </div>
            @elseif ($message->type === 'sticker')
                <div class="{{ $isMine ? 'ml-auto' : '' }} w-fit">
                    @if ($message->sticker_url)
                        <img src="{{ $message->sticker_url }}" alt="Sticker animato" loading="lazy" class="h-32 w-32 object-contain drop-shadow-lg"
                            onerror="this.onerror=null;this.src='/images/stickers/wow.svg';">
                    @else
                        @php $stickerImg = \App\Support\EmojiImage::html($message->body, 'h-24 w-24 object-contain'); @endphp
                        @if ($stickerImg)
                            {!! $stickerImg !!}
                        @else
                            <span class="text-5xl leading-none">{{ $message->body }}</span>
                        @endif
                    @endif
                </div>
            @elseif ($message->type === 'image')
                <div class="overflow-hidden rounded-2xl border border-white/10 {{ $isMine ? 'rounded-br-md' : 'rounded-bl-md' }}">
                    <img src="{{ $message->mediaUrl() }}" alt="Photo"
                        class="max-h-[320px] max-w-[260px] cursor-pointer object-cover"
                        onclick="window.open(this.src, '_blank')">
                </div>
                @if ($message->body)
                    <p class="mt-1 px-1 text-xs text-zinc-400">{{ $message->body }}</p>
                @endif
            @elseif ($message->type === 'gif')
                <div class="overflow-hidden rounded-2xl border border-white/10 {{ $isMine ? 'rounded-br-md' : 'rounded-bl-md' }}">
                    <img src="{{ $message->gif_url }}" alt="GIF" class="max-h-[240px] max-w-[260px] object-cover">
                </div>
                @if ($message->body)
                    <p class="mt-1 px-1 text-xs text-zinc-400">{{ $message->body }}</p>
                @endif
            @elseif ($message->type === 'reel' && $message->reel)
                <a href="{{ route('reels.show', $message->reel) }}"
                    class="group block w-[220px] overflow-hidden rounded-2xl border border-white/10 {{ $isMine ? 'rounded-br-md' : 'rounded-bl-md' }}">
                    <div class="relative">
                        <img src="{{ $message->reel->thumbnail_url }}" alt="Reel"
                            class="h-36 w-full object-cover"
                            onerror="this.src='{{ asset('images/default-video-thumb.jpg') }}'; this.onerror=null;">
                        <div class="absolute inset-0 flex items-center justify-center bg-black/30 opacity-0 transition-opacity group-hover:opacity-100">
                            <x-icon.solar name="play" class="h-8 w-8 text-white" />
                        </div>
                    </div>
                    <div class="bg-white/10 p-2">
                        <p class="truncate text-xs font-semibold text-zinc-200">{{ $message->reel->title }}</p>
                        <p class="mt-0.5 flex items-center gap-1 text-[10px] text-zinc-500">
                            <x-icon.solar name="eye" class="h-3 w-3" />
                            {{ number_format($message->reel->views_count) }}
                        </p>
                    </div>
                </a>
                @if ($message->body)
                    <p class="mt-1 px-1 text-xs text-zinc-400">{{ $message->body }}</p>
                @endif
            @elseif ($message->type === 'story' && ($message->story || $message->reel))
                @php
                    $storyModel = $message->story;
                    $videoModel = $storyModel ? null : $message->reel;
                    $storyExpired = $storyModel ? $storyModel->isExpired() : false;
                    $storyFirstSlide = $storyModel ? $storyModel->slides->first() : null;
                    $storyCreatorId = $storyModel?->user_id ?? $videoModel?->user_id;
                    $storyCreatorUser = $storyModel?->user ?? $videoModel?->user;
                    $storyCreatorName = $storyCreatorUser?->username ?? null;
                    $storyTextItem = $storyFirstSlide && $storyFirstSlide->media_type === 'text'
                        ? collect($storyFirstSlide->overlay ?? [])->first(fn ($o) => empty($o['type']) && !empty($o['text']))
                        : null;
                    $storyEmojiItem = $storyFirstSlide && $storyFirstSlide->media_type === 'text'
                        ? collect($storyFirstSlide->overlay ?? [])->first(fn ($o) => ($o['type'] ?? '') === 'emoji' && !empty($o['text']))
                        : null;
                    $storyFallbackImg = asset('images/default-video-thumb.jpg');
                @endphp

                @if ($storyExpired)
                    {{-- Storia scaduta: messaggio di sistema sopra la risposta --}}
                    <div class="mb-1.5 flex justify-center">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/5 px-3 py-1 text-[10px] font-semibold text-zinc-500">
                            <x-icon.solar name="clock-circle" class="h-3 w-3" />
                            Story unavailable or expired
                        </span>
                    </div>
                @else
                    <button type="button" data-chat-story-card data-story-creator-id="{{ $storyCreatorId }}" @if ($videoModel) data-story-video="1" @endif
                        data-story-id="{{ $message->story_id ?? '' }}" data-reel-id="{{ $message->reel_id ?? '' }}"
                        class="group relative w-[220px] overflow-hidden rounded-2xl border border-white/10 bg-white/[0.04] text-left transition-transform cursor-pointer hover:scale-[1.02] hover:border-white/25 {{ $isMine ? 'rounded-br-md' : 'rounded-bl-md' }}">
                        <div class="relative h-56 w-full overflow-hidden">
                            @if ($videoModel && $videoModel->thumbnail_url)
                                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-sky-500/30 to-indigo-500/30">
                                    <img src="{{ $videoModel->thumbnail_url }}" alt="Storia" loading="lazy"
                                        class="h-full w-full object-cover"
                                        onerror="this.src='{{ $storyFallbackImg }}'; this.onerror=null;">
                                </div>
                            @elseif ($storyFirstSlide && $storyFirstSlide->media_type === 'image' && $storyFirstSlide->media_url)
                                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-purple-500/30 to-pink-500/30">
                                    <img src="{{ $storyFirstSlide->media_url }}" alt="Storia" loading="lazy"
                                        class="h-full w-full object-cover" onerror="this.style.display='none'">
                                </div>
                            @elseif ($storyFirstSlide && $storyFirstSlide->media_type === 'video' && $storyFirstSlide->media_url)
                                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-sky-500/30 to-indigo-500/30">
                                    <video src="{{ $storyFirstSlide->media_url }}" muted playsinline preload="metadata"
                                        class="h-full w-full object-cover"></video>
                                </div>
                            @elseif ($storyTextItem || $storyEmojiItem)
                                <div class="flex h-full w-full flex-col items-center justify-center gap-1 p-4 text-center"
                                    style="background: {{ $storyFirstSlide->background ?? 'linear-gradient(160deg,#0f172a,#312e81)' }};">
                                    @if ($storyEmojiItem)
                                        <span class="text-4xl leading-none" style="filter: drop-shadow(0 3px 6px rgba(0,0,0,0.4));">{{ $storyEmojiItem['text'] }}</span>
                                    @endif
                                    @if ($storyTextItem)
                                        <p class="max-h-32 overflow-hidden font-bold leading-tight"
                                            style="color: {{ $storyTextItem['color'] ?? '#ffffff' }}; font-size: {{ min(max(($storyTextItem['size'] ?? 28) * 0.3, 15), 28) }}px; text-shadow: 0 2px 8px rgba(0,0,0,0.55);">{{ $storyTextItem['text'] }}</p>
                                    @endif
                                </div>
                            @elseif ($storyFirstSlide && $storyFirstSlide->thumbnail_url)
                                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-sky-500/30 to-indigo-500/30">
                                    <img src="{{ $storyFirstSlide->thumbnail_url }}" alt="Storia" loading="lazy"
                                        class="h-full w-full object-cover"
                                        onerror="this.src='{{ $storyFallbackImg }}'; this.onerror=null;">
                                </div>
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-purple-500/30 to-pink-500/30">
                                    <x-icon.solar name="play" class="h-8 w-8 text-white/70" />
                                </div>
                            @endif

                            @if ($videoModel || ($storyFirstSlide && $storyFirstSlide->media_type !== 'text'))
                                <div class="pointer-events-none absolute inset-0 flex items-center justify-center bg-black/30 opacity-0 transition-opacity group-hover:opacity-100">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-black/60 px-3 py-1.5 text-[11px] font-bold text-white backdrop-blur-sm">
                                        <x-icon.solar name="play" class="h-3.5 w-3.5" />
                                        Apri storia
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="border-t border-white/[0.06] p-2.5">
                            <p class="flex items-center gap-1.5 text-[11px] font-semibold text-zinc-200">
                                <span
                                    class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-cyan-400 to-rose-500 text-[7px] font-bold text-white">{{ $storyCreatorUser?->initials() ?? 'S' }}</span>
                                <span class="truncate">{{ $storyCreatorName ? '@' . $storyCreatorName : 'Storia' }}</span>
                            </p>
                            <p class="mt-0.5 flex items-center gap-1 text-[10px] text-zinc-500">
                                <x-icon.solar name="chat-round" class="h-3 w-3" />
                                Risposta alla storia
                            </p>
                        </div>
                    </button>
                @endif

                @if ($message->gif_url)
                    <div class="mt-1.5 overflow-hidden rounded-2xl border border-white/10 {{ $isMine ? 'ml-auto rounded-br-md' : 'rounded-bl-md' }}">
                        <img src="{{ $message->gif_url }}" alt="GIF" class="max-h-[220px] max-w-[260px] object-cover">
                    </div>
                @endif
                @if ($message->body)
                    @php $storyReplyEmoji = \App\Support\EmojiImage::html($message->body, 'inline-block h-8 w-8 object-contain align-middle'); @endphp
                    <div class="{{ $isMine ? 'ml-auto' : 'mr-auto' }} mt-1.5 w-fit max-w-full">
                        <div class="msg-bubble comic-bubble rounded-2xl {{ $isMine ? 'msg-own rounded-br-md' : 'msg-other rounded-bl-md' }} {{ $theme->bubbleClass($isMine) }} px-4 py-2.5 text-sm leading-5">
                            @if ($storyReplyEmoji)
                                {!! $storyReplyEmoji !!}
                            @else
                                <p>{{ $message->body }}</p>
                            @endif
                        </div>
                    </div>
                @endif
            @endif

            @if ($message->type !== 'text')
                <p class="mt-0.5 flex items-center justify-end gap-1 px-1 text-[10px] text-zinc-600">
                    @if ($isEdited)
                        <span class="opacity-60">modificato</span>
                    @endif
                    <span>{{ $msgTime }}</span>
                    @if ($isMine)
                        @include('messages.partials.msg-status')
                    @endif
                </p>
            @endif

            @if ($reactionGroups->isNotEmpty())
                <div class="mt-1 flex flex-wrap items-center gap-1 {{ $isMine ? 'justify-end' : 'justify-start' }}">
                    @foreach ($reactionGroups as $emoji => $reacts)
                        <button type="button" data-message-react-badge data-emoji="{{ $emoji }}"
                            title="{{ $reacts->pluck('user.username')->filter()->implode(', ') }}"
                            class="inline-flex items-center gap-1 rounded-full border px-1.5 py-0.5 text-[10px] font-semibold transition-colors {{ in_array($emoji, $myReactions) ? 'border-(--accent)/60 bg-(--accent)/15 text-white' : 'border-white/15 bg-white/10 text-zinc-300 hover:border-white/30' }}">
                            {!! \App\Support\EmojiImage::html($emoji, 'h-3.5 w-3.5 object-contain') !!}
                            <span>{{ $reacts->count() }}</span>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        @if (!$isMine)
            <div class="msg-actions flex items-center gap-0.5 self-center">
                <button type="button" data-msg-action="reply" title="{{ __("chat.reply_title") }}"
                    class="inline-flex h-7 w-7 items-center justify-center rounded-full text-zinc-500 transition-colors hover:bg-white/10 hover:text-white">
                    <x-icon.solar name="reply" class="h-3.5 w-3.5" />
                </button>
                <button type="button" data-msg-action="react" title="Reagisci"
                    class="inline-flex h-7 w-7 items-center justify-center rounded-full text-zinc-500 transition-colors hover:bg-white/10 hover:text-white">
                    <x-icon.solar name="smile" class="h-3.5 w-3.5" />
                </button>
            </div>
        @endif
    </div>
@endif

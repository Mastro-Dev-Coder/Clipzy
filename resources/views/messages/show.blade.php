<x-layout :title="'Chat con ' . $recipient->name">
    @php
        $presenceOnline = $recipient->isOnline();
        $presenceLabel = $presenceOnline
            ? 'Online'
            : ($recipient->last_seen_at ? 'Visto ' . $recipient->last_seen_at->diffForHumans() : 'Offline');
        $lastMessageId = $messages->last()?->id ?? 0;
        $initialSince = now();
        if ($messages instanceof \Illuminate\Pagination\LengthAwarePaginator) {
            $initialSince = $messages->getCollection()->max('updated_at') ?? now();
        }
        $initialSinceIso = $initialSince->toIso8601String();
        $stickerFallbacks = [
            ['title' => 'Love', 'keywords' => 'love amore cuore', 'pack' => 'reactions', 'url' => asset('images/stickers/heart.svg')],
            ['title' => 'Fire', 'keywords' => 'fire fuoco hot wow', 'pack' => 'reactions', 'url' => asset('images/stickers/fire.svg')],
            ['title' => 'Wow', 'keywords' => 'wow sorpresa omg', 'pack' => 'reactions', 'url' => asset('images/stickers/wow.svg')],
            ['title' => 'LOL', 'keywords' => 'lol ahaha ridere divertente', 'pack' => 'mood', 'url' => asset('images/stickers/lol.svg')],
            ['title' => 'Star', 'keywords' => 'star stella fantastico', 'pack' => 'reactions', 'url' => asset('images/stickers/star.svg')],
            ['title' => 'Laugh', 'keywords' => 'laugh risata ridere haha', 'pack' => 'mood', 'url' => asset('images/stickers/laugh.svg')],
            ['title' => 'Sad', 'keywords' => 'sad triste piango', 'pack' => 'mood', 'url' => asset('images/stickers/sad.svg')],
            ['title' => 'Kiss', 'keywords' => 'kiss bacio', 'pack' => 'love', 'url' => asset('images/stickers/kiss.svg')],
            ['title' => 'Party', 'keywords' => 'party festa auguri', 'pack' => 'party', 'url' => asset('images/stickers/party.svg')],
            ['title' => 'Cool', 'keywords' => 'cool swag figo', 'pack' => 'mood', 'url' => asset('images/stickers/cool.svg')],
            ['title' => 'Clap', 'keywords' => 'clap applausi bravo', 'pack' => 'reactions', 'url' => asset('images/stickers/clap.svg')],
            ['title' => 'Cat', 'keywords' => 'cat gatto miao', 'pack' => 'mood', 'url' => asset('images/stickers/cat.svg')],
        ];
    @endphp
    <div data-chat-root data-message-upload-url="{{ route('messages.store', $recipient) }}"
        data-message-edit-url="{{ route('messages.edit', $recipient) }}"
        data-message-delete-url="{{ route('messages.delete', $recipient) }}"
        data-message-react-url="{{ route('messages.react', $recipient) }}"
        data-message-clear-url="{{ route('messages.clear', $recipient) }}"
        data-theme-url="{{ route('messages.theme', $recipient) }}"
        data-presence-url="{{ route('messages.presence', $recipient) }}"
        data-poll-url="{{ route('messages.poll', $recipient) }}"
        data-chat-me-id="{{ auth()->id() }}"
        data-chat-me-username="{{ auth()->user()->username }}"
        data-chat-other-username="{{ $recipient->username }}"
        data-sticker-fallbacks='@json($stickerFallbacks)'
        style="background: {{ $theme->backgroundCss() }};"
        class="chat-shell relative mx-auto flex h-[calc(100vh-7rem)] w-full max-w-5xl flex-col overflow-hidden rounded-3xl border border-white/10 shadow-2xl shadow-black/40">

        {{-- Header --}}
        <div class="chat-header flex shrink-0 items-center gap-3 border-b border-white/10 bg-[#141416]/65 px-4 py-3.5 backdrop-blur-xl sm:px-5">
            <a href="{{ route('messages.index') }}"
                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-zinc-400 transition-colors hover:bg-white/5 hover:text-white">
                <x-icon.solar name="chevron-left" class="h-5 w-5" />
            </a>
            <span data-story-avatar="{{ $recipient->id }}"
                class="relative flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-cyan-300 via-fuchsia-400 to-rose-500 text-xs font-bold text-white ring-2 ring-white/15 shadow-lg shadow-fuchsia-500/15">
                {{ $recipient->initials() }}
                <span data-presence-dot
                    class="absolute -bottom-0.5 -right-0.5 h-3 w-3 rounded-full ring-2 ring-[#141416] {{ $presenceOnline ? 'bg-emerald-400' : 'bg-zinc-600' }}"></span>
            </span>
            <div class="min-w-0 flex-1">
                <p class="truncate text-[13px] font-bold tracking-tight text-white">{{ '@' . $recipient->username }}</p>
                <p data-presence-label class="truncate text-[11px] font-medium {{ $presenceOnline ? 'text-emerald-400' : 'text-zinc-400' }}">{{ $presenceLabel }}</p>
            </div>
            <button type="button" data-chat-theme-btn aria-label="Personalizza chat"
                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-zinc-400 transition-colors hover:bg-white/5 hover:text-white">
                <x-icon.solar name="palette" class="h-5 w-5" />
            </button>
            <div class="relative shrink-0">
                <button type="button" data-chat-menu-btn aria-label="Opzioni chat"
                    class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-zinc-400 transition-colors hover:bg-white/5 hover:text-white">
                    <x-icon.solar name="menu-dots" class="h-5 w-5" />
                </button>
                <div data-chat-menu
                    class="absolute right-0 top-11 z-30 hidden w-52 overflow-hidden rounded-xl border border-white/10 bg-[#17171a]/95 p-1.5 shadow-xl shadow-black/40 backdrop-blur-xl">
                    <button type="button" data-chat-clear="me"
                        class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-xs font-semibold text-zinc-300 transition-colors hover:bg-white/5 hover:text-white">
                        <x-icon.solar name="trash" class="h-4 w-4 text-zinc-500" />
                        {{ __("chat.clear_me") }}
                    </button>
                    <button type="button" data-chat-clear="everyone"
                        class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-xs font-semibold text-rose-400 transition-colors hover:bg-rose-500/10">
                        <x-icon.solar name="trash" class="h-4 w-4" />
                        {{ __("chat.clear_all") }}
                    </button>
                </div>
            </div>
        </div>

        {{-- Theme panel --}}
        <div data-chat-theme-panel data-current-bg="{{ $theme->background_skin }}" data-current-skin="{{ $theme->message_skin }}"
            class="hidden shrink-0 border-b border-white/10 bg-[#0f0f11]/80 p-4 backdrop-blur-xl">
            <div class="mb-2 flex items-center justify-between">
                <p class="text-[11px] font-bold uppercase tracking-widest text-zinc-300">Personalizza chat</p>
                <span class="text-[10px] text-zinc-500">Visibile anche per {{ '@' . $recipient->username }}</span>
            </div>

            {{-- Live preview grande --}}
            <div data-theme-preview class="mb-3 overflow-hidden rounded-xl border border-white/10"
                style="background: {{ $theme->backgroundCss() }};">
                <div class="flex min-h-[104px] flex-col justify-end gap-1.5 p-3">
                    <div data-preview-bubble="other"
                        class="msg-bubble msg-other msg-other-{{ $theme->message_skin }} rounded-2xl rounded-bl-md px-3 py-2 text-xs">Ciao! 👋</div>
                    <div data-preview-bubble="own"
                        class="msg-bubble msg-own msg-own-{{ $theme->message_skin }} ml-auto rounded-2xl rounded-br-md px-3 py-2 text-xs">Ehi, tutto ok? 😊</div>
                </div>
                <div class="flex items-center justify-center gap-1 border-t border-white/10 bg-black/25 px-3 py-1.5 text-[10px] text-zinc-400">
                    Anteprima · Sfondo: <b class="text-zinc-200" data-preview-bg-name></b>
                    <span class="text-zinc-600">·</span>
                    Bolle: <b class="text-zinc-200" data-preview-skin-name></b>
                </div>
            </div>

            <p class="mb-2 text-[11px] font-semibold text-zinc-400">Sfondo</p>
            <div class="flex flex-wrap gap-2">
                @foreach (\App\Support\ChatSkins::backgrounds() as $id => $bg)
                    <button type="button" data-theme-bg="{{ $id }}" title="{{ $bg['name'] }}"
                        class="h-12 w-16 rounded-lg border-2 transition-transform hover:scale-105 {{ $theme->background_skin === $id ? 'border-white' : 'border-white/20' }}"
                        style="background: {{ $bg['css'] }};"></button>
                @endforeach
            </div>
            <p class="mb-2 mt-4 text-[11px] font-semibold text-zinc-400">{{ __('chat.bubbles') }}</p>
            <div class="flex flex-wrap gap-2">
                @foreach (\App\Support\ChatSkins::messageSkins() as $id => $skin)
                    <button type="button" data-theme-skin="{{ $id }}" title="{{ $skin['name'] }}"
                        class="flex h-12 w-20 flex-col justify-center gap-1 overflow-hidden rounded-lg border-2 px-2 transition-transform hover:scale-105 {{ $theme->message_skin === $id ? 'border-white' : 'border-white/20' }}">
                        <span class="msg-bubble-preview msg-own msg-own-{{ $id }} rounded-md px-1.5 py-0.5 text-[7px] leading-none">Ciao</span>
                        <span class="msg-bubble-preview msg-other msg-other-{{ $id }} self-end rounded-md px-1.5 py-0.5 text-[7px] leading-none">Ciao</span>
                    </button>
                @endforeach
            </div>

            <div class="mt-4 flex items-center gap-2">
                <button type="button" data-theme-save
                    class="flex-1 rounded-lg py-2.5 text-xs font-bold text-white transition-transform active:scale-[0.98]"
                    style="background: var(--accent-grad);">
                    {{ __("chat.save_theme") }}
                </button>
                <button type="button" data-theme-cancel
                    class="rounded-lg bg-white/10 px-4 py-2.5 text-xs font-semibold text-zinc-300 transition-colors hover:bg-white/20">
                    Annulla
                </button>
            </div>
        </div>

        {{-- Status banners --}}
        @if ($messagingStatus === 'pending_request')
            <div class="mt-4 flex shrink-0 items-center justify-between gap-3 rounded-xl border border-cyan-400/40 bg-cyan-500/10 p-3 text-sm text-cyan-200">
                <span>{{ __("chat.request_note") }}</span>
                <form method="POST" action="{{ route('messages.accept', $recipient) }}">@csrf
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-cyan-500/20 px-3 py-1.5 text-xs font-bold text-cyan-300 transition-colors hover:bg-cyan-500/30">
                        <x-icon.solar name="check-circle" class="h-3.5 w-3.5" />
                        Accetta
                    </button>
                </form>
            </div>
        @elseif ($messagingStatus === 'awaiting_acceptance')
            <div class="mt-4 flex shrink-0 items-center gap-2 rounded-xl border border-amber-400/40 bg-amber-500/10 p-3 text-sm text-amber-200">
                <x-icon.solar name="clock-circle" class="h-4 w-4" />
                Richiesta inviata. In attesa di accettazione.
            </div>
        @elseif ($messagingStatus === 'needs_request')
            <div class="mt-4 shrink-0 rounded-xl border border-white/10 bg-white/5 p-3 text-sm text-zinc-300">
                Invia una richiesta per chattare con <span class="font-semibold text-white">{{ '@' . $recipient->username }}</span>
            </div>
        @elseif ($messagingStatus === 'messages_disabled')
            <div class="mt-4 shrink-0 rounded-xl border border-white/10 bg-white/5 p-3 text-sm text-zinc-500">
                {{ __("chat.disabled_note", ["name" => $recipient->name]) }}
            </div>
        @endif

        @if ($unreadCount > 0 && $firstUnreadId)
            <button type="button" data-chat-unread-jump data-unread-id="{{ $firstUnreadId }}"
                class="absolute bottom-24 right-5 z-20 inline-flex items-center gap-2 rounded-full border border-cyan-300/30 bg-[#15171c]/90 px-3.5 py-2 text-xs font-bold text-cyan-200 shadow-[0_0_24px_rgba(34,211,238,.25)] backdrop-blur-xl transition hover:scale-105 hover:border-cyan-200/60">
                <x-icon.solar name="chevron-down" class="h-4 w-4" />
                {{ $unreadCount }} unread {{ $unreadCount === 1 ? 'message' : 'messages' }}
            </button>
        @endif

        {{-- Messages --}}
        <div id="chat-messages" data-chat-messages data-last-id="{{ $lastMessageId }}" data-since="{{ $initialSinceIso }}"
            class="chat-message-surface custom-scrollbar mt-3 flex-1 space-y-2.5 overflow-y-auto px-3 py-3 pr-2 scroll-smooth sm:px-5 sm:py-4">
            @forelse ($messages as $message)
                @php
                    $showDateDivider = $loop->first
                        || $message->created_at->toDateString() !== $messages[$loop->index - 1]->created_at->toDateString();
                    $isNewSender = $loop->first
                        || $messages[$loop->index - 1]->sender_id !== $message->sender_id;
                @endphp
                @include('messages.partials.message-row', [
                    'message' => $message,
                    'theme' => $theme,
                    'showDateDivider' => $showDateDivider,
                    'isNewSender' => $isNewSender,
                    'isUnread' => $firstUnreadId && $message->id >= $firstUnreadId && $message->sender_id !== auth()->id(),
                ])
            @empty
                <div class="flex h-full flex-col items-center justify-center py-12 text-zinc-500">
                    <span class="mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-white/[0.04]">
                        <x-icon.solar name="chat-round-dots" class="h-6 w-6 text-zinc-600" />
                    </span>
                    <p class="text-sm font-semibold text-zinc-400">{{ __('chat.none_yet') }}</p>
                    <p class="mt-1 text-xs text-zinc-600">Inizia la conversazione</p>
                </div>
            @endforelse
        </div>

        {{-- Composer --}}
        @if ($canMessage)
            <div class="chat-composer shrink-0 border-t border-white/10 bg-[#141416]/70 p-3.5 backdrop-blur-xl sm:p-4">
                <div data-chat-reply-strip class="mb-2 hidden items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-teal-400 to-orange-500 text-[9px] font-bold text-white"
                        data-reply-strip-avatar>{{ $recipient->initials() }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[11px] font-bold text-(--accent)" data-reply-strip-name>{{ __('chat.reply_to') }}</p>
                        <p class="truncate text-xs text-zinc-400" data-reply-strip-preview></p>
                    </div>
                    <button type="button" data-reply-cancel aria-label="Annulla risposta"
                        class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-zinc-400 transition-colors hover:bg-white/10 hover:text-white">
                        <x-icon.solar name="close-circle" class="h-4 w-4" />
                    </button>
                </div>

                <div data-chat-quick-stickers class="chat-share-strip mb-2 flex items-center gap-1 overflow-x-auto pb-1">
                    <div data-chat-quick-track class="flex shrink-0 cursor-grab select-none gap-1.5 overflow-x-auto pb-0.5 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"></div>
                    <div data-chat-share-tabs class="flex shrink-0 gap-1">
                        <button type="button" data-chat-share-tab="used" data-chat-quick-tab="used" class="chat-share-tab shrink-0 rounded-lg px-2.5 py-1.5 text-[10px] font-semibold">Più usati</button>
                        <button type="button" data-chat-share-tab="republished" class="chat-share-tab shrink-0 rounded-lg px-2.5 py-1.5 text-[10px] font-semibold">Ripubblicati</button>
                        <button type="button" data-chat-share-tab="videos" class="chat-share-tab shrink-0 rounded-lg px-2.5 py-1.5 text-[10px] font-semibold">{{ __('chat.shared_videos') }}</button>
                        <button type="button" data-chat-share-tab="media" class="chat-share-tab shrink-0 rounded-lg px-2.5 py-1.5 text-[10px] font-semibold">Media</button>
                        <button type="button" data-chat-share-tab="games" class="chat-share-tab shrink-0 rounded-lg px-2.5 py-1.5 text-[10px] font-semibold">Giochini</button>
                    </div>
                    <div class="hidden">
                        <div class="flex items-center gap-1.5">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-400">Sticker rapidi</span>
                            <span class="text-[10px] text-zinc-600">·</span>
                            <button type="button" data-chat-quick-tab="quick" class="rounded-full bg-white/10 px-2 py-0.5 text-[9px] font-semibold text-white">Rapidi</button>
                            <button type="button" data-chat-quick-tab="used" class="rounded-full px-2 py-0.5 text-[9px] font-semibold text-zinc-500 hover:bg-white/10 hover:text-white">Più usati</button>
                        </div>
                        <span class="text-[9px] text-zinc-600">Scorri →</span>
                    </div>
                </div>

                <div data-chat-games-panel class="mb-2 hidden flex-col items-stretch gap-2 overflow-hidden rounded-xl border border-white/10 bg-black/15 px-2.5 py-2">
                    <div data-chat-game-options class="flex w-full items-center gap-2 overflow-x-auto pb-0.5">
                    <div data-chat-game-preview class="flex min-w-[150px] shrink-0 items-center gap-2 rounded-lg border border-white/8 bg-white/5 px-2.5 py-2">
                        <span data-chat-game-icon class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/8 text-lg">✦</span>
                        <span class="min-w-0"><b data-chat-game-title class="block truncate text-[10px] text-white">Scegli un gioco</b><small data-chat-game-result class="block truncate text-[9px] text-zinc-500">Gioca e manda il risultato</small></span>
                        <button type="button" data-chat-game-play disabled class="ml-auto shrink-0 rounded-md bg-white/10 px-2 py-1 text-[9px] font-bold text-zinc-500 transition disabled:opacity-40">Gioca</button>
                    </div>
                    <button type="button" data-chat-game="dice" class="chat-game-option shrink-0 rounded-lg bg-white/7 px-2.5 py-1.5 text-[10px] font-semibold text-zinc-200 transition hover:bg-white/12">Dado</button>
                    <button type="button" data-chat-game="coin" class="chat-game-option shrink-0 rounded-lg bg-white/7 px-2.5 py-1.5 text-[10px] font-semibold text-zinc-200 transition hover:bg-white/12">Moneta</button>
                    <button type="button" data-chat-game="quiz" class="chat-game-option shrink-0 rounded-lg bg-white/7 px-2.5 py-1.5 text-[10px] font-semibold text-zinc-200 transition hover:bg-white/12">Quiz</button>
                    <button type="button" data-chat-game="wheel" class="chat-game-option shrink-0 rounded-lg bg-white/7 px-2.5 py-1.5 text-[10px] font-semibold text-zinc-200 transition hover:bg-white/12">Ruota</button>
                    <button type="button" data-chat-game="rps" class="chat-game-option shrink-0 rounded-lg bg-white/7 px-2.5 py-1.5 text-[10px] font-semibold text-zinc-200 transition hover:bg-white/12">Sfida</button>
                    <button type="button" data-chat-game="luck" class="chat-game-option shrink-0 rounded-lg bg-white/7 px-2.5 py-1.5 text-[10px] font-semibold text-zinc-200 transition hover:bg-white/12">Fortuna</button>
                    <button type="button" data-chat-game="color" class="chat-game-option shrink-0 rounded-lg bg-white/7 px-2.5 py-1.5 text-[10px] font-semibold text-zinc-200 transition hover:bg-white/12">Colore</button>
                    <button type="button" data-chat-game="truth" class="chat-game-option shrink-0 rounded-lg bg-white/7 px-2.5 py-1.5 text-[10px] font-semibold text-zinc-200 transition hover:bg-white/12">Vero o falso</button>
                    <button type="button" data-chat-game="slot" class="chat-game-option shrink-0 rounded-lg bg-white/7 px-2.5 py-1.5 text-[10px] font-semibold text-zinc-200 transition hover:bg-white/12">Slot</button>
                    </div>
                    <div data-chat-game-stage class="hidden w-full rounded-xl border border-white/8 bg-white/[0.035] p-3"></div>
                </div>

                @php
                    $messageCollection = $messages instanceof \Illuminate\Pagination\LengthAwarePaginator
                        ? $messages->getCollection()
                        : $messages;
                    $chatMedia = $messageCollection->filter(fn ($item) => in_array($item->type, ['image', 'gif'], true))->values()->take(24);
                @endphp
                <div data-chat-media-panel class="mb-2 hidden rounded-xl border border-white/10 bg-black/15 p-2.5">
                    <div class="mb-2 flex items-center justify-between gap-2">
                        <span class="text-[10px] font-semibold text-zinc-400">Media della chat</span>
                        <button type="button" data-chat-open-media-upload class="rounded-lg bg-white/8 px-2.5 py-1.5 text-[10px] font-semibold text-zinc-200 transition hover:bg-white/14">{{ __('common.upload') }}</button>
                    </div>
                    @if ($chatMedia->isNotEmpty())
                        <div class="grid max-h-40 grid-cols-5 gap-1.5 overflow-y-auto custom-scrollbar">
                            @foreach ($chatMedia as $media)
                                @php $mediaUrl = $media->type === 'image' ? $media->mediaUrl() : $media->gif_url; @endphp
                                <button type="button" data-chat-media-item data-media-url="{{ $mediaUrl }}" class="group relative aspect-square overflow-hidden rounded-lg border border-white/10 bg-white/5">
                                    <img src="{{ $mediaUrl }}" alt="Media" loading="lazy" class="h-full w-full object-cover transition duration-200 group-hover:scale-105">
                                    @if ($media->type === 'gif')
                                        <span class="absolute bottom-1 left-1 rounded bg-black/65 px-1 text-[8px] font-bold text-white">GIF</span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    @else
                        <p class="py-5 text-center text-[11px] text-zinc-500">{{ __('chat.no_media') }}</p>
                    @endif
                </div>

                <div data-chat-emoji-panel id="emoji-picker"
                    class="chat-picker hidden h-72 overflow-hidden rounded-xl border border-white/10 bg-[#1a1a1a]/95 backdrop-blur-xl"></div>

                <div data-chat-sticker-panel id="sticker-picker"
                    class="chat-picker hidden rounded-xl border border-white/10 bg-[#1a1a1a]/95 p-3 backdrop-blur-xl">
                    <div class="mb-2 flex items-center justify-between gap-2">
                        <p class="text-[11px] font-semibold text-zinc-300">{{ __("chat.animated_stickers") }}</p>
                        <span class="rounded-full bg-white/5 px-2 py-0.5 text-[9px] font-semibold uppercase tracking-wider text-zinc-500">TikTok style</span>
                    </div>
                    <input type="search" data-chat-sticker-search placeholder="{{ __("chat.sticker_ph") }}"
                        class="mb-2 w-full rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-xs text-white placeholder:text-zinc-500 focus:border-(--accent)/40 focus:outline-none">
                    <div data-chat-sticker-packs class="mb-2 flex gap-1 overflow-x-auto custom-scrollbar">
                        <button type="button" data-sticker-pack="all" class="rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-semibold text-white">{{ __('common.all') }}</button>
                        <button type="button" data-sticker-pack="cute" class="rounded-full px-2.5 py-1 text-[10px] font-semibold text-zinc-500 hover:bg-white/10 hover:text-white">Cute</button>
                        <button type="button" data-sticker-pack="kawaii" class="rounded-full px-2.5 py-1 text-[10px] font-semibold text-zinc-500 hover:bg-white/10 hover:text-white">Kawaii</button>
                        <button type="button" data-sticker-pack="animals" class="rounded-full px-2.5 py-1 text-[10px] font-semibold text-zinc-500 hover:bg-white/10 hover:text-white">Animali</button>
                        <button type="button" data-sticker-pack="love" class="rounded-full px-2.5 py-1 text-[10px] font-semibold text-zinc-500 hover:bg-white/10 hover:text-white">Love</button>
                        <button type="button" data-sticker-pack="tiktok" class="rounded-full px-2.5 py-1 text-[10px] font-semibold text-zinc-500 hover:bg-white/10 hover:text-white">TikTok</button>
                    </div>
                    <div data-chat-sticker-grid
                        class="custom-scrollbar grid max-h-64 grid-cols-6 gap-1.5 overflow-y-auto"></div>
                </div>

                <div data-chat-gif-panel id="gif-picker"
                    class="chat-picker hidden rounded-xl border border-white/10 bg-[#1a1a1a]/95 p-3 backdrop-blur-xl">
                    <div class="mb-2 flex gap-2">
                        <input type="text" data-chat-gif-search placeholder="{{ __("chat.gif_ph") }}"
                            class="flex-1 rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-xs text-white placeholder:text-zinc-500 focus:border-(--accent)/40 focus:outline-none">
                        <button type="button" data-chat-gif-search-btn
                            class="rounded-lg bg-white/10 px-3 py-1.5 text-xs text-zinc-400 transition-colors hover:bg-white/20">{{ __('common.search') }}</button>
                    </div>
                    <div data-chat-gif-results class="grid max-h-48 grid-cols-3 gap-2 overflow-y-auto custom-scrollbar"></div>
                </div>

                <div data-chat-reel-panel id="reel-picker"
                    class="chat-picker hidden rounded-xl border border-white/10 bg-[#1a1a1a]/95 p-3 backdrop-blur-xl">
                    <p class="mb-2 text-xs font-semibold text-zinc-400">I tuoi reel</p>
                    @if ($recentReels->isNotEmpty())
                        <div class="custom-scrollbar grid max-h-48 grid-cols-4 gap-2 overflow-y-auto">
                            @foreach ($recentReels as $reel)
                                <button type="button" data-chat-reel-item data-reel-id="{{ $reel->id }}" data-reel-title="{{ $reel->title }}"
                                    class="group relative overflow-hidden rounded-lg border border-white/10 transition-colors hover:border-(--accent)/50">
                                    <img src="{{ $reel->thumbnail_url }}" alt="{{ $reel->title }}" class="h-20 w-full object-cover"
                                        onerror="this.src='{{ asset('images/default-video-thumb.jpg') }}'; this.onerror=null;">
                                    <div class="absolute inset-0 flex items-center justify-center bg-black/40 opacity-0 transition-opacity group-hover:opacity-100">
                                        <x-icon.solar name="play" class="h-5 w-5 text-white" />
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-zinc-500">{{ __('chat.no_reels') }}</p>
                    @endif
                </div>

                <div data-chat-sticker-suggestions class="hidden items-center gap-2 overflow-x-auto border-t border-white/5 py-2 custom-scrollbar"></div>

                <form method="POST" action="{{ route('messages.store', $recipient) }}" class="mt-2 flex flex-col gap-2" id="message-form">
                    @csrf
                    <input type="hidden" name="reply_to_id" data-reply-input value="">
                    <div class="flex items-end gap-2">
                        <textarea name="body" id="msg-input" data-chat-input rows="1" autofocus
                            class="custom-scrollbar min-h-[42px] max-h-[120px] w-full resize-none rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 pr-10 text-sm text-white placeholder:text-zinc-500 focus:border-(--accent)/40 focus:outline-none focus:ring-1 focus:ring-(--accent)/20"
                            placeholder="{{ __("chat.write_ph") }}" style="scrollbar-width: none;"></textarea>

                        <div class="flex items-center gap-1">
                            <button type="button" data-chat-emoji-btn aria-label="Emoji"
                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-zinc-400 transition-colors hover:bg-white/5 hover:text-white">
                                <x-icon.solar name="smile" class="h-5 w-5" />
                            </button>
                            <button type="button" data-chat-gif-btn aria-label="GIF"
                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-[11px] font-bold text-zinc-400 transition-colors hover:bg-white/5 hover:text-white">
                                <x-icon.solar name="gallery" class="h-5 w-5" />
                            </button>
                            <button type="button" data-chat-sticker-btn aria-label="Sticker"
                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-[13px] text-zinc-400 transition-colors hover:bg-white/5 hover:text-white">
                                <x-icon.solar name="sparkles" class="h-5 w-5" />
                            </button>
                            <label
                                class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-xl text-zinc-400 transition-colors hover:bg-white/5 hover:text-white">
                                <x-icon.solar name="gallery" class="h-5 w-5" />
                                <input type="file" data-chat-media-upload name="media" accept="image/*"
                                    class="hidden" form="message-form">
                            </label>
                            <button type="button" data-chat-reel-btn aria-label="Reel"
                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-zinc-400 transition-colors hover:bg-white/5 hover:text-white">
                                <x-icon.solar name="video-frame" class="h-5 w-5" />
                            </button>
                            <button type="submit" aria-label="Invia"
                                data-chat-send-button
                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-white transition-transform active:scale-90"
                                style="background: var(--accent-grad)">
                                <x-icon.solar name="send" class="h-4.5 w-4.5" />
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        @elseif ($messagingStatus === 'needs_request')
            <div class="shrink-0 border-t border-white/10 bg-[#141416]/60 p-3 backdrop-blur-xl">
                <form method="POST" action="{{ route('messages.store', $recipient) }}" class="flex gap-2">
                    @csrf
                    <input type="text" name="body" placeholder="{{ __("chat.write_intro_ph") }}"
                        class="flex-1 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white placeholder:text-zinc-500 focus:border-amber-500/40 focus:outline-none">
                    <button type="submit"
                        class="rounded-xl bg-amber-500/15 px-5 py-2.5 text-sm font-bold text-amber-400 transition-colors hover:bg-amber-500/25 active:scale-95">
                        Invia richiesta
                    </button>
                </form>
            </div>
        @endif
    </div>

    <form method="POST" action="{{ route('messages.store', $recipient) }}" id="gif-form" class="hidden">
        @csrf
        <input type="hidden" name="type" value="gif">
        <input type="hidden" name="reply_to_id" data-reply-input value="">
        <input type="hidden" name="gif_url" id="gif-url-hidden">
        <input type="hidden" name="body" id="gif-body-hidden">
    </form>

    <form method="POST" action="{{ route('messages.store', $recipient) }}" id="reel-form" class="hidden">
        @csrf
        <input type="hidden" name="type" value="reel">
        <input type="hidden" name="reply_to_id" data-reply-input value="">
        <input type="hidden" name="reel_id" id="reel-id-hidden">
        <input type="hidden" name="body" id="reel-body-hidden">
    </form>

    <form method="POST" action="{{ route('messages.store', $recipient) }}" id="sticker-form" class="hidden">
        @csrf
        <input type="hidden" name="type" value="sticker">
        <input type="hidden" name="reply_to_id" data-reply-input value="">
        <input type="hidden" name="sticker" id="sticker-value-hidden">
        <input type="hidden" name="sticker_url" id="sticker-url-hidden">
    </form>
</x-layout>

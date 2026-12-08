<x-layout :title="__('common.msgs_page_title')">
    <div class="h-full overflow-y-auto custom-scrollbar px-6 py-6 space-y-6">
        @include('videos.partials.stories-strip')
        <div class="mx-auto max-w-4xl space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-white">{{ __('chat.title') }}</h1>
                    <p class="text-sm text-zinc-400">Chatta con la community</p>
                </div>
                <div class="flex items-center gap-2 text-sm text-zinc-400">
                    <x-icon.solar name="chat-round-dots" class="h-4 w-4" />
                    <span class="font-semibold text-zinc-300">{{ $conversations->count() }}</span>
                    conversazioni
                    @if ($unreadCount > 0)
                        <span class="ml-1 rounded-full bg-rose-500/15 px-2 py-0.5 text-xs font-bold text-rose-400">{{ $unreadCount }} non lette</span>
                    @endif
                </div>
            </div>

            @if ($requests->isNotEmpty())
                <div class="rounded-2xl border border-amber-500/20 bg-amber-500/5 p-5 backdrop-blur-xl">
                    <h2 class="mb-3 flex items-center gap-2 text-sm font-bold text-amber-400">
                        <x-icon.solar name="user-plus" class="h-4 w-4" />
                        Richieste messaggio
                    </h2>
                    <div class="space-y-2">
                        @foreach ($requests as $request)
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 p-3">
                                <a href="{{ route('messages.show', $request->requester) }}" class="flex items-center gap-3 min-w-0">
                                    <span data-story-avatar="{{ $request->requester->id }}" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-teal-400 to-orange-500 text-[10px] font-bold text-white">{{ $request->requester->initials() }}</span>
                                    <span class="min-w-0">
                                        <span class="block truncate text-sm font-semibold text-white">{{ '@' . $request->requester->username }}</span>
                                        <span class="block truncate text-xs text-zinc-500">{{ Str::limit($request->last_message ?: 'Vuole inviarti un messaggio', 72) }}</span>
                                    </span>
                                </a>
                                <form method="POST" action="{{ route('messages.accept', $request->requester) }}">@csrf
                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-amber-500/15 px-4 py-2 text-xs font-bold text-amber-400 hover:bg-amber-500/25 transition-colors active:scale-95">
                                        <x-icon.solar name="check-circle" class="h-3.5 w-3.5" />
                                        Accetta
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="space-y-1 rounded-2xl border border-white/10 bg-[#1a1a1a]/80 backdrop-blur-xl overflow-hidden">
                @forelse ($conversations as $conversation)
                    @php
                        $otherUser = $conversation->sender_id === auth()->id() ? $conversation->recipient : $conversation->sender;
                        $lastMsg = $conversation;
                        $isUnread = $lastMsg->recipient_id === auth()->id() && !$lastMsg->is_read;
                        $isOnline = $otherUser->isOnline();
                        $presenceText = $isOnline ? 'Online' : ($otherUser->last_seen_at ? 'Visto ' . $otherUser->last_seen_at->diffForHumans() : 'Offline');
                    @endphp
                    <a href="{{ route('messages.show', $otherUser) }}" class="flex items-center gap-3 p-4 hover:bg-white/5 transition-colors border-b border-white/10 last:border-b-0 {{ $isUnread ? 'bg-white/5' : '' }}">
                        <span data-story-avatar="{{ $otherUser->id }}" class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-teal-400 to-orange-500 text-xs font-bold text-white">
                            {{ $otherUser->initials() }}
                            <span data-presence-dot class="absolute -bottom-0.5 -right-0.5 h-3 w-3 rounded-full ring-2 ring-[#0f0f0f] {{ $isOnline ? 'bg-emerald-400' : 'bg-zinc-600' }}"></span>
                        </span>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-semibold {{ $isUnread ? 'text-white' : 'text-zinc-300' }}">{{ '@' . $otherUser->username }}</p>
                                <span class="text-[11px] text-zinc-500 shrink-0 ml-2">{{ $lastMsg->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-xs {{ $isUnread ? 'text-zinc-300 font-medium' : 'text-zinc-500' }} line-clamp-1 mt-0.5">
                                @if ($lastMsg->sender_id === auth()->id())<span class="text-zinc-500">Tu: </span>@endif
                                <span class="inline-flex items-center gap-1.5">
                                    @if ($lastMsg->type === 'image')
                                        <x-icon.solar name="gallery" class="h-3.5 w-3.5 shrink-0" /> Foto
                                    @elseif ($lastMsg->type === 'gif')
                                        <x-icon.solar name="gallery" class="h-3.5 w-3.5 shrink-0" /> GIF
                                    @elseif ($lastMsg->type === 'reel')
                                        <x-icon.solar name="video-frame" class="h-3.5 w-3.5 shrink-0" /> Reel
                                    @elseif ($lastMsg->type === 'story')
                                        <x-icon.solar name="chat-round" class="h-3.5 w-3.5 shrink-0" /> Risposta alla storia
                                    @else
                                        {{ $lastMsg->body }}
                                    @endif
                                </span>
                                @if (!$isUnread)
                                    <span class="ml-1.5 {{ $isOnline ? 'text-emerald-400' : 'text-zinc-600' }}">{{ $presenceText }}</span>
                                @endif
                            </p>
                        </div>
                    </a>
                @empty
                    <div class="flex flex-col items-center justify-center p-12 text-zinc-500">
                        <x-icon.solar name="chat-round-dots" class="mb-4 h-12 w-12 text-zinc-600" />
                        <p class="text-lg font-semibold text-zinc-400">{{ __('chat.none_conversations') }}</p>
                        <p class="text-sm mt-1 text-zinc-600">Inizia a seguire qualcuno per chattare</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layout>

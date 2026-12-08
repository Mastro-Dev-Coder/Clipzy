<x-layout :title="($live->title ?: 'Live') . ' · ' . \App\Models\AppSetting::get('site_name')">
    <section class="mx-auto max-w-[1360px]">

        @if ($live->status === 'live')
            <div class="grid gap-6 lg:grid-cols-[1fr_360px]">
                <div class="rounded-2xl border border-zinc-200/40 bg-white/80 dark:border-zinc-700/20 dark:bg-zinc-900/15 p-3 backdrop-blur-xl">
                    <div class="relative aspect-video overflow-hidden rounded-xl bg-zinc-100/80 dark:bg-zinc-800">
                        <video id="remote-video" autoplay playsinline class="h-full w-full object-cover"></video>
                        <div id="connecting-overlay" class="absolute inset-0 flex flex-col items-center justify-center bg-zinc-900/80">
                            <div class="flex items-center gap-3">
                                <span class="h-3 w-3 animate-ping rounded-full bg-rose-500"></span>
                                <span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Connessione allo streaming...</span>
                            </div>
                        </div>
                        <div id="live-indicator" class="absolute left-3 top-3 flex items-center gap-1.5 rounded-full bg-rose-500 px-2.5 py-1 text-xs font-bold text-white shadow-lg">
                            <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-white"></span>
                            LIVE
                        </div>
                        <div id="viewer-badge" class="absolute right-3 top-3 flex items-center gap-1 rounded-full bg-black/60 px-2.5 py-1 text-xs font-medium text-white backdrop-blur-sm">
                            <x-icon.solar name="eye" class="h-3.5 w-3.5" />
                            <span id="viewer-count">{{ number_format($live->viewers_count) }}</span>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center gap-3 px-1">
                        <a href="{{ route('profile.show', $live->user) }}" class="flex items-center gap-2.5">
                            <span data-story-avatar="{{ $live->user->id }}" class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-rose-400 to-pink-500 text-xs font-bold text-white shadow-sm">
                                {{ $live->user->initials() }}
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $live->user->username }}</p>
                                <p class="text-xs text-zinc-500">{{ $live->user->name }}</p>
                            </div>
                        </a>
                        @auth
                            @if (!auth()->user()->is($live->user))
                                <form method="POST" action="{{ route('follow.toggle', $live->user) }}" class="ml-auto" data-async-form
                                    data-follow-label-target="#live-follow-label"
                                    data-follow-off="bg-rose-500 hover:bg-rose-600 shadow-lg shadow-rose-500/20"
                                    data-follow-on="bg-white/10 hover:bg-white/[0.15]">@csrf
                                    <button type="submit"
                                        class="rounded-lg px-4 py-2 text-xs font-bold text-white transition-colors {{ $live->is_following_creator ?? false ? 'bg-white/10 hover:bg-white/[0.15]' : 'bg-rose-500 hover:bg-rose-600 shadow-lg shadow-rose-500/20' }}">
                                        <span id="live-follow-label">{{ $live->is_following_creator ?? false ? 'Following' : 'Subscribe' }}</span>
                                    </button>
                                </form>
                            @endif
                        @endauth
                    </div>

                    @if ($live->description)
                        <p class="mt-3 px-1 text-sm text-zinc-500 dark:text-zinc-400">{{ $live->description }}</p>
                    @endif

                    <div class="mt-4 flex items-center gap-2 border-t border-zinc-200/60 dark:border-zinc-700/20 pt-4">
                        <button id="like-btn" type="button" class="inline-flex h-9 items-center gap-1.5 rounded-full border border-zinc-200/60 bg-white/80 dark:border-zinc-600/35 dark:bg-zinc-800/40 px-3 text-xs font-medium text-zinc-700 dark:text-zinc-300 transition-colors hover:bg-zinc-100 dark:hover:bg-zinc-700/50">
                            <x-icon.solar name="heart" class="h-4 w-4" />
                            <span id="likes-count">{{ number_format($live->likes_count) }}</span>
                        </button>
                        <button type="button" class="inline-flex h-9 items-center gap-1.5 rounded-full border border-zinc-200/60 bg-white/80 dark:border-zinc-600/35 dark:bg-zinc-800/40 px-3 text-xs font-medium text-zinc-700 dark:text-zinc-300 transition-colors hover:bg-zinc-100 dark:hover:bg-zinc-700/50">
                            <x-icon.solar name="share" class="h-4 w-4" />
                            {{ __("common.share") }}
                        </button>
                    </div>
                </div>

                <div class="rounded-2xl border border-zinc-200/40 bg-white/80 dark:border-zinc-700/20 dark:bg-zinc-900/15 p-3 backdrop-blur-xl">
                    <div class="flex items-center justify-between border-b border-zinc-200/60 dark:border-zinc-700/20 pb-3">
                        <h2 class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">Chat in diretta</h2>
                        <span class="text-[11px] text-zinc-500">{{ __("live.viewers_badge", ["count" => number_format($live->viewers_count)]) }}</span>
                    </div>
                    <div id="chat-messages" class="flex h-[400px] flex-col gap-2 overflow-y-auto px-1 py-3">
                        <div class="flex items-center justify-center py-8 text-sm text-zinc-500">
                            <span>{{ __('live.chat_welcome') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="rounded-2xl border border-zinc-200/60 bg-white/80 dark:border-zinc-700/20 dark:bg-zinc-900/15 p-8 text-center backdrop-blur-xl">
                <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-zinc-100 dark:bg-zinc-800/40 text-zinc-500">
                    <x-icon.solar name="clock-circle" class="h-8 w-8" />
                </span>
                <h3 class="mt-4 text-lg font-semibold text-zinc-800 dark:text-zinc-100">{{ __('live.ended_badge') }}</h3>
                <p class="mt-1 text-sm text-zinc-500">
                    {{ __('live.ended_full', ['time' => $live->ended_at ? $live->ended_at->diffForHumans() : '']) }}
                    {{ __('live.viewers_watched', ['count' => $live->viewers_count]) }}
                </p>
                <div class="mt-6 flex items-center justify-center gap-4">
                    <a href="{{ route('live.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-zinc-200/60 bg-white/80 dark:border-zinc-600/30 dark:bg-zinc-800/40 px-4 py-2 text-sm font-medium text-zinc-700 dark:text-zinc-300 transition-colors hover:bg-zinc-100 dark:hover:bg-zinc-700/50">
                        <x-icon.solar name="play" class="h-4 w-4" />
                        Altre live
                    </a>
                    @auth
                        <a href="{{ route('live.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-rose-500 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-rose-600">
                            <x-icon.solar name="play" class="h-4 w-4" />
                            Inizia una live
                        </a>
                    @endauth
                </div>
            </div>
        @endif
    </section>

    @if ($live->status === 'live')
    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const remoteVideo = document.getElementById('remote-video');
        const connectingOverlay = document.getElementById('connecting-overlay');
        const viewerCount = document.getElementById('viewer-count');
        const likeBtn = document.getElementById('like-btn');
        const likesCount = document.getElementById('likes-count');
        const liveId = {{ $live->id }};
        let peerConnection = null;
        let viewerId = 'viewer_' + Math.random().toString(36).substr(2, 9);

        async function connectToStream() {
            const config = {
                iceServers: [
                    { urls: 'stun:stun.l.google.com:19302' },
                    { urls: 'stun:stun1.l.google.com:19302' }
                ]
            };

            peerConnection = new RTCPeerConnection(config);

            peerConnection.ontrack = function(event) {
                if (event.streams && event.streams[0]) {
                    remoteVideo.srcObject = event.streams[0];
                    connectingOverlay.classList.add('hidden');
                }
            };

            peerConnection.onicecandidate = async (event) => {
                if (event.candidate) {
                    await fetch(`/live/${liveId}/signal`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            type: 'ice',
                            data: JSON.stringify(event.candidate),
                            viewer_id: viewerId
                        })
                    });
                }
            };

            // Get the broadcaster's offer
            try {
                const offerRes = await fetch(`/live/${liveId}/signal?type=offer`);
                const offerData = await offerRes.json();

                if (offerData) {
                    const offer = typeof offerData === 'string' ? JSON.parse(offerData) : offerData;
                    if (offer && offer.type === 'offer') {
                        await peerConnection.setRemoteDescription(new RTCSessionDescription(offer));
                        const answer = await peerConnection.createAnswer();
                        await peerConnection.setLocalDescription(answer);

                        await fetch(`/live/${liveId}/signal`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                type: 'answer',
                                data: JSON.stringify(peerConnection.localDescription),
                                viewer_id: viewerId
                            })
                        });

                        // Poll for ICE candidates from broadcaster
                        pollIceCandidates();
                    }
                }
            } catch (e) {
                console.error('WebRTC connection error:', e);
                connectingOverlay.innerHTML = `
                    <div class="flex flex-col items-center gap-3 text-zinc-500">
                        <x-icon.solar name="close-circle" class="h-10 w-10" />
                        <span class="text-sm">Impossibile connettersi allo streaming</span>
                        <button onclick="location.reload()" class="rounded-lg bg-zinc-800 px-4 py-2 text-xs font-medium text-zinc-700 dark:text-zinc-300">Riprova</button>
                    </div>
                `;
            }
        }

        async function pollIceCandidates() {
            const interval = setInterval(async () => {
                try {
                    const res = await fetch(`/live/${liveId}/signal?type=ice&viewer_id=${viewerId}`);
                    const candidates = await res.json();
                    if (Array.isArray(candidates)) {
                        for (const candidateData of candidates) {
                            if (typeof candidateData === 'string') {
                                try {
                                    const candidate = JSON.parse(candidateData);
                                    if (candidate && candidate.candidate) {
                                        await peerConnection.addIceCandidate(new RTCIceCandidate(candidate));
                                    }
                                } catch (e) {}
                            }
                        }
                    }
                } catch (e) {}
            }, 2000);

            // Stop polling after 30 seconds or when connected
            setTimeout(() => clearInterval(interval), 30000);
        }

        // Heartbeat for viewer count
        setInterval(async () => {
            try {
                const res = await fetch(`/live/${liveId}/heartbeat`);
                const data = await res.json();
                viewerCount.textContent = data.viewers || '0';
            } catch (e) {}
        }, 5000);

        likeBtn.addEventListener('click', async function() {
            try {
                const res = await fetch(`/live/${liveId}/like`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                });
                const data = await res.json();
                likesCount.textContent = data.likes || '0';
            } catch (e) {}
        });

        connectToStream();
    });
    </script>
    @endpush
    @endif
</x-layout>

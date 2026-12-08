@php
    $video = $videos->first() ?? null;
@endphp

<x-layout :title="\App\Models\AppSetting::get('site_name')">
    @if ($video)
        <div data-feed class="h-full snap-y snap-mandatory overflow-y-auto scroll-smooth" data-feed-url="{{ route('home') }}" style="scrollbar-width:none; -ms-overflow-style:none;">
            <style>[data-feed]::-webkit-scrollbar { display: none; }</style>

            @foreach ($videos as $video)
            <article data-feed-row data-video-id="{{ $video->id }}" class="snap-start relative h-full w-full flex items-center justify-center">

                <div class="relative flex h-full max-h-[calc(100vh-100px)] w-full max-w-[1200px] items-center justify-center gap-6 px-8">

                    {{-- VIDEO PLAYER CENTRALE --}}
                    <div class="group/stage relative h-full w-full max-w-[480px] shrink-0 overflow-hidden rounded-2xl bg-black shadow-[0_25px_70px_rgba(0,0,0,0.45)] ring-1 ring-white/5" data-player-stage>
                        @if (($video->media_type ?? 'video') === 'video')
                            <video data-feed-video
                                class="h-full w-full object-cover"
                                playsinline loop preload="metadata" poster="{{ $video->thumbnail_url }}"
                                controlslist="nodownload noplaybackrate" disablepictureinpicture>
                                <source src="{{ $video->video_url }}" type="video/mp4" data-quality="auto">
                            </video>
                        @else
                            @php $items = $video->media_items ? (is_array($video->media_items) ? $video->media_items : [$video->video_path]) : [$video->video_path]; @endphp
                            <div class="relative h-full w-full bg-black" data-photo-carousel="{{ $video->id }}">
                                @foreach ($items as $idx => $item)
                                    <div class="absolute inset-0 flex items-center justify-center transition-opacity duration-500 {{ $idx === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}" data-carousel-slide="{{ $idx }}">
                                        <img src="{{ asset('storage/' . $item) }}" class="max-h-full max-w-full object-contain" loading="lazy" />
                                    </div>
                                @endforeach
                                @if (count($items) > 1)
                                    <button type="button" class="carousel-prev absolute left-3 top-1/2 z-30 -translate-y-1/2 flex h-9 w-9 items-center justify-center rounded-full bg-black/60 text-white/90 hover:bg-black/75 hover:text-white transition-all">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                    </button>
                                    <button type="button" class="carousel-next absolute right-3 top-1/2 z-30 -translate-y-1/2 flex h-9 w-9 items-center justify-center rounded-full bg-black/60 text-white/90 hover:bg-black/75 hover:text-white transition-all">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </button>
                                    <div class="absolute bottom-5 left-1/2 z-30 flex -translate-x-1/2 gap-2">
                                        @foreach ($items as $idx => $item)
                                            <button type="button" class="block rounded-full transition-all duration-300 {{ $idx === 0 ? 'bg-white h-2 w-2' : 'bg-white/40 h-1.5 w-1.5 hover:bg-white/60' }}" data-carousel-dot="{{ $idx }}"></button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endif

                        {{-- FULLSCREEN BUTTON --}}
                        <button type="button" class="absolute right-3 top-3 z-30 h-8 w-8 flex items-center justify-center rounded-full bg-black/45 text-white/90 hover:bg-black/60 transition" data-feed-control="fullscreen">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                        </button>

                        {{-- PLAY OVERLAY --}}
                        <button type="button" class="absolute left-1/2 top-1/2 z-30 hidden h-16 w-16 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-black/55 text-white" data-feed-overlay-play aria-label="Riproduci reel">
                            <svg class="h-8 w-8" viewBox="0 0 24 24" data-overlay-icon="play">
                                <path fill="currentColor" d="M9.5 14.5v-5l5 2.5l-5 2.5Z" />
                                <path fill="currentColor" fill-rule="evenodd" d="M12 21.25a9.25 9.25 0 1 0 0-18.5a9.25 9.25 0 0 0 0 18.5ZM19.75 12a7.75 7.75 0 1 1-15.5 0a7.75 7.75 0 0 1 15.5 0Z" clip-rule="evenodd" opacity=".5" />
                            </svg>
                            <svg class="hidden h-8 w-8" viewBox="0 0 24 24" data-overlay-icon="pause">
                                <path fill="currentColor" d="M9 8.25a.75.75 0 0 1 .75.75v6a.75.75 0 0 1-1.5 0V9A.75.75 0 0 1 9 8.25Zm6 0a.75.75 0 0 1 .75.75v6a.75.75 0 0 1-1.5 0V9a.75.75 0 0 1 .75-.75Z" />
                                <path fill="currentColor" fill-rule="evenodd" d="M12 21.25a9.25 9.25 0 1 0 0-18.5a9.25 9.25 0 0 0 0 18.5ZM19.75 12a7.75 7.75 0 1 1-15.5 0a7.75 7.75 0 0 1 15.5 0Z" clip-rule="evenodd" opacity=".5" />
                            </svg>
                        </button>

                        {{-- RIPUBBLICA: chip "Ripubblicato" + icona ripubblica/rimuovi (in basso a sinistra) --}}
                        @php
                            $viewerUser = auth()->user();
                            $overlayCount = $video->repost_overlay['count'] ?? 0;
                        @endphp
                        @if (($video->media_type ?? 'video') === 'video' && ($viewerUser || $overlayCount > 0))
                            <div class="absolute bottom-20 left-3 z-30 flex items-center gap-2.5">
                                <button type="button" data-repost-overlay
                                    data-repost-modal="repost-modal-{{ $video->id }}"
                                    class="{{ $overlayCount > 0 ? 'flex' : 'hidden' }} items-center gap-2.5 rounded-full border border-white/10 bg-black/45 py-1.5 pl-1.5 pr-3.5 text-white shadow-lg backdrop-blur-md transition hover:bg-black/60"
                                    aria-label="{{ __("feed.repost_who_aria") }}">
                                    <span data-repost-avatars class="flex -space-x-2">
                                        @foreach (array_slice($video->repost_overlay['avatars'] ?? [], 0, 4) as $avatar)
                                            <span class="h-6 w-6 overflow-hidden rounded-full ring-2 ring-black/70">
                                                @if ($avatar['url'])
                                                    <img src="{{ $avatar['url'] }}" class="h-full w-full object-cover" />
                                                @else
                                                    <span
                                                        class="flex h-full w-full items-center justify-center bg-gradient-to-br from-cyan-400 to-rose-500 text-[8px] font-bold text-white">{{ $avatar['initials'] }}</span>
                                                @endif
                                            </span>
                                        @endforeach
                                    </span>
                                    <span class="text-left leading-tight">
                                        <span data-repost-label
                                            class="block max-w-[160px] truncate text-[11px] font-semibold text-white">{{ $video->repost_overlay['label'] ?? '' }}</span>
                                        <span class="block text-[10px] text-white/60">Ripubblicato</span>
                                    </span>
                                </button>
                                @if ($viewerUser)
                                    <form method="POST" action="{{ route('videos.repost', $video) }}"
                                        data-async-form data-count-target="[data-repost-count='{{ $video->id }}']"
                                        class="shrink-0"
                                        data-repost-tastino>
                                        @csrf
                                        <button type="submit"
                                            aria-label="{{ $video->is_reposted ? __('feed.unrepost') : __('feed.repost') }}"
                                            title="{{ $video->is_reposted ? __('feed.unrepost') : __('feed.repost') }}"
                                            class="flex h-9 w-9 items-center justify-center rounded-full border shadow-lg backdrop-blur-md transition active:scale-90 {{ $video->is_reposted ? 'border-(--accent)/60 bg-(--accent)/25 text-(--accent) hover:bg-(--accent)/35' : 'border-white/10 bg-black/45 text-white hover:bg-black/70' }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                                viewBox="0 0 24 24">
                                                <g fill="none" stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="1.6">
                                                    <path d="M17 3l4 4-4 4" />
                                                    <path d="M21 7H8.5a4 4 0 0 0-4 4v1" />
                                                    <path d="M7 21l-4-4 4-4" />
                                                    <path d="M3 17h12.5a4 4 0 0 0 4-4v-1" />
                                                </g>
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif

                        {{-- DESCRIZIONE SOVRAPPOSTA AL VIDEO --}}
                        <div class="absolute inset-x-3 bottom-14 z-20 text-[13px] leading-5 text-white drop-shadow-lg">
                            <span class="font-bold mr-2">{{ $video->user->username }}</span>
                            {{ \Illuminate\Support\Str::limit($video->description ?: $video->title, 90) }}
                        </div>

                        {{-- LIKE PARTICLES --}}
                        <div class="pointer-events-none absolute inset-0 z-30 overflow-hidden" data-feed-like-burst></div>

                        {{-- BARRA PROGRESSO SOTTO AL VIDEO (solo per video) --}}
                        @if (($video->media_type ?? 'video') === 'video')
                        <div class="absolute bottom-0 inset-x-0 z-20">
                            <div class="flex items-center gap-2 bg-black/40 backdrop-blur-sm px-3 py-2">
                                <button type="button" class="text-white/80 hover:text-white transition shrink-0" data-feed-control="play" aria-label="Metti in pausa">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" data-play-icon="pause">
                                        <path fill="currentColor" d="M9 8.25a.75.75 0 0 1 .75.75v6a.75.75 0 0 1-1.5 0V9A.75.75 0 0 1 9 8.25Zm6 0a.75.75 0 0 1 .75.75v6a.75.75 0 0 1-1.5 0V9a.75.75 0 0 1 .75-.75Z" />
                                        <path fill="currentColor" fill-rule="evenodd" d="M12 21.25a9.25 9.25 0 1 0 0-18.5a9.25 9.25 0 0 0 0 18.5ZM19.75 12a7.75 7.75 0 1 1-15.5 0a7.75 7.75 0 0 1 15.5 0Z" clip-rule="evenodd" opacity=".5" />
                                    </svg>
                                    <svg class="hidden h-4 w-4" viewBox="0 0 24 24" data-play-icon="play">
                                        <path fill="currentColor" d="M9.5 14.5v-5l5 2.5l-5 2.5Z" />
                                        <path fill="currentColor" fill-rule="evenodd" d="M12 21.25a9.25 9.25 0 1 0 0-18.5a9.25 9.25 0 0 0 0 18.5ZM19.75 12a7.75 7.75 0 1 1-15.5 0a7.75 7.75 0 0 1 15.5 0Z" clip-rule="evenodd" opacity=".5" />
                                    </svg>
                                </button>
                                <input type="range" min="0" max="100" value="0"
                                    class="h-1 flex-1 appearance-none rounded-full bg-white/30 cursor-pointer [&::-webkit-slider-thumb]:h-3 [&::-webkit-slider-thumb]:w-3 [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-white"
                                    data-feed-progress>
                                <span class="text-[11px] font-medium text-white/70 whitespace-nowrap shrink-0"><span data-feed-time>00:00</span> / <span data-feed-duration>{{ sprintf('%02d:%02d', floor(($video->duration ?? 40) / 60), ($video->duration ?? 40) % 60) }}</span></span>
                            </div>
                        </div>
                        @endif
                    </div>

                    {{-- CONTROLLI VERTICALI --}}
                    <div class="flex flex-col items-center gap-3 shrink-0">
                        <button type="button" class="h-10 w-10 flex items-center justify-center rounded-full bg-black/40 border border-white/10 text-white/80 backdrop-blur-sm hover:bg-white/10 hover:text-white transition" data-feed-control="prev">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                        </button>
                        <button type="button" class="h-10 w-10 flex items-center justify-center rounded-full bg-black/40 border border-white/10 text-white/80 backdrop-blur-sm hover:bg-white/10 hover:text-white transition" data-feed-control="next">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="rounded-full bg-black/40 border border-white/10 p-1.5 backdrop-blur-sm">
                            <input type="range" min="0" max="100" value="65" data-feed-volume
                                class="h-20 w-1.5 cursor-pointer accent-white bg-white/20 rounded-full" style="writing-mode:vertical-lr;direction:rtl">
                        </div>
                        <button type="button" class="h-10 w-10 flex items-center justify-center rounded-full bg-black/40 border border-white/10 text-white/80 backdrop-blur-sm hover:bg-white/10 hover:text-white transition" data-feed-control="mute" aria-label="Volume: Muto">
                            <span class="sr-only" data-volume-icon-label>Muto</span>
                            @include('videos.partials.volume-icons')
                        </button>
                    </div>

                    {{-- SIDEBAR DESTRA: AUTORE + AZIONI + COMMENTI --}}
                    <div class="h-full w-[340px] flex flex-col rounded-2xl border border-white/10 bg-[#1a1a1a]/95 backdrop-blur-xl overflow-hidden shadow-2xl">

                        {{-- HEADER CREATORE --}}
                        <div class="flex items-start justify-between px-4 py-3 border-b border-white/10">
                            <div class="flex items-start gap-3 min-w-0">
                                <div data-story-avatar="{{ $video->user->id }}" class="h-10 w-10 shrink-0 rounded-full overflow-hidden bg-white/10">
                                    @if ($video->user->avatar_path)
                                        <img src="{{ asset('storage/' . $video->user->avatar_path) }}" class="h-full w-full object-cover" />
                                    @else
                                        <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-cyan-400 to-rose-500 text-xs font-bold text-white">{{ $video->user->initials() }}</div>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[15px] font-bold text-white leading-tight truncate">{{ $video->user->username }}</p>
                                    <p class="text-[12px] text-zinc-400 mt-0.5 truncate">{{ '@' . $video->user->username }} · {{ optional($video->published_at)->diffForHumans() }}</p>
                                    <p class="text-[13px] text-zinc-300 mt-1.5 leading-snug line-clamp-2">{{ \Illuminate\Support\Str::limit($video->description ?: $video->title, 80) }}</p>
                                    @if ($video->relationLoaded('tags') && $video->tags->isNotEmpty())
                                        <div class="mt-1 flex flex-wrap gap-1 text-[12px] text-sky-400">
                                            @foreach ($video->tags as $tag)<span>#{{ $tag->name }}</span>@endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @auth
                                @if (!auth()->user()->is($video->user))
                                    <form method="POST" action="{{ route('follow.toggle', $video->user) }}" data-async-form data-follow-label-target="[data-follow-label='{{ $video->id }}']" data-follow-off="bg-rose-500 hover:bg-rose-600 shadow-lg shadow-rose-500/20" data-follow-on="bg-white/10 hover:bg-white/[0.15]">@csrf
                                        <button type="submit" class="shrink-0 rounded-lg px-4 py-1.5 text-xs font-bold text-white transition {{ $video->is_following_creator ? 'bg-white/10 hover:bg-white/[0.15]' : 'bg-rose-500 hover:bg-rose-600 shadow-lg shadow-rose-500/20' }}">
                                            <span data-follow-label="{{ $video->id }}">{{ $video->is_following_creator ? __('feed.following_label') : __('feed.subscribe_label') }}</span>
                                        </button>
                                    </form>
                                @endif
                            @endauth
                        </div>

                        {{-- GRIGLIA AZIONI --}}
                        <div class="grid grid-cols-6 gap-1.5 px-4 py-3 border-b border-white/10">
                            <form method="POST" action="{{ route('videos.like', $video) }}" data-async-form data-count-target="[data-like-count='{{ $video->id }}']" data-like-form>@csrf
                                <button type="submit" data-like-button class="w-full flex flex-col items-center gap-0.5 rounded-xl py-2 transition active:scale-90 {{ $video->is_liked ? 'text-rose-500' : 'text-white hover:text-rose-400' }}" aria-pressed="{{ $video->is_liked ? 'true' : 'false' }}" aria-label="Mi piace">
                                    <svg class="h-6 w-6" fill="{{ $video->is_liked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                    <span class="text-[11px] font-semibold" data-like-count="{{ $video->id }}">{{ number_format($video->likes_count) }}</span>
                                </button>
                            </form>
                            <button type="button" class="w-full flex flex-col items-center gap-0.5 rounded-xl py-2 text-white hover:text-sky-400 transition">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                <span class="text-[11px] font-semibold">{{ number_format($video->comments_count) }}</span>
                            </button>
                            <form method="POST" action="{{ route('videos.repost', $video) }}" data-async-form data-count-target="[data-repost-count='{{ $video->id }}']">@csrf
                                <button type="submit" data-repost-button class="w-full flex flex-col items-center gap-0.5 rounded-xl py-2 transition active:scale-90 {{ $video->is_reposted ? 'text-(--accent)' : 'text-white hover:text-(--accent)' }}" aria-pressed="{{ $video->is_reposted ? 'true' : 'false' }}" aria-label="Ripubblica">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 3l4 4-4 4"/><path d="M21 7H8.5a4 4 0 0 0-4 4v1"/><path d="M7 21l-4-4 4-4"/><path d="M3 17h12.5a4 4 0 0 0 4-4v-1"/></svg>
                                    <span class="text-[11px] font-semibold" data-repost-count="{{ $video->id }}">{{ number_format($video->reposts_count) }}</span>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('videos.save', $video) }}" data-async-form data-count-target="[data-save-count='{{ $video->id }}']">@csrf
                                <button type="submit" data-save-button class="w-full flex flex-col items-center gap-0.5 rounded-xl py-2 transition active:scale-90 {{ $video->is_saved ? 'text-yellow-400' : 'text-white hover:text-yellow-400' }}" aria-pressed="{{ $video->is_saved ? 'true' : 'false' }}" aria-label="Salva">
                                    <svg class="h-6 w-6" fill="{{ $video->is_saved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                                    <span class="text-[11px] font-semibold" data-save-count="{{ $video->id }}">{{ number_format($video->saves_count) }}</span>
                                </button>
                            </form>
                            <button type="button" class="w-full flex flex-col items-center gap-0.5 rounded-xl py-2 text-white hover:text-sky-400 transition" data-share-modal="1" data-share-video-id="{{ $video->id }}" data-share-url="{{ route('videos.show', $video) }}" data-share-title="{{ $video->title }}" data-share-thumb="{{ $video->thumbnail_url }}">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                                <span class="text-[11px] font-semibold">{{ number_format($video->shares_count) }}</span>
                            </button>
                            <button type="button" class="w-full flex flex-col items-center gap-0.5 rounded-xl py-2 text-white hover:text-zinc-300 transition" data-more-menu-target="more-menu-{{ $video->id }}" aria-label="Altro">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/></svg>
                                <span class="text-[11px] font-medium">Altro</span>
                            </button>
                        </div>

                        {{-- SEZIONE COMMENTI --}}
                        <div class="flex-1 min-h-0">
                            <livewire:comment-section :video="$video" wire:key="comments-{{ $video->id }}" />
                        </div>
                    </div>

                    {{-- MENU ALTRO --}}
                    @include('videos.partials.more-menu', [
                        'video' => $video,
                        'shareUrl' => route('videos.show', $video),
                        'moreMenuPosition' => 'absolute right-4 top-24 z-50',
                    ])

                </div>

                {{-- MODAL SEGNALAZIONE --}}
                @include('videos.partials.report-modal', ['video' => $video])

                {{-- MODAL RIPUBBLICAZIONI --}}
                <div id="repost-modal-{{ $video->id }}" data-repost-dialog
                    class="fixed inset-0 z-[105] hidden items-center justify-center bg-black/60 backdrop-blur-sm"
                    onclick="if (event.target === this) { this.classList.add('hidden'); this.classList.remove('flex'); }">
                    <div
                        class="flex max-h-[82vh] w-full max-w-md flex-col overflow-hidden rounded-2xl border border-white/[0.1] bg-[#161616]/95 shadow-2xl backdrop-blur-2xl"
                        onclick="event.stopPropagation()">
                        <div class="flex items-center justify-between border-b border-white/[0.06] px-5 py-4">
                            <div>
                                <h3 class="text-[15px] font-bold text-white">Ripubblicazioni</h3>
                                <p class="text-[11px] text-zinc-500">{{ __("feed.reposts_count_text", ["count" => $video->reposts_count]) }}</p>
                            </div>
                            <button type="button" data-close-repost-modal
                                class="flex h-8 w-8 items-center justify-center rounded-full text-zinc-400 transition hover:bg-white/[0.06] hover:text-white"
                                aria-label="Chiudi">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                    <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.6">
                                        <path d="m6 6 12 12M18 6 6 18" />
                                    </g>
                                </svg>
                            </button>
                        </div>
                        <div class="min-h-0 flex-1 overflow-y-auto px-4">
                            <livewire:video-reposts :video="$video" wire:key="reposts-{{ $video->id }}" />
                        </div>
                    </div>
                </div>

            </article>
            @endforeach

            <article class="snap-start h-full w-full"></article>
        </div>
    @else
        <div class="flex h-full items-center justify-center text-zinc-500">
            <div class="text-center">
                <svg class="mx-auto h-16 w-16 text-zinc-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                <p class="text-lg font-semibold text-zinc-400">{{ __('feed.empty_title') }}</p>
                <p class="text-sm text-zinc-600 mt-1">{{ __('feed.empty_hint') }}</p>
            </div>
        </div>
    @endif

    @include('videos.partials.share-modal')
</x-layout>

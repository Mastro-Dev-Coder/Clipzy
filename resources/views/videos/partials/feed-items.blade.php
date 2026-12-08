@forelse ($videos as $video)
    <article data-feed-row data-video-id="{{ $video->id }}"
        class="snap-start relative flex h-[calc(100vh-126px)] items-center justify-center">
        {{-- SFONDO BLUR DELLA COLONNA VIDEO --}}
        @if (($video->media_type ?? 'video') === 'video')
            <div class="absolute inset-0 -z-10 overflow-hidden">
                <div class="absolute inset-0 scale-110 bg-cover bg-center opacity-15 blur-[120px] saturate-[0.5]"
                    style="background-image:url('{{ $video->thumbnail_url }}');"></div>
                <div class="absolute inset-0 bg-gradient-to-b from-black/85 via-black/60 to-black/85"></div>
            </div>
        @endif

        {{-- CONTENITORE PRINCIPALE A 3 COLONNE (Video, Controlli, Sidebar Commenti) --}}
        <div
            class="relative flex h-full max-h-[calc(100vh-100px)] w-full max-w-[900px] items-center justify-center gap-2 px-4">

            {{-- 1. COLONNA VIDEO PLAYER --}}
            <div class="group/stage relative h-full w-full max-w-[340px] shrink-0 overflow-hidden rounded-2xl bg-black shadow-[0_20px_60px_rgba(0,0,0,0.35)]"
                data-player-stage data-photo-reveal>

                @if (($video->media_type ?? 'video') === 'video')
                    <video data-feed-video
                        class="h-full w-full object-cover"
                        playsinline autoplay loop preload="metadata" poster="{{ $video->thumbnail_url }}"
                        controlslist="nodownload noplaybackrate" disablepictureinpicture>
                        <source src="{{ $video->video_url }}" type="video/mp4" data-quality="auto">
                    </video>
                @else
                    @php $items = $video->media_items ? (is_array($video->media_items) ? $video->media_items : [$video->video_path]) : [$video->video_path]; @endphp
                    <div class="relative h-full w-full bg-black" data-photo-carousel="{{ $video->id }}">
                        @foreach ($items as $idx => $item)
                            <div class="carousel-slide absolute inset-0 flex items-center justify-center transition-opacity duration-500 ease-in-out {{ $idx === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}"
                                data-carousel-slide="{{ $idx }}">
                                <img src="{{ asset('storage/' . $item) }}" alt=""
                                    class="max-h-full max-w-full object-contain" />
                            </div>
                        @endforeach
                        @if (count($items) > 1)
                            <button type="button"
                                class="carousel-prev absolute left-3 top-1/2 z-30 -translate-y-1/2 flex h-9 w-9 items-center justify-center rounded-full bg-black/60 text-white/90 hover:text-white hover:bg-black/75 transition-all">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <button type="button"
                                class="carousel-next absolute right-3 top-1/2 z-30 -translate-y-1/2 flex h-9 w-9 items-center justify-center rounded-full bg-black/60 text-white/90 hover:text-white hover:bg-black/75 transition-all">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                            <div class="absolute bottom-5 left-1/2 z-30 flex -translate-x-1/2 gap-2">
                                @foreach ($items as $idx => $item)
                                    <button type="button"
                                        class="block rounded-full transition-all duration-300 {{ $idx === 0 ? 'bg-white h-2 w-2' : 'bg-white/40 h-1.5 w-1.5 hover:bg-white/60' }}"
                                        data-carousel-dot="{{ $idx }}"></button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif

                {{-- OVERLAY E CONTROLLI VIDEO --}}
                @if (($video->media_type ?? 'video') === 'video')
                    <button type="button"
                        class="absolute right-3 top-3 z-30 inline-flex h-9 w-9 items-center justify-center rounded-full bg-black/45 text-white"
                        data-feed-control="fullscreen" aria-label="Fullscreen">
                        <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                        </svg>
                    </button>
                    @if ($video->orientation === 'horizontal')
                        <button type="button"
                            class="absolute bottom-16 left-1/2 z-30 flex -translate-x-1/2 items-center gap-2 rounded-full bg-black/55 py-2 pl-3 pr-4 text-[12px] font-semibold text-white backdrop-blur-md transition hover:bg-black/70 hover:scale-[1.03] active:scale-95 opacity-0 group-hover/stage:opacity-100 pointer-events-none group-hover/stage:pointer-events-auto"
                            data-feed-control="fullscreen" data-fullscreen-overlay aria-label="Guarda a schermo intero">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24">
                                <g fill="none" stroke="currentColor" stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="2">
                                    <path
                                        d="M4 9V5a1 1 0 011-1h4M20 9V5a1 1 0 00-1-1h-4M4 15v4a1 1 0 001 1h4M20 15v4a1 1 0 01-1 1h-4" />
                                </g>
                            </svg>
                            Schermo intero
                        </button>
                    @endif
                    <button type="button"
                        class="absolute left-1/2 top-1/2 z-30 hidden h-20 w-20 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-black/55 text-white"
                        data-feed-overlay-play>
                        <svg class="h-8 w-8" fill="currentColor" viewBox="0 0 24 24" data-overlay-icon="play">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M20.4086 9.35258C22.5305 10.5065 22.5305 13.4935 20.4086 14.6474L7.59662 21.6145C5.53435 22.736 3 21.2763 3 18.9671L3 5.0329C3 2.72368 5.53435 1.26402 7.59661 2.38548L20.4086 9.35258Z"
                                    stroke="currentColor" stroke-width="1.5"></path>
                            </g>
                        </svg>
                        <svg class="hidden h-8 w-8" fill="currentColor" viewBox="0 0 24 24" data-overlay-icon="pause">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M2 6C2 4.11438 2 3.17157 2.58579 2.58579C3.17157 2 4.11438 2 6 2C7.88562 2 8.82843 2 9.41421 2.58579C10 3.17157 10 4.11438 10 6V18C10 19.8856 10 20.8284 9.41421 21.4142C8.82843 22 7.88562 22 6 22C4.11438 22 3.17157 22 2.58579 21.4142C2 20.8284 2 19.8856 2 18V6Z"
                                    stroke="currentColor" stroke-width="1.5"></path>
                                <path opacity="0.5"
                                    d="M14 6C14 4.11438 14 3.17157 14.5858 2.58579C15.1716 2 16.1144 2 18 2C19.8856 2 20.8284 2 21.4142 2.58579C22 3.17157 22 4.11438 22 6V18C22 19.8856 22 20.8284 21.4142 21.4142C20.8284 22 19.8856 22 18 22C16.1144 22 15.1716 22 14.5858 21.4142C14 20.8284 14 19.8856 14 18V6Z"
                                    stroke="currentColor" stroke-width="1.5"></path>
                            </g>
                        </svg>
                    </button>

                    {{-- DESCRIZIONE E TIMELINE SOVRAPPOSTE --}}
                    <div class="absolute inset-x-3 bottom-3 z-30 px-1 py-1 text-white">
                        <div class="mb-2 text-[13px] leading-5 drop-shadow-lg">
                            <span class="font-bold text-white mr-2">{{ $video->user->username }}</span>
                            {{ \Illuminate\Support\Str::limit($video->description ?: $video->title, 90) }}
                        </div>
                        <div class="flex items-center gap-3">
                            <button type="button" class="flex h-8 w-8 items-center justify-center text-white"
                                data-feed-control="play">
                                @include('videos.partials.playback-icons', ['class' => 'h-4 w-4'])
                                <svg class="hidden h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M20.4086 9.35258C22.5305 10.5065 22.5305 13.4935 20.4086 14.6474L7.59662 21.6145C5.53435 22.736 3 21.2763 3 18.9671L3 5.0329C3 2.72368 5.53435 1.26402 7.59661 2.38548L20.4086 9.35258Z"
                                            stroke="currentColor" stroke-width="1.5"></path>
                                    </g>
                                </svg>
                                <svg class="hidden h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M2 6C2 4.11438 2 3.17157 2.58579 2.58579C3.17157 2 4.11438 2 6 2C7.88562 2 8.82843 2 9.41421 2.58579C10 3.17157 10 4.11438 10 6V18C10 19.8856 10 20.8284 9.41421 21.4142C8.82843 22 7.88562 22 6 22C4.11438 22 3.17157 22 2.58579 21.4142C2 20.8284 2 19.8856 2 18V6Z"
                                            stroke="currentColor" stroke-width="1.5"></path>
                                        <path opacity="0.5"
                                            d="M14 6C14 4.11438 14 3.17157 14.5858 2.58579C15.1716 2 16.1144 2 18 2C19.8856 2 20.8284 2 21.4142 2.58579C22 3.17157 22 4.11438 22 6V18C22 19.8856 22 20.8284 21.4142 21.4142C20.8284 22 19.8856 22 18 22C16.1144 22 15.1716 22 14.5858 21.4142C14 20.8284 14 19.8856 14 18V6Z"
                                            stroke="currentColor" stroke-width="1.5"></path>
                                    </g>
                                </svg>
                            </button>
                            <input type="range" min="0" max="100" value="0"
                                class="h-1.5 flex-1 appearance-none rounded-full bg-white/30 [&::-webkit-slider-thumb]:-mt-[4px] [&::-webkit-slider-thumb]:h-3.5 [&::-webkit-slider-thumb]:w-3.5 [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-white [&::-webkit-slider-runnable-track]:h-1.5 [&::-webkit-slider-runnable-track]:rounded-full [&::-webkit-slider-runnable-track]:bg-white/30"
                                data-feed-progress>
                            <div class="text-[12px] font-semibold text-zinc-100"><span data-feed-time>00:00</span> /
                                <span
                                    data-feed-duration>{{ sprintf('%02d:%02d', floor(($video->duration ?? 40) / 60), ($video->duration ?? 40) % 60) }}</span>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- CONTEXT MENU e PARTICELLE --}}
                <div class="pointer-events-none absolute inset-0 z-30 overflow-hidden" data-feed-like-burst></div>
                <template data-like-particle-template>
                    <div class="absolute flex items-center justify-center text-pink-400" data-like-particle>
                        <svg viewBox="0 0 24 24" class="h-14 w-14" fill="currentColor">
                            <path
                                d="M12 21s-6.7-4.3-9.2-8A5.6 5.6 0 0 1 12 5a5.6 5.6 0 0 1 9.2 8c-2.5 3.7-9.2 8-9.2 8z" />
                        </svg>
                    </div>
                </template>
                <div class="fixed z-[9999] hidden min-w-[220px] rounded-xl border border-white/[0.08] bg-zinc-900/95 p-1.5 text-sm text-zinc-200 shadow-2xl backdrop-blur-xl"
                    data-context-menu
                    data-save-url="{{ route('videos.save', $video) }}"
                    data-like-url="{{ route('videos.like', $video) }}"
                    data-repost-url="{{ route('videos.repost', $video) }}"
                    data-profile-url="{{ route('profile.show', $video->user) }}"
                    data-reel-url="{{ route('videos.show', $video) }}"
                    data-share-url="{{ route('videos.show', $video) }}"
                    data-is-saved="{{ $video->is_saved ? '1' : '0' }}"
                    data-is-liked="{{ $video->is_liked ? '1' : '0' }}"
                    data-is-reposted="{{ $video->is_reposted ? '1' : '0' }}"
                    data-likes-count="{{ $video->likes_count }}"
                    data-saves-count="{{ $video->saves_count }}"
                    data-reposts-count="{{ $video->reposts_count }}">
                    <button type="button" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left hover:bg-white/[0.06] transition-colors"
                        data-context-action="toggle-play">
                        <x-icon.solar name="play-circle" class="h-4 w-4 shrink-0" />
                        <span data-preview-label>{{ ($video->media_type ?? 'video') === 'video' ? __('feed.pause_label') : __('feed.play_label') }}</span>
                    </button>
                    <button type="button" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left hover:bg-white/[0.06] transition-colors"
                        data-context-action="toggle-mute">
                        <x-icon.solar name="volume-loud" class="h-4 w-4 shrink-0" />
                        <span data-mute-label>Disattiva audio</span>
                    </button>
                    <button type="button" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left hover:bg-white/[0.06] transition-colors"
                        data-context-action="cycle-speed">
                        <x-icon.solar name="repeat" class="h-4 w-4 shrink-0" />
                        <span>Velocità: <span data-speed-label>1x</span></span>
                    </button>

                    <div class="my-1 h-px bg-white/[0.06]"></div>

                    <button type="button" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left transition-colors {{ $video->is_liked ? 'bg-(--accent)/15 text-(--accent)' : 'hover:bg-white/[0.06]' }}"
                        data-context-action="toggle-like">
                        <x-icon.solar name="heart" class="h-4 w-4 shrink-0" />
                        <span data-like-label>{{ $video->is_liked ? __('feed.unlike_label') : __('feed.like_label') }}</span>
                        <span data-like-count-menu class="ml-auto text-xs text-white/40 tabular-nums">{{ $video->likes_count }}</span>
                    </button>
                    <button type="button" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left transition-colors {{ $video->is_saved ? 'bg-yellow-500/15 text-yellow-400' : 'hover:bg-white/[0.06]' }}"
                        data-context-action="toggle-save">
                        <x-icon.solar name="bookmark" class="h-4 w-4 shrink-0" />
                        <span data-save-label>{{ $video->is_saved ? __('feed.unsave_label') : __('feed.save_label') }}</span>
                        <span data-save-count-menu class="ml-auto text-xs text-white/40 tabular-nums">{{ $video->saves_count }}</span>
                    </button>
                    <button type="button" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left transition-colors {{ $video->is_reposted ? 'bg-(--accent)/15 text-(--accent)' : 'hover:bg-white/[0.06]' }}"
                        data-context-action="toggle-repost">
                        <x-icon.solar name="repeat" class="h-4 w-4 shrink-0" />
                        <span data-repost-label>{{ $video->is_reposted ? __('feed.unrepost') : __('feed.repost') }}</span>
                        <span data-repost-count-menu class="ml-auto text-xs text-white/40 tabular-nums">{{ $video->reposts_count }}</span>
                    </button>

                    <div class="my-1 h-px bg-white/[0.06]"></div>

                    <button type="button" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left hover:bg-white/[0.06] transition-colors"
                        data-context-action="toggle-autoscroll">
                        <x-icon.solar name="chevron-down" class="h-4 w-4 shrink-0" />
                        <span data-autoscroll-label>Scorrimento automatico: Off</span>
                    </button>

                    <div class="my-1 h-px bg-white/[0.06]"></div>

                    <button type="button" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left hover:bg-white/[0.06] transition-colors"
                        data-context-action="view-profile">
                        <x-icon.solar name="user" class="h-4 w-4 shrink-0" />
                        <span>Profilo di {{ '@' . $video->user->username }}</span>
                    </button>
                    <button type="button" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left hover:bg-white/[0.06] transition-colors"
                        data-context-action="fullscreen">
                        <x-icon.solar name="expand" class="h-4 w-4 shrink-0" />
                        <span>Schermo intero</span>
                    </button>
                </div>
            </div>

            {{-- 2. COLONNA CONTROLLI VERTICALI --}}
            <div class="hidden h-full flex-col items-center justify-center gap-2 xl:flex">
                <button type="button"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/20 bg-black/40 text-white/80 backdrop-blur-sm transition hover:bg-white/10 hover:text-white"
                    data-feed-control="panel-menu" aria-label="Menu">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <button type="button"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/20 bg-black/40 text-white/80 backdrop-blur-sm transition hover:bg-white/10 hover:text-white"
                    data-feed-control="prev" aria-label="Su">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                    </svg>
                </button>
                <button type="button"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/20 bg-black/40 text-white/80 backdrop-blur-sm transition hover:bg-white/10 hover:text-white"
                    data-feed-control="next" aria-label="Giu">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div class="mt-2 rounded-full border border-white/20 bg-black/40 p-1.5 backdrop-blur-md">
                    <input type="range" min="0" max="100" value="65" data-feed-volume
                        class="h-16 w-1.5 cursor-pointer accent-white bg-white/30 rounded-full" style="writing-mode:vertical-lr;direction:rtl">
                </div>
                <button type="button"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/20 bg-black/40 text-white/80 backdrop-blur-sm transition hover:bg-white/10 hover:text-white"
                    data-feed-control="mute" aria-label="Volume: Muto">
                    <span class="sr-only" data-volume-icon-label>Muto</span>
                    @include('videos.partials.volume-icons')
                </button>
            </div>

            {{-- 3. SIDEBAR COMMENTI (Trasparente con blur - Dynamic) --}}
            <div
                class="relative hidden h-full w-[320px] shrink-0 flex-col rounded-2xl border border-white/10 bg-black/40 p-4 shadow-2xl backdrop-blur-xl xl:flex overflow-hidden">

                <div class="flex items-start justify-between border-b border-white/10 pb-4">
                    <div class="flex items-start gap-3">
                        <div data-story-avatar="{{ $video->user->id }}"
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-cyan-400 to-rose-500 text-[10px] font-bold text-white">
                            @if ($video->user->avatar_path)
                                <img src="{{ asset('storage/' . $video->user->avatar_path) }}"
                                    class="h-full w-full rounded-full object-cover" />
                            @else
                                {{ $video->user->initials() }}
                            @endif
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <p class="text-base font-bold leading-none text-white">{{ $video->user->username }}
                                </p>
                                <p class="text-[11px] text-zinc-400">{{ '@' . $video->user->username }} ·
                                    {{ optional($video->published_at)->diffForHumans() }}</p>
                            </div>
                            <p class="mt-1.5 text-[13px] leading-5 text-zinc-300 line-clamp-2">
                                {{ \Illuminate\Support\Str::limit($video->description ?: $video->title, 70) }}</p>
                            @if ($video->relationLoaded('tags') && $video->tags->isNotEmpty())
                                <div class="mt-1 flex flex-wrap gap-1 text-[11px] text-sky-400">
                                    @foreach ($video->tags as $tag)
                                        <span>#{{ $tag->name }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                    @auth
                        @if (!auth()->user()->is($video->user))
                            <form method="POST" action="{{ route('follow.toggle', $video->user) }}" data-async-form
                                data-follow-label-target="[data-follow-label='{{ $video->id }}']"
                                data-follow-off="bg-rose-500 hover:bg-rose-600 shadow-sm shadow-rose-500/30"
                                data-follow-on="bg-white/10 hover:bg-white/[0.15]">@csrf
                                <button type="submit"
                                    class="rounded-lg px-4 py-1.5 text-xs font-bold text-white transition {{ $video->is_following_creator ? 'bg-white/10 hover:bg-white/[0.15]' : 'bg-rose-500 hover:bg-rose-600 shadow-sm shadow-rose-500/30' }}"><span
                                        data-follow-label="{{ $video->id }}">{{ $video->is_following_creator ? __('feed.following_label') : __('feed.subscribe_label') }}</span></button>
                            </form>
                        @endif
                    @endauth
                </div>

                {{-- AZIONI GRIGLIA (LIKE, COMMENTI, SALVA, CONDIVIDI, ALTRO) --}}
                <div class="mt-4 grid grid-cols-5 gap-2">
                    <form method="POST" action="{{ route('videos.like', $video) }}" data-async-form
                        data-count-target="[data-like-count='{{ $video->id }}']" data-like-form>@csrf
                        <button type="submit" data-like-button data-variant="card"
                            class="group flex h-12 w-full flex-col items-center justify-center gap-0.5 rounded-xl border border-white/20 bg-white/10 py-2 text-[10px] font-bold text-zinc-300 transition hover:bg-white/20 active:scale-95 {{ $video->is_liked ? 'border-rose-500/30 bg-rose-500/20 text-rose-400' : '' }}"
                            aria-pressed="{{ $video->is_liked ? 'true' : 'false' }}" aria-label="{{ __("feed.like_aria") }}">
                            <svg class="h-5 w-5 transition-transform group-active:scale-125"
                                fill="{{ $video->is_liked ? 'currentColor' : 'none' }}" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                            <span
                                data-like-count="{{ $video->id }}">{{ number_format($video->likes_count) }}</span>
                        </button>
                    </form>
                    <button type="button" data-scroll-to-comments
                        class="group flex h-12 w-full flex-col items-center justify-center gap-0.5 rounded-xl border border-white/20 bg-white/10 py-2 text-[10px] font-bold text-zinc-300 transition hover:bg-white/20 active:scale-95">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        <span>{{ number_format($video->comments_count) }}</span>
                    </button>
                    <form method="POST" action="{{ route('videos.repost', $video) }}" data-async-form
                        data-count-target="[data-repost-count='{{ $video->id }}']">@csrf
                        <button type="submit" data-repost-button data-variant="card"
                            class="group flex h-12 w-full flex-col items-center justify-center gap-0.5 rounded-xl border border-white/20 bg-white/10 py-2 text-[10px] font-bold text-zinc-300 transition hover:bg-white/20 active:scale-95 {{ $video->is_reposted ? 'border-(--accent)/30 bg-(--accent)/20 text-(--accent)' : '' }}"
                            aria-pressed="{{ $video->is_reposted ? 'true' : 'false' }}" aria-label="{{ __("feed.repost_aria") }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 3l4 4-4 4" />
                                <path d="M21 7H8.5a4 4 0 0 0-4 4v1" />
                                <path d="M7 21l-4-4 4-4" />
                                <path d="M3 17h12.5a4 4 0 0 0 4-4v-1" />
                            </svg>
                            <span
                                data-repost-count="{{ $video->id }}">{{ number_format($video->reposts_count) }}</span>
                        </button>
                    </form>
                    <form method="POST" action="{{ route('videos.save', $video) }}" data-async-form
                        data-count-target="[data-save-count='{{ $video->id }}']">@csrf
                        <button type="submit" data-save-button data-variant="card"
                            class="group flex h-12 w-full flex-col items-center justify-center gap-0.5 rounded-xl border border-white/20 bg-white/10 py-2 text-[10px] font-bold text-zinc-300 transition hover:bg-white/20 active:scale-95 {{ $video->is_saved ? 'border-yellow-500/30 bg-yellow-500/20 text-yellow-400' : '' }}"
                            aria-pressed="{{ $video->is_saved ? 'true' : 'false' }}" aria-label="{{ __("feed.save_aria") }}">
                            <svg class="h-5 w-5" fill="{{ $video->is_saved ? 'currentColor' : 'none' }}"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                            </svg>
                            <span
                                data-save-count="{{ $video->id }}">{{ number_format($video->saves_count) }}</span>
                        </button>
                    </form>
                    <button type="button"
                        class="group flex h-12 w-full flex-col items-center justify-center gap-0.5 rounded-xl border border-white/20 bg-white/10 py-2 text-[10px] font-bold text-zinc-300 transition hover:bg-white/20 active:scale-95"
                        data-share-modal="1" data-share-video-id="{{ $video->id }}"
                        data-share-url="{{ route('videos.show', $video) }}" data-share-title="{{ $video->title }}"
                        data-share-thumb="{{ $video->thumbnail_url }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                        </svg>
                        <span data-share-count="{{ $video->id }}">{{ number_format($video->shares_count) }}</span>
                    </button>
                    <button type="button"
                        class="group flex h-12 w-full flex-col items-center justify-center gap-0.5 rounded-xl border border-white/20 bg-white/10 py-2 text-[10px] font-bold text-zinc-300 transition hover:bg-white/20 active:scale-95"
                        data-more-menu-target="more-menu-{{ $video->id }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                        </svg>
                        <span class="font-normal">Altro</span>
                    </button>
                </div>

                {{-- LIVELLO COMMENTI (Scrollabile) --}}
                <div class="mt-3 flex-1 min-h-0">
                    <livewire:comment-section :video="$video" wire:key="comments-{{ $video->id }}" />
                </div>
            </div>

            {{-- MENU AGGIUNTIVI (Dropdown esterni) --}}
            @include('videos.partials.more-menu', [
                'video' => $video,
                'shareUrl' => route('videos.show', $video),
                'moreMenuPosition' => 'absolute right-[330px] top-[172px] z-50',
            ])

            {{-- MODAL SEGNALAZIONE --}}
            @include('videos.partials.report-modal', ['video' => $video])

        </div>
    </article>
@empty
    <div
        class="rounded-2xl border border-zinc-200/50 dark:border-zinc-800/50 bg-white/80 dark:bg-zinc-900/40 px-8 py-16 text-center text-zinc-400 shadow-sm backdrop-blur-xl">
        <svg class="mx-auto h-10 w-10 text-zinc-300 dark:text-zinc-600 mb-4" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
        </svg>
        <p class="mb-1 text-lg font-semibold text-zinc-800 dark:text-zinc-100">{{ __('feed.reels_empty') }}</p>
        <p class="text-sm text-zinc-500">{{ __('feed.reels_empty_hint') }}</p>
    </div>
@endforelse

{{-- CSS AGGIUNTIVO PER SCROLLBAR BIANCA DEI COMMENTI --}}
<style>
    .custom-scrollbar-white::-webkit-scrollbar {
        width: 4px;
    }

    .custom-scrollbar-white::-webkit-scrollbar-track {
        background: transparent;
    }

    .custom-scrollbar-white::-webkit-scrollbar-thumb {
        background: rgba(0, 0, 0, 0.1);
        border-radius: 9999px;
    }

    .custom-scrollbar-white::-webkit-scrollbar-thumb:hover {
        background: rgba(0, 0, 0, 0.2);
    }
</style>

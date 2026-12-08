{{-- Full-page layout: big player a sinistra | vertical rail | pannello a tutta altezza a destra --}}
<div data-feed-row data-video-id="{{ $video->id }}" data-video-title="{{ $video->title }}"
    class="relative flex h-full w-full items-stretch">

    @if ($ambient ?? false)
        {{-- AMBIENT MODE GLOW --}}
        <div class="pointer-events-none absolute inset-0 z-0 flex items-center justify-center">
            <div data-ambient-glow
                class="w-[660px] h-[1000px] rounded-[48px] opacity-40 blur-[130px] saturate-150 transition-[background] duration-1000"
                style="background: radial-gradient(ellipse at center, color-mix(in srgb, var(--accent) 45%, transparent) 0%, color-mix(in srgb, var(--accent-2) 25%, transparent) 40%, transparent 70%);">
            </div>
        </div>
    @endif

    {{-- AREA SINISTRA: PLAYER CENTRATO + RAIL VERTICALE --}}
    <div class="relative z-10 flex min-w-0 flex-1 items-center justify-center gap-5">

        {{-- PLAYER STAGE --}}
        <div class="group/stage relative z-10 h-full w-full max-w-[620px] shrink-0 overflow-hidden rounded-[24px] bg-black ring-1 ring-white/[0.08] shadow-[0_25px_80px_rgba(0,0,0,0.6)]"
            data-player-stage>
            @if (($video->media_type ?? 'video') === 'video')
                <video data-feed-video
                    class="h-full w-full object-cover"
                    playsinline loop muted preload="metadata" poster="{{ $video->thumbnail_url }}"
                    controlslist="nodownload noplaybackrate" disablepictureinpicture>
                    <source src="{{ $video->video_url }}" type="video/mp4" data-quality="auto">
                </video>
            @else
                @php
                    $items = $video->media_items
                        ? (is_array($video->media_items) ? $video->media_items : [$video->video_path])
                        : [$video->video_path];
                @endphp
                <div class="relative h-full w-full bg-black" data-photo-carousel="{{ $video->id }}">
                    @foreach ($items as $idx => $item)
                        <div class="carousel-slide absolute inset-0 flex items-center justify-center transition-opacity duration-500 {{ $idx === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}"
                            data-carousel-slide="{{ $idx }}">
                            <img src="{{ asset('storage/' . $item) }}" alt=""
                                class="max-h-full max-w-full object-contain" loading="lazy" />
                        </div>
                    @endforeach
                    @if (count($items) > 1)
                        <button type="button"
                            class="carousel-prev absolute left-3 top-1/2 z-30 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full bg-black/60 text-white/90 transition-all hover:bg-black/75 hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <button type="button"
                            class="carousel-next absolute right-3 top-1/2 z-30 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full bg-black/60 text-white/90 transition-all hover:bg-black/75 hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                        <div class="absolute bottom-5 left-1/2 z-30 flex -translate-x-1/2 gap-2">
                            @foreach ($items as $idx2 => $item2)
                                <button type="button"
                                    class="block rounded-full transition-all duration-300 {{ $idx2 === 0 ? 'bg-white h-2 w-2' : 'bg-white/40 h-1.5 w-1.5 hover:bg-white/60' }}"
                                    data-carousel-dot="{{ $idx2 }}"></button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            {{-- FULLSCREEN --}}
            <button type="button"
                class="absolute right-3.5 top-3.5 z-30 flex h-8 w-8 items-center justify-center rounded-full bg-black/40 text-white/80 transition hover:bg-black/60 hover:text-white"
                data-feed-control="fullscreen">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="1.5">
                        <path d="m9 15l-7 7m0 0h5.857M2 22v-5.857" opacity=".6" />
                        <path d="m15 9l7-7m0 0h-5.857M22 2v5.857" />
                    </g>
                </svg>
            </button>

            {{-- FULLSCREEN SCHERMO GRANDE (VIDEO ORIZZONTALI) --}}
            @if (($video->media_type ?? 'video') === 'video' && $video->orientation === 'horizontal')
                <button type="button"
                    class="absolute bottom-16 left-1/2 z-30 flex -translate-x-1/2 items-center gap-2 rounded-full bg-black/55 py-2 pl-3 pr-4 text-[12px] font-semibold text-white backdrop-blur-md transition hover:bg-black/70 hover:scale-[1.03] active:scale-95 opacity-0 group-hover/stage:opacity-100 pointer-events-none group-hover/stage:pointer-events-auto"
                    data-feed-control="fullscreen" data-fullscreen-overlay aria-label="Guarda a schermo intero">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24">
                        <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2">
                            <path d="M4 9V5a1 1 0 011-1h4M20 9V5a1 1 0 00-1-1h-4M4 15v4a1 1 0 001 1h4M20 15v4a1 1 0 01-1 1h-4" />
                        </g>
                    </svg>
                    Schermo intero
                </button>
            @endif

            @if (($video->media_type ?? 'video') === 'video')
                {{-- PLAY OVERLAY --}}
                <button type="button"
                    class="absolute left-1/2 top-1/2 z-30 hidden h-[72px] w-[72px] -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-black/50 text-white backdrop-blur-sm transition hover:bg-black/60 hover:scale-105"
                    data-feed-overlay-play aria-label="Riproduci reel">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" data-overlay-icon="play">
                        <path fill="currentColor" d="M9.5 14.5v-5l5 2.5l-5 2.5Z" />
                        <path fill="currentColor" fill-rule="evenodd" d="M12 21.25a9.25 9.25 0 1 0 0-18.5a9.25 9.25 0 0 0 0 18.5ZM19.75 12a7.75 7.75 0 1 1-15.5 0a7.75 7.75 0 0 1 15.5 0Z" clip-rule="evenodd" opacity=".5" />
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" class="hidden" data-overlay-icon="pause">
                        <path fill="currentColor" d="M9 8.25a.75.75 0 0 1 .75.75v6a.75.75 0 0 1-1.5 0V9A.75.75 0 0 1 9 8.25Zm6 0a.75.75 0 0 1 .75.75v6a.75.75 0 0 1-1.5 0V9a.75.75 0 0 1 .75-.75Z" />
                        <path fill="currentColor" fill-rule="evenodd" d="M12 21.25a9.25 9.25 0 1 0 0-18.5a9.25 9.25 0 0 0 0 18.5ZM19.75 12a7.75 7.75 0 1 1-15.5 0a7.75 7.75 0 0 1 15.5 0Z" clip-rule="evenodd" opacity=".5" />
                    </svg>
                </button>
            @endif

            {{-- LIKE BURST --}}
            <div class="pointer-events-none absolute inset-0 z-30 overflow-hidden" data-feed-like-burst></div>
            <template data-like-particle-template>
                <div class="absolute flex items-center justify-center text-pink-400" data-like-particle>
                    <svg viewBox="0 0 24 24" class="h-20 w-20" fill="currentColor">
                        <path d="M12 21s-6.7-4.3-9.2-8A5.6 5.6 0 0 1 12 5a5.6 5.6 0 0 1 9.2 8c-2.5 3.7-9.2 8-9.2 8z" />
                    </svg>
                </div>
            </template>

            {{-- CONTEXT MENU --}}
            <div class="fixed z-[9999] hidden min-w-[220px] rounded-xl border border-white/[0.08] bg-zinc-900/95 p-1.5 text-sm text-zinc-200 shadow-2xl backdrop-blur-xl"
                data-context-menu
                data-save-url="{{ route('videos.save', $video) }}"
                data-like-url="{{ route('videos.like', $video) }}"
                data-repost-url="{{ route('videos.repost', $video) }}"
                data-profile-url="{{ route('profile.show', $video->user) }}"
                data-reel-url="{{ route('reels.show', $video) }}"
                data-share-url="{{ route('reels.show', $video) }}"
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
                    <span>{{ __("feed.profile_of") }} {{ '@' . $video->user->username }}</span>
                </button>
                <button type="button" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left hover:bg-white/[0.06] transition-colors"
                    data-context-action="fullscreen">
                    <x-icon.solar name="expand" class="h-4 w-4 shrink-0" />
                    <span>Schermo intero</span>
                </button>
            </div>

            @if (($video->media_type ?? 'video') === 'video')
                {{-- PROGRESS BAR --}}
                <div class="absolute bottom-0 inset-x-0 z-20">
                    <div
                        class="flex items-center gap-2.5 bg-gradient-to-t from-black/60 via-black/30 to-transparent px-4 py-3">
                        <button type="button"
                            class="flex shrink-0 items-center justify-center text-white/90 transition hover:text-white"
                            data-feed-control="play" aria-label="Metti in pausa">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" data-play-icon="pause">
                                <path fill="currentColor" d="M9 8.25a.75.75 0 0 1 .75.75v6a.75.75 0 0 1-1.5 0V9A.75.75 0 0 1 9 8.25Zm6 0a.75.75 0 0 1 .75.75v6a.75.75 0 0 1-1.5 0V9a.75.75 0 0 1 .75-.75Z" />
                                <path fill="currentColor" fill-rule="evenodd" d="M12 21.25a9.25 9.25 0 1 0 0-18.5a9.25 9.25 0 0 0 0 18.5ZM19.75 12a7.75 7.75 0 1 1-15.5 0a7.75 7.75 0 0 1 15.5 0Z" clip-rule="evenodd" opacity=".5" />
                            </svg>
                            <svg class="hidden h-5 w-5" viewBox="0 0 24 24" data-play-icon="play">
                                <path fill="currentColor" d="M9.5 14.5v-5l5 2.5l-5 2.5Z" />
                                <path fill="currentColor" fill-rule="evenodd" d="M12 21.25a9.25 9.25 0 1 0 0-18.5a9.25 9.25 0 0 0 0 18.5ZM19.75 12a7.75 7.75 0 1 1-15.5 0a7.75 7.75 0 0 1 15.5 0Z" clip-rule="evenodd" opacity=".5" />
                            </svg>
                        </button>
                        <input type="range" min="0" max="100" value="0"
                            class="h-1 flex-1 appearance-none rounded-full bg-white/25 cursor-pointer [&::-webkit-slider-thumb]:h-3 [&::-webkit-slider-thumb]:w-3 [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-white [&::-webkit-slider-thumb]:shadow-md"
                            data-feed-progress>
                        <span
                            class="whitespace-nowrap shrink-0 text-[11px] font-medium text-white/70 tabular-nums"><span
                                data-feed-time>00:00</span> / <span
                                data-feed-duration>{{ sprintf('%02d:%02d', floor(($video->duration ?? 40) / 60), ($video->duration ?? 40) % 60) }}</span></span>
                    </div>
                </div>

                {{-- RIPUBBLICA: chip "Ripubblicato" + icona ripubblica/rimuovi (in basso a sinistra) --}}
                @php
                    $viewerUser = auth()->user();
                    $overlayCount = $video->repost_overlay['count'] ?? 0;
                @endphp
                @if ($viewerUser || $overlayCount > 0)
                    <div class="absolute bottom-16 left-3 z-30 flex items-center gap-2.5">
                        <button type="button" data-repost-overlay data-repost-modal="repost-modal-{{ $video->id }}"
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
                            <form method="POST" action="{{ route('videos.repost', $video) }}" data-async-form
                                data-count-target="[data-repost-count='{{ $video->id }}']"
                                class="shrink-0" data-repost-tastino>
                                @csrf
                                <button type="submit"
                                    aria-label="{{ $video->is_reposted ? __('feed.unrepost') : __('feed.repost') }}"
                                    title="{{ $video->is_reposted ? __('feed.unrepost') : __('feed.repost') }}"
                                    class="flex h-9 w-9 items-center justify-center rounded-full border shadow-lg backdrop-blur-md transition active:scale-90 {{ $video->is_reposted ? 'border-(--accent)/60 bg-(--accent)/25 text-(--accent) hover:bg-(--accent)/35' : 'border-white/10 bg-black/45 text-white hover:bg-black/70' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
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
            @endif
        </div>

        {{-- VERTICAL RAIL: frecce up/down dinamiche + volume --}}
        <div class="relative z-10 flex shrink-0 flex-col items-center gap-3 py-6">

            {{-- FRECCIA SU (reel precedente): visibile solo se esiste --}}
            <button type="button" onclick="reelNav('{{ $navPrev ?? '' }}', 'prev')"
                data-reel-nav-prev="{{ $navPrev ?? '' }}"
                class="flex h-11 w-11 items-center justify-center rounded-full border border-white/10 bg-white/[0.06] text-white/80 shadow-[0_8px_30px_rgba(0,0,0,0.35)] backdrop-blur-xl transition-all duration-200 hover:border-white/20 hover:bg-(--accent)/20 hover:text-white active:scale-90 {{ $navPrev ? '' : 'hidden' }}"
                aria-label="Reel precedente" title="Reel precedente">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                    <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="m19 15l-7-6l-7 6" />
                </svg>
            </button>

            {{-- FRECCIA GIÙ (reel successivo): visibile solo se esiste --}}
            <button type="button" onclick="reelNav('{{ $navNext ?? '' }}', 'next')"
                data-reel-nav-next="{{ $navNext ?? '' }}"
                class="flex h-11 w-11 items-center justify-center rounded-full border border-white/10 bg-white/[0.06] text-white/80 shadow-[0_8px_30px_rgba(0,0,0,0.35)] backdrop-blur-xl transition-all duration-200 hover:border-white/20 hover:bg-(--accent)/20 hover:text-white active:scale-90 {{ $navNext ? '' : 'hidden' }}"
                aria-label="Reel successivo" title="Reel successivo">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                    <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="m19 9l-7 6l-7-6" />
                </svg>
            </button>

            <div class="my-1 h-px w-6 bg-white/[0.1]" aria-hidden="true"></div>

            <div class="rounded-full border border-white/[0.06] bg-white/[0.08] p-1.5 backdrop-blur-sm">
                <input type="range" min="0" max="100" value="65" data-feed-volume
                    class="h-[76px] w-1.5 cursor-pointer accent-white bg-white/20 rounded-full" style="writing-mode:vertical-lr;direction:rtl">
            </div>

            <button type="button"
                class="flex h-11 w-11 items-center justify-center rounded-full border border-white/[0.06] bg-white/[0.08] text-white/70 transition hover:bg-white/[0.14] hover:text-white"
                data-feed-control="mute" aria-label="Volume: Muto">
                <span class="sr-only" data-volume-icon-label>Muto</span>
                @include('videos.partials.volume-icons')
            </button>
        </div>

    </div>

    {{-- PANNELLO DESTRO: a tutta altezza, attaccato al bordo destro --}}
    <div class="relative z-10 h-full shrink-0">

        {{-- MENU TRE PUNTINI (FUORI DAL PANNELLO) --}}
        <button type="button" data-more-menu-target="more-menu-{{ $video->id }}"
            class="absolute -left-11 top-6 z-10 h-8 w-8 flex items-center justify-center rounded-full bg-white/[0.08] border border-white/[0.06] text-white/60 hover:bg-white/[0.14] hover:text-white transition">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                viewBox="0 0 24 24">
                <g fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="5" cy="12" r="2" />
                    <circle cx="12" cy="12" r="2" opacity=".5" />
                    <circle cx="19" cy="12" r="2" />
                </g>
            </svg>
        </button>

        {{-- MENU ALTRO --}}
        @include('videos.partials.more-menu', [
            'video' => $video,
            'shareUrl' => route('reels.show', $video),
            'moreMenuPosition' => 'absolute -left-56 top-14 z-[95]',
        ])

        {{-- PANNELLO SIDEBAR --}}
        <div
            class="flex h-full w-[420px] flex-col overflow-hidden border-l border-white/[0.08] bg-[#121212]/95 backdrop-blur-xl">

            {{-- CREATOR HEADER --}}
            <div class="flex items-center justify-between px-4 py-3.5">
                <div class="flex min-w-0 items-center gap-3">
                    <a href="{{ route('profile.show', $video->user) }}" class="shrink-0 group/avatar">
                        <div data-story-avatar="{{ $video->user->id }}" class="h-10 w-10 overflow-hidden rounded-full ring-2 ring-white/10 transition-all group-hover/avatar:ring-(--accent)/60 group-hover/avatar:scale-105">
                            @if ($video->user->avatar_path)
                                <img src="{{ asset('storage/' . $video->user->avatar_path) }}"
                                    class="h-full w-full object-cover" />
                            @else
                                <div
                                    class="flex h-full w-full items-center justify-center bg-gradient-to-br from-cyan-400 to-rose-500 text-xs font-bold text-white">
                                    {{ $video->user->initials() }}</div>
                            @endif
                        </div>
                    </a>
                    <div class="min-w-0">
                        <a href="{{ route('profile.show', $video->user) }}"
                            class="truncate text-[15px] font-bold leading-tight text-white transition hover:text-(--accent)"
                            data-creator-username="{{ $video->user->username }}">{{ $video->user->username }}</a>
                        <p class="mt-0.5 truncate text-[12px] text-zinc-400">{{ '@' . $video->user->username }} ·
                            {{ optional($video->published_at)->diffForHumans() }}</p>
                    </div>
                </div>
                @auth
                    @if (!auth()->user()->is($video->user))
                        <form method="POST" action="{{ route('follow.toggle', $video->user) }}" data-async-form
                            data-follow-label-target="[data-follow-label='{{ $video->id }}']"
                            data-follow-off="bg-(--accent) hover:opacity-90 shadow-lg shadow-(--accent)/30"
                            data-follow-on="bg-white/10 hover:bg-white/[0.15]">@csrf
                            <button type="submit"
                                class="shrink-0 rounded-lg px-4 py-2 text-[13px] font-bold text-white transition {{ $video->is_following_creator ? 'bg-white/10 hover:bg-white/[0.15]' : 'bg-(--accent) hover:opacity-90 shadow-lg shadow-(--accent)/30' }}">
                                <span
                                    data-follow-label="{{ $video->id }}">{{ $video->is_following_creator ? __('feed.following_label') : __('feed.subscribe_label') }}</span>
                            </button>
                        </form>
                    @endif
                @endauth
            </div>

            {{-- REEL INFO --}}
            <div class="space-y-2 px-4 pb-3">
                <p class="text-[13px] leading-snug text-zinc-200 line-clamp-2">
                    {{ \Illuminate\Support\Str::limit($video->description ?: $video->title, 140) }}</p>
                @if ($video->relationLoaded('tags') && $video->tags->isNotEmpty())
                    <div class="flex flex-wrap gap-1.5 text-[12px]">
                        @foreach ($video->tags as $tag)
                            <a href="{{ route('hashtags.show', $tag) }}"
                                class="text-sky-400 hover:text-sky-300">#{{ $tag->name }}</a>
                        @endforeach
                    </div>
                @endif
                @if ($video->location ?? false)
                    <div class="flex items-center gap-1.5 text-[12px] text-zinc-400">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24">
                            <g fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M12 21s-7-4.5-7-11a7 7 0 1 1 14 0c0 6.5-7 11-7 11Z" />
                                <circle cx="12" cy="10" r="2.5" />
                            </g>
                        </svg>
                        <span class="truncate">{{ $video->location }}</span>
                    </div>
                @endif
                <div class="flex items-center gap-1.5 text-[12px] text-zinc-400">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24">
                        <g fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M9 19a3 3 0 1 1-6 0a3 3 0 0 1 6 0Zm12-2a3 3 0 1 1-6 0a3 3 0 0 1 6 0Z" />
                            <path d="M9 19V8m12 9V6" opacity=".5" />
                            <path stroke-linecap="round"
                                d="m15.735 3.755l-4 1.333c-1.32.44-1.98.66-2.357 1.184S9 7.492 9 8.882V12l12-4v-.45c0-2.533 0-3.8-.83-4.398c-.831-.599-2.032-.198-4.435.603Z" />
                        </g>
                    </svg>
                    @if ($video->sound)
                        <a href="{{ route('sounds.show', $video->sound) }}"
                            class="truncate hover:text-zinc-200">{{ $video->sound_name ?? $video->sound->title }}</a>
                    @else
                        <span class="truncate">{{ $video->sound_name ?? 'Original audio' }}</span>
                    @endif
                </div>
            </div>

            {{-- ACTION BAR --}}
            <div class="flex items-center gap-2 border-y border-white/[0.06] px-4 py-3">
                <form method="POST" action="{{ route('videos.like', $video) }}" data-async-form
                    data-count-target="[data-like-count='{{ $video->id }}']" data-like-form
                    class="flex-1">@csrf
                    <button type="submit" data-like-button
                        class="flex w-full items-center justify-center gap-1.5 rounded-full py-2 transition active:scale-95 {{ $video->is_liked ? 'bg-(--accent)/15 text-(--accent)' : 'bg-white/[0.06] text-white hover:bg-white/[0.1]' }}"
                        aria-pressed="{{ $video->is_liked ? 'true' : 'false' }}" aria-label="{{ __("feed.like_aria") }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                            <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5">
                                <path
                                    d="M12 5.5C7.5.826 2 4.275 2 9.138s4.02 7.454 6.962 9.774C10 19.729 11 20.5 12 20.5" />
                                <path
                                    d="M12 5.5C16.5.826 22 4.275 22 9.138s-4.02 7.454-6.962 9.774C14 19.729 13 20.5 12 20.5"
                                    opacity=".5" />
                            </g>
                        </svg>
                        <span class="text-[13px] font-semibold tabular-nums"
                            data-like-count="{{ $video->id }}">{{ $video->likes_count >= 1000 ? number_format($video->likes_count / 1000, 1) . 'k' : number_format($video->likes_count) }}</span>
                    </button>
                </form>
                <button type="button" data-feed-control="focus-comment"
                    class="flex flex-1 items-center justify-center gap-1.5 rounded-full py-2 bg-white/[0.06] text-white transition hover:bg-white/[0.1]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                        <g fill="none" stroke="currentColor" stroke-width="1.5">
                            <path
                                d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z" />
                            <path stroke-linecap="round" d="M9.5 10a.5.5 0 1 1 0-1m5 0a.5.5 0 1 1 0-1m-7.5 3a.5.5 0 1 1 0-1m5 0a.5.5 0 1 1 0-1"
                                opacity=".5" />
                        </g>
                    </svg>
                    <span
                        class="text-[13px] font-semibold tabular-nums">{{ $video->comments_count >= 1000 ? number_format($video->comments_count / 1000, 1) . 'k' : number_format($video->comments_count) }}</span>
                </button>
                <form method="POST" action="{{ route('videos.repost', $video) }}" data-async-form
                    data-count-target="[data-repost-count='{{ $video->id }}']" class="flex-1">
                    @csrf
                    <button type="submit" data-repost-button
                        class="flex w-full items-center justify-center gap-1.5 rounded-full py-2 transition active:scale-95 {{ $video->is_reposted ? 'bg-(--accent)/15 text-(--accent)' : 'bg-white/[0.06] text-white hover:bg-white/[0.1]' }}"
                        aria-pressed="{{ $video->is_reposted ? 'true' : 'false' }}" aria-label="{{ __("feed.repost_aria") }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                            <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.6">
                                <path d="M17 3l4 4-4 4" />
                                <path d="M21 7H8.5a4 4 0 0 0-4 4v1" />
                                <path d="M7 21l-4-4 4-4" />
                                <path d="M3 17h12.5a4 4 0 0 0 4-4v-1" />
                            </g>
                        </svg>
                        <span class="text-[13px] font-semibold tabular-nums"
                            data-repost-count="{{ $video->id }}">{{ $video->reposts_count >= 1000 ? number_format($video->reposts_count / 1000, 1) . 'k' : number_format($video->reposts_count) }}</span>
                    </button>
                </form>
                <form method="POST" action="{{ route('videos.save', $video) }}" data-async-form
                    data-count-target="[data-save-count='{{ $video->id }}']" class="flex-1">
                    @csrf
                    <button type="submit" data-save-button
                        class="flex w-full items-center justify-center gap-1.5 rounded-full py-2 transition active:scale-95 {{ $video->is_saved ? 'bg-yellow-500/15 text-yellow-400' : 'bg-white/[0.06] text-white hover:bg-white/[0.1]' }}"
                        aria-pressed="{{ $video->is_saved ? 'true' : 'false' }}" aria-label="{{ __("feed.save_aria") }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                            <g fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                            </g>
                        </svg>
                        <span class="text-[13px] font-semibold tabular-nums"
                            data-save-count="{{ $video->id }}">{{ $video->saves_count >= 1000 ? number_format($video->saves_count / 1000, 1) . 'k' : number_format($video->saves_count) }}</span>
                    </button>
                </form>
                <button type="button" data-share-modal="1" data-share-video-id="{{ $video->id }}"
                    data-share-url="{{ route('reels.show', $video) }}" data-share-title="{{ $video->title }}"
                    data-share-thumb="{{ $video->thumbnail_url }}"
                    class="flex h-9 w-9 items-center justify-center rounded-full bg-white/[0.06] text-white transition hover:bg-white/[0.1]"
                    aria-label="{{ __("feed.share_aria") }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                        <g fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M9 11.5a2.5 2.5 0 1 1-5 0a2.5 2.5 0 0 1 5 0Z" />
                            <path stroke-linecap="round" d="M14.32 16.802L9 13.29m5.42-6.45L9.1 10.352" opacity=".5" />
                            <path
                                d="M19 18.5a2.5 2.5 0 1 1-5 0a2.5 2.5 0 0 1 5 0Zm0-13a2.5 2.5 0 1 1-5 0a2.5 2.5 0 0 1 5 0Z" />
                        </g>
                    </svg>
                </button>
                <button type="button" data-more-menu-target="more-menu-{{ $video->id }}"
                    class="flex h-9 w-9 items-center justify-center rounded-full bg-white/[0.06] text-white transition hover:bg-white/[0.1]"
                    aria-label="Altro">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                        <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5">
                            <circle cx="5" cy="12" r="1" fill="currentColor" />
                            <circle cx="12" cy="12" r="1" fill="currentColor" />
                            <circle cx="19" cy="12" r="1" fill="currentColor" />
                        </g>
                    </svg>
                </button>
            </div>

            {{-- COMMENTS --}}
            <div class="min-h-0 flex-1">
                <livewire:comment-section :video="$video" wire:key="comments-{{ $video->id }}" />
            </div>
        </div>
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
                    <p class="text-[11px] text-zinc-500">{{ $video->reposts_count }} persone hanno ripubblicato questo
                        reel</p>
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
</div>

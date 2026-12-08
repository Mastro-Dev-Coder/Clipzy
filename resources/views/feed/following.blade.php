@php
    $video = $videos->first() ?? null;
@endphp

<x-layout :title="'Subscriptions · ' . \App\Models\AppSetting::get('site_name')">
    <div class="flex h-full flex-col">
        @if ($video)
        <div data-feed class="min-h-0 flex-1 snap-y snap-mandatory overflow-y-auto scroll-smooth" data-feed-url="{{ route('following.index') }}" style="scrollbar-width:none; -ms-overflow-style:none;">
            <style>[data-feed]::-webkit-scrollbar { display: none; }</style>

            @foreach ($videos as $video)
            <article data-feed-row data-video-id="{{ $video->id }}" class="snap-start relative h-full w-full flex items-center justify-center">

                <div class="relative flex h-full items-center justify-center gap-4 w-full px-5 pr-[385px]">

                    {{-- AMBIENT MODE GLOW (colore dinamico dal reel) --}}
                    <div class="absolute inset-0 z-0 flex items-center justify-center pointer-events-none">
                        <div data-ambient-glow class="w-[660px] h-[1000px] rounded-[48px] opacity-40 blur-[130px] saturate-150 transition-[background] duration-1000"
                             style="background: radial-gradient(ellipse at center, rgba(254,44,85,0.45) 0%, rgba(37,244,238,0.25) 40%, transparent 70%);">
                        </div>
                    </div>

                    {{-- VIDEO PLAYER CENTRALE --}}
                    <div class="group/stage relative z-10 h-full aspect-[9/16] w-auto max-w-[540px] shrink-0 overflow-hidden rounded-[24px] bg-black ring-1 ring-white/[0.08] shadow-[0_25px_80px_rgba(0,0,0,0.6)]" data-player-stage>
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
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                    </button>
                                    <button type="button" class="carousel-next absolute right-3 top-1/2 z-30 -translate-y-1/2 flex h-9 w-9 items-center justify-center rounded-full bg-black/60 text-white/90 hover:bg-black/75 hover:text-white transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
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
                        <button type="button" class="absolute right-3.5 top-3.5 z-30 h-8 w-8 flex items-center justify-center rounded-full bg-black/40 text-white/80 hover:bg-black/60 hover:text-white transition" data-feed-control="fullscreen">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"><path d="m9 15l-7 7m0 0h5.857M2 22v-5.857" opacity=".6"/><path d="m15 9l7-7m0 0h-5.857M22 2v5.857"/></g></svg>
                        </button>

                        {{-- PLAY OVERLAY --}}
                        <button type="button" class="absolute left-1/2 top-1/2 z-30 hidden h-[72px] w-[72px] -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-black/50 backdrop-blur-sm text-white transition hover:bg-black/60 hover:scale-105" data-feed-overlay-play>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10" opacity=".5"/>                            <path d="M13.888 9.935C14.963 10.812 15.5 11.25 15.5 12s-.537 1.188-1.612 2.065c-.297.242-.591.47-.862.66c-.237.167-.506.339-.784.508c-1.073.652-1.609.978-2.09.617c-.48-.36-.524-1.116-.612-2.628c-.024-.427-.04-.846-.04-1.222s.016-.795.04-1.222c.088-1.512.132-2.267.612-2.628c.481-.361 1.018-.035 2.09.617c.278.169.547.341.784.508c.27.19.565.418.862.66Z"/></g></svg>
                        </button>

                        {{-- RIPUBBLICA: chip "Ripubblicato" + icona ripubblica/rimuovi (in basso a sinistra) --}}
                        @php
                            $viewerUser = auth()->user();
                            $overlayCount = $video->repost_overlay['count'] ?? 0;
                        @endphp
                        @if (($video->media_type ?? 'video') === 'video' && ($viewerUser || $overlayCount > 0))
                            <div class="absolute bottom-24 left-3 z-30 flex items-center gap-2.5">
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
                        <div class="absolute inset-x-4 bottom-16 z-20">
                            <div class="flex items-start gap-2 text-[13px] leading-5 text-white drop-shadow-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" class="mt-0.5 shrink-0 text-white/70"><g fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 19a3 3 0 1 1-6 0a3 3 0 0 1 6 0Zm12-2a3 3 0 1 1-6 0a3 3 0 0 1 6 0Z"/><path d="M9 19V8m12 9V6" opacity=".5"/><path stroke-linecap="round" d="m15.735 3.755l-4 1.333c-1.32.44-1.98.66-2.357 1.184S9 7.492 9 8.882V12l12-4v-.45c0-2.533 0-3.8-.83-4.398c-.831-.599-2.032-.198-4.435.603Z"/></g></svg>
                                <span class="line-clamp-2">{{ \Illuminate\Support\Str::limit($video->description ?: $video->title, 120) }}</span>
                            </div>
                        </div>

                        {{-- LIKE PARTICLES --}}
                        <div class="pointer-events-none absolute inset-0 z-30 overflow-hidden" data-feed-like-burst></div>
                        <template data-like-particle-template>
                            <div class="absolute flex items-center justify-center text-pink-400" data-like-particle>
                                <svg viewBox="0 0 24 24" class="h-20 w-20" fill="currentColor">
                                    <path d="M12 21s-6.7-4.3-9.2-8A5.6 5.6 0 0 1 12 5a5.6 5.6 0 0 1 9.2 8c-2.5 3.7-9.2 8-9.2 8z"/>
                                </svg>
                            </div>
                        </template>

                        {{-- BARRA PROGRESSO SOTTO AL VIDEO (solo per video) --}}
                        @if (($video->media_type ?? 'video') === 'video')
                        <div class="absolute bottom-0 inset-x-0 z-20">
                            <div class="flex items-center gap-2.5 bg-gradient-to-t from-black/60 via-black/30 to-transparent px-4 py-3">
                                <button type="button" class="text-white/90 hover:text-white transition shrink-0" data-feed-control="play" aria-label="Play/Pausa">
                                    @include('videos.partials.playback-icons', ['class' => 'h-5 w-5'])
                                </button>
                                <input type="range" min="0" max="100" value="0"
                                    class="h-1 flex-1 appearance-none rounded-full bg-white/25 cursor-pointer [&::-webkit-slider-thumb]:h-3 [&::-webkit-slider-thumb]:w-3 [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-white [&::-webkit-slider-thumb]:shadow-md"
                                    data-feed-progress>
                                <span class="text-[11px] font-medium text-white/70 whitespace-nowrap shrink-0 tabular-nums"><span data-feed-time>00:00</span> / <span data-feed-duration>{{ sprintf('%02d:%02d', floor(($video->duration ?? 40) / 60), ($video->duration ?? 40) % 60) }}</span></span>
                            </div>
                        </div>
                        @endif
                    </div>

                    {{-- CONTROLLI VERTICALI --}}
                    <div class="relative z-10 flex flex-col items-center gap-2.5 shrink-0 py-4">
                        <button type="button" class="h-9 w-9 flex items-center justify-center rounded-full bg-white/[0.08] border border-white/[0.06] text-white/70 hover:bg-white/[0.14] hover:text-white transition" data-feed-control="prev">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m19 15l-7-6l-7 6"/></svg>
                        </button>
                        <button type="button" class="h-9 w-9 flex items-center justify-center rounded-full bg-white/[0.08] border border-white/[0.06] text-white/70 hover:bg-white/[0.14] hover:text-white transition" data-feed-control="next">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m19 9l-7 6l-7-6"/></svg>
                        </button>
                        <div class="rounded-full bg-white/[0.08] border border-white/[0.06] p-1.5 backdrop-blur-sm">
                            <input type="range" min="0" max="100" value="65" data-feed-volume
                                class="h-[72px] w-1.5 cursor-pointer accent-white bg-white/20 rounded-full" style="writing-mode:vertical-lr;direction:rtl">
                        </div>
                        <button type="button" class="h-9 w-9 flex items-center justify-center rounded-full bg-white/[0.08] border border-white/[0.06] text-white/70 hover:bg-white/[0.14] hover:text-white transition" data-feed-control="mute" aria-label="Volume: Muto">
                            <span class="sr-only" data-volume-icon-label>Muto</span>
                            @include('videos.partials.volume-icons')
                        </button>
                    </div>

                    {{-- SIDEBAR DESTRA --}}
                    <div class="absolute right-0 top-0 z-10 h-full">

                        {{-- MENU TRE PUNTINI (FUORI DAL PANNELLO) --}}
                        <button type="button" data-more-menu-target="more-menu-{{ $video->id }}" class="absolute -left-11 top-1 z-10 h-8 w-8 flex items-center justify-center rounded-full bg-white/[0.08] border border-white/[0.06] text-white/60 hover:bg-white/[0.14] hover:text-white transition">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="5" cy="12" r="2"/><circle cx="12" cy="12" r="2" opacity=".5"/><circle cx="19" cy="12" r="2"/></g></svg>
                        </button>

                        {{-- MENU ALTRO --}}
                        @include('videos.partials.more-menu', [
                            'video' => $video,
                            'shareUrl' => route('videos.show', $video),
                            'moreMenuPosition' => 'absolute -left-56 top-9 z-[95]',
                        ])

                        {{-- PANNELLO SIDEBAR --}}
                        <div class="w-[360px] h-full flex flex-col rounded-l-[24px] border border-white/[0.08] bg-[#121212]/95 backdrop-blur-xl overflow-hidden shadow-[0_20px_60px_rgba(0,0,0,0.5)]">

                            {{-- HEADER CREATORE --}}
                            <div class="flex items-center justify-between px-4 py-3.5">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="h-10 w-10 shrink-0 rounded-full overflow-hidden ring-2 ring-white/10">
                                        @if ($video->user->avatar_path)
                                            <img src="{{ asset('storage/' . $video->user->avatar_path) }}" class="h-full w-full object-cover" />
                                        @else
                                            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-cyan-400 to-rose-500 text-xs font-bold text-white">{{ $video->user->initials() }}</div>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[15px] font-bold text-white leading-tight truncate">{{ $video->user->username }}</p>
                                        <p class="text-[12px] text-zinc-400 mt-0.5 truncate">{{ '@' . $video->user->username }} · {{ optional($video->published_at)->diffForHumans() }}</p>
                                    </div>
                                </div>
                                @auth
                                    @if (!auth()->user()->is($video->user))
                                        <form method="POST" action="{{ route('follow.toggle', $video->user) }}" data-async-form data-follow-label-target="[data-follow-label='{{ $video->id }}']" data-follow-off="bg-(--accent) hover:opacity-90 shadow-lg shadow-(--accent)/30" data-follow-on="bg-white/10 hover:bg-white/[0.15]">@csrf
                                            <button type="submit" class="shrink-0 rounded-lg px-4 py-2 text-[13px] font-bold text-white transition {{ $video->is_following_creator ? 'bg-white/10 hover:bg-white/[0.15]' : 'bg-(--accent) hover:opacity-90 shadow-lg shadow-(--accent)/30' }}">
                                                <span data-follow-label="{{ $video->id }}">{{ $video->is_following_creator ? __('feed.following_label') : __('feed.subscribe_label') }}</span>
                                            </button>
                                        </form>
                                    @endif
                                @endauth
                            </div>

                            {{-- DESCRIZIONE + HASHTAG + SOUND --}}
                            <div class="px-4 pb-3 space-y-2">
                                <p class="text-[13px] text-zinc-200 leading-snug line-clamp-2">{{ \Illuminate\Support\Str::limit($video->description ?: $video->title, 100) }}</p>
                                @if ($video->relationLoaded('tags') && $video->tags->isNotEmpty())
                                    <div class="flex flex-wrap gap-1.5 text-[12px]">
                                        @foreach ($video->tags as $tag)<span class="text-sky-400 hover:text-sky-300 cursor-pointer">#{{ $tag->name }}</span>@endforeach
                                    </div>
                                @endif
                                <div class="flex items-center gap-1.5 text-[12px] text-zinc-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 19a3 3 0 1 1-6 0a3 3 0 0 1 6 0Zm12-2a3 3 0 1 1-6 0a3 3 0 0 1 6 0Z"/><path d="M9 19V8m12 9V6" opacity=".5"/><path stroke-linecap="round" d="m15.735 3.755l-4 1.333c-1.32.44-1.98.66-2.357 1.184S9 7.492 9 8.882V12l12-4v-.45c0-2.533 0-3.8-.83-4.398c-.831-.599-2.032-.198-4.435.603Z"/></g></svg>
                                    <span class="truncate">{{ $video->sound_name ?? 'Original sound' }}</span>
                                </div>
                            </div>

                            {{-- BARRA AZIONI ORIZZONTALE --}}
                            <div class="flex items-center gap-2 px-4 py-3 border-t border-b border-white/[0.06]">
                                <form method="POST" action="{{ route('videos.like', $video) }}" data-async-form data-count-target="[data-like-count='{{ $video->id }}']" data-like-form class="flex-1">@csrf
                                    <button type="submit" data-like-button class="w-full flex items-center justify-center gap-1.5 rounded-full py-2 transition active:scale-95 {{ $video->is_liked ? 'bg-(--accent)/15 text-(--accent)' : 'bg-white/[0.06] text-white hover:bg-white/[0.1]' }}" aria-pressed="{{ $video->is_liked ? 'true' : 'false' }}" aria-label="Mi piace">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"><path d="M12 5.5C7.5.826 2 4.275 2 9.138s4.02 7.454 6.962 9.774C10 19.729 11 20.5 12 20.5"/><path d="M12 5.5C16.5.826 22 4.275 22 9.138s-4.02 7.454-6.962 9.774C14 19.729 13 20.5 12 20.5" opacity=".5"/></g></svg>
                                        <span class="text-[13px] font-semibold tabular-nums" data-like-count="{{ $video->id }}">{{ $video->likes_count >= 1000 ? number_format($video->likes_count / 1000, 1) . 'k' : number_format($video->likes_count) }}</span>
                                    </button>
                                </form>
                                <button type="button" class="flex-1 flex items-center justify-center gap-1.5 rounded-full py-2 bg-white/[0.06] text-white hover:bg-white/[0.1] transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"/><path stroke-linecap="round" d="M9.5 10a.5.5 0 1 1 0-1m5 0a.5.5 0 1 1 0-1m-7.5 3a.5.5 0 1 1 0-1m5 0a.5.5 0 1 1 0-1" opacity=".5"/></g></svg>
                                    <span class="text-[13px] font-semibold tabular-nums">{{ $video->comments_count >= 1000 ? number_format($video->comments_count / 1000, 1) . 'k' : number_format($video->comments_count) }}</span>
                                </button>
                                <form method="POST" action="{{ route('videos.repost', $video) }}" data-async-form data-count-target="[data-repost-count='{{ $video->id }}']" class="flex-1">@csrf
                                    <button type="submit" data-repost-button class="w-full flex items-center justify-center gap-1.5 rounded-full py-2 transition active:scale-95 {{ $video->is_reposted ? 'bg-(--accent)/15 text-(--accent)' : 'bg-white/[0.06] text-white hover:bg-white/[0.1]' }}" aria-pressed="{{ $video->is_reposted ? 'true' : 'false' }}" aria-label="Ripubblica">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"><path d="M17 3l4 4-4 4"/><path d="M21 7H8.5a4 4 0 0 0-4 4v1"/><path d="M7 21l-4-4 4-4"/><path d="M3 17h12.5a4 4 0 0 0 4-4v-1"/></g></svg>
                                        <span class="text-[13px] font-semibold tabular-nums" data-repost-count="{{ $video->id }}">{{ $video->reposts_count >= 1000 ? number_format($video->reposts_count / 1000, 1) . 'k' : number_format($video->reposts_count) }}</span>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('videos.save', $video) }}" data-async-form data-count-target="[data-save-count='{{ $video->id }}']" class="flex-1">@csrf
                                    <button type="submit" data-save-button class="w-full flex items-center justify-center gap-1.5 rounded-full py-2 transition active:scale-95 {{ $video->is_saved ? 'bg-yellow-500/15 text-yellow-400' : 'bg-white/[0.06] text-white hover:bg-white/[0.1]' }}" aria-pressed="{{ $video->is_saved ? 'true' : 'false' }}" aria-label="Salva">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 16.09v-4.992c0-4.29 0-6.433-1.318-7.766C18.364 2 16.242 2 12 2S5.636 2 4.318 3.332S3 6.81 3 11.098v4.993c0 3.096 0 4.645.734 5.321c.35.323.792.526 1.263.58c.987.113 2.14-.907 4.445-2.946c1.02-.901 1.529-1.352 2.118-1.47c.29-.06.59-.06.88 0c.59.118 1.099.569 2.118 1.47c2.305 2.039 3.458 3.059 4.445 2.945c.47-.053.913-.256 1.263-.579c.734-.676.734-2.224.734-5.321Z"/><path stroke-linecap="round" d="M15 6H9" opacity=".5"/></g></svg>
                                        <span class="text-[13px] font-semibold tabular-nums" data-save-count="{{ $video->id }}">{{ $video->saves_count >= 1000 ? number_format($video->saves_count / 1000, 1) . 'k' : number_format($video->saves_count) }}</span>
                                    </button>
                                </form>
                                <button type="button" class="h-9 w-9 flex items-center justify-center rounded-full bg-white/[0.06] text-white hover:bg-white/[0.1] transition" data-share-modal="1" data-share-video-id="{{ $video->id }}" data-share-url="{{ route('videos.show', $video) }}" data-share-title="{{ $video->title }}" data-share-thumb="{{ $video->thumbnail_url }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 11.5a2.5 2.5 0 1 1-5 0a2.5 2.5 0 0 1 5 0Z"/><path stroke-linecap="round" d="M14.32 16.802L9 13.29m5.42-6.45L9.1 10.352" opacity=".5"/><path d="M19 18.5a2.5 2.5 0 1 1-5 0a2.5 2.5 0 0 1 5 0Zm0-13a2.5 2.5 0 1 1-5 0a2.5 2.5 0 0 1 5 0Z"/></g></svg>
                                </button>
                                <button type="button" class="h-9 w-9 flex items-center justify-center rounded-full bg-white/[0.06] text-white hover:bg-white/[0.1] transition" data-more-menu-target="more-menu-{{ $video->id }}" aria-label="Altro">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="5" cy="12" r="2"/><circle cx="12" cy="12" r="2" opacity=".5"/><circle cx="19" cy="12" r="2"/></g></svg>
                                </button>
                            </div>

                            {{-- SEZIONE COMMENTI --}}
                            <div class="flex-1 min-h-0">
                                <livewire:comment-section :video="$video" wire:key="comments-{{ $video->id }}" />
                            </div>
                        </div>
                    </div>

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

                    {{-- MODAL SEGNALAZIONE --}}
                    @include('videos.partials.report-modal', ['video' => $video])

                </div>

            </article>
            @endforeach

            @include('videos.partials.feed-end')
        </div>
        @else
        <div class="flex min-h-0 flex-1 items-center justify-center text-zinc-500">
            <div class="text-center space-y-4">
                <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white/5 text-zinc-500 mx-auto">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z"/></svg>
                </span>
                <div>
                    <p class="text-lg font-semibold text-zinc-400">{{ __('feed.following_empty_title') }}</p>
                    <p class="text-sm text-zinc-600 mt-1">{{ __('feed.following_empty_hint') }}</p>
                </div>
                <a href="{{ route('explore.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-white/10 bg-white/5 px-4 py-2 text-sm font-semibold text-white hover:bg-white/10 transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    {{ __("feed.explore_creators") }}
                </a>
            </div>
        </div>
        @endif

        @include('videos.partials.share-modal')
    </div>
</x-layout>

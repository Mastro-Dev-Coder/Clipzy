<div class="group relative overflow-hidden rounded-[20px] bg-black shadow-[0_16px_42px_rgba(0,0,0,0.34)]" data-reel-card data-reel-card-stage
    data-like-url="{{ route('videos.like', $video) }}"
    data-save-url="{{ route('videos.save', $video) }}"
    data-repost-url="{{ route('videos.repost', $video) }}"
    data-profile-url="{{ route('profile.show', $video->user->username) }}"
    data-reel-url="{{ route('videos.show', $video) }}"
    data-is-liked="{{ ($video->is_liked ?? false) ? '1' : '0' }}"
    data-is-saved="{{ ($video->is_saved ?? false) ? '1' : '0' }}"
    data-is-reposted="{{ ($video->is_reposted ?? false) ? '1' : '0' }}"
    data-likes-count="{{ $video->likes_count }}"
    data-saves-count="{{ $video->saves_count }}"
    data-reposts-count="{{ $video->reposts_count }}">
    <a href="{{ route('videos.show', $video) }}" class="block relative z-10 aspect-[9/16] overflow-hidden" data-reel-card-link>
        @if ($video->thumbnail_path)
            <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        @else
            <div class="flex h-full items-center justify-center text-sm text-zinc-500">No thumb</div>
        @endif

        @if (($video->media_type ?? 'video') === 'video')
            <video data-reel-card-video
                class="absolute inset-0 z-10 h-full w-full object-cover opacity-0 transition-opacity duration-300 group-hover:opacity-100"
                playsinline muted loop preload="metadata" poster="{{ $video->thumbnail_url }}"
                controlslist="nodownload noplaybackrate" disablepictureinpicture>
                <source src="{{ $video->video_url }}" type="video/mp4">
            </video>
            <button type="button"
                class="absolute left-1/2 top-1/2 z-20 flex h-12 w-12 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-black/55 text-white transition hover:bg-black/65 hover:scale-105"
                data-feed-overlay-play aria-label="Play">
                <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" data-overlay-icon="play">
                    <path
                        d="M20.4086 9.35258C22.5305 10.5065 22.5305 13.4935 20.4086 14.6474L7.59662 21.6145C5.53435 22.736 3 21.2763 3 18.9671L3 5.0329C3 2.72368 5.53435 1.26402 7.59661 2.38548L20.4086 9.35258Z"
                        stroke="currentColor" stroke-width="1.5"></path>
                </svg>
                <svg class="hidden h-6 w-6" fill="currentColor" viewBox="0 0 24 24" data-overlay-icon="pause">
                    <path
                        d="M2 6C2 4.11438 2 3.17157 2.58579 2.58579C3.17157 2 4.11438 2 6 2C7.88562 2 8.82843 2 9.41421 2.58579C10 3.17157 10 4.11438 10 6V18C10 19.8856 10 20.8284 9.41421 21.4142C8.82843 22 7.88562 22 6 22C4.11438 22 3.17157 22 2.58579 21.4142C2 20.8284 2 19.8856 2 18V6Z"
                        stroke="currentColor" stroke-width="1.5"></path>
                    <path opacity="0.5"
                        d="M14 6C14 4.11438 14 3.17157 14.5858 2.58579C15.1716 2 16.1144 2 18 2C19.8856 2 20.8284 2 21.4142 2.58579C22 3.17157 22 4.11438 22 6V18C22 19.8856 22 20.8284 21.4142 21.4142C20.8284 22 19.8856 22 18 22C16.1144 22 15.1716 22 14.5858 21.4142C14 20.8284 14 19.8856 14 18V6Z"
                        stroke="currentColor" stroke-width="1.5"></path>
                </svg>
            </button>
        @endif
    </a>

    <div class="absolute inset-x-0 bottom-0 z-20 bg-gradient-to-t from-black/80 via-black/25 to-transparent p-3">
        <div class="flex items-center gap-2">
            <a href="{{ route('profile.show', $video->user->username) }}" class="shrink-0 group/avatar">
                <div data-story-avatar="{{ $video->user->id }}" class="h-7 w-7 rounded-full overflow-hidden border border-white/30 transition-all group-hover/avatar:ring-(--accent)/60 group-hover/avatar:scale-105">
                    @if ($video->user->avatar_url)
                        <img src="{{ $video->user->avatar_url }}" alt="{{ $video->user->username }}"
                            class="h-full w-full object-cover">
                    @else
                        <div
                            class="h-full w-full bg-gradient-to-br from-cyan-400 to-rose-500 flex items-center justify-center text-[9px] font-bold text-white">
                            {{ $video->user->initials() }}
                        </div>
                    @endif
                </div>
            </a>
            <div class="min-w-0 flex-1">
                <a href="{{ route('profile.show', $video->user->username) }}"
                    class="truncate text-xs font-semibold text-white transition hover:text-(--accent)">
                    {{ '@' . $video->user->username }}</a>
                <p class="truncate text-[11px] text-zinc-300">
                    {{ \Illuminate\Support\Str::limit($video->title, 46) }}</p>
            </div>
            <div class="flex items-center gap-2 text-[11px] text-zinc-200">
                <span class="inline-flex items-center gap-1"><x-icon.solar name="heart"
                        class="h-3.5 w-3.5" />{{ number_format($video->likes_count) }}</span>
                <span class="inline-flex items-center gap-1"><x-icon.solar name="chat-round-dots"
                        class="h-3.5 w-3.5" />{{ number_format($video->comments_count) }}</span>
            </div>
        </div>
    </div>

    {{-- CONTEXT MENU --}}
    <div class="fixed z-[9999] hidden min-w-[220px] rounded-xl border border-white/[0.08] bg-zinc-900/95 p-1.5 text-sm text-zinc-200 shadow-2xl backdrop-blur-xl"
        data-context-menu>
        <button type="button" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left hover:bg-white/[0.06] transition-colors"
            data-context-action="toggle-play">
            <x-icon.solar name="play-circle" class="h-4 w-4 shrink-0" />
            <span data-preview-label>Anteprima</span>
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

        <button type="button" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left transition-colors {{ ($video->is_liked ?? false) ? 'bg-(--accent)/15 text-(--accent)' : 'hover:bg-white/[0.06]' }}"
            data-context-action="toggle-like">
            <x-icon.solar name="heart" class="h-4 w-4 shrink-0" />
            <span data-like-label>{{ ($video->is_liked ?? false) ? __('feed.unlike_label') : __('feed.like_label') }}</span>
            <span data-like-count-menu class="ml-auto text-xs text-white/40 tabular-nums">{{ $video->likes_count }}</span>
        </button>
        <button type="button" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left transition-colors {{ ($video->is_saved ?? false) ? 'bg-yellow-500/15 text-yellow-400' : 'hover:bg-white/[0.06]' }}"
            data-context-action="toggle-save">
            <x-icon.solar name="bookmark" class="h-4 w-4 shrink-0" />
            <span data-save-label>{{ ($video->is_saved ?? false) ? __('feed.unsave_label') : __('feed.save_label') }}</span>
            <span data-save-count-menu class="ml-auto text-xs text-white/40 tabular-nums">{{ $video->saves_count }}</span>
        </button>
        <button type="button" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left transition-colors {{ ($video->is_reposted ?? false) ? 'bg-(--accent)/15 text-(--accent)' : 'hover:bg-white/[0.06]' }}"
            data-context-action="toggle-repost">
            <x-icon.solar name="repeat" class="h-4 w-4 shrink-0" />
            <span data-repost-label>{{ ($video->is_reposted ?? false) ? __('feed.unrepost') : __('feed.repost') }}</span>
            <span data-repost-count-menu class="ml-auto text-xs text-white/40 tabular-nums">{{ $video->reposts_count }}</span>
        </button>

        <div class="my-1 h-px bg-white/[0.06]"></div>

        <button type="button" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left hover:bg-white/[0.06] transition-colors"
            data-context-action="open-reel">
            <x-icon.solar name="eye" class="h-4 w-4 shrink-0" />
            <span>Apri reel</span>
        </button>
        <button type="button" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left hover:bg-white/[0.06] transition-colors"
            data-context-action="view-profile">
            <x-icon.solar name="user" class="h-4 w-4 shrink-0" />
            <span>{{ __("feed.profile_of") }} {{ '@' . $video->user->username }}</span>
        </button>
    </div>
</div>

@props([
    'type' => 'db',
    'sound' => null,
    'track' => null,
    'badge' => null,
    'badgeClass' => '',
    'iconBg' => 'bg-white/[0.06]',
    'iconColor' => 'text-zinc-400',
    'savedIds' => [],
])

@php
    if ($type === 'track' && $track) {
        $title = $track['title'] ?? '';
        $artist = $track['artist'] ?? '';
        $hasArtwork = !empty($track['artwork']);
        $artwork = $track['artwork'] ?? '';
        $dataAttrs = "data-stream-url=\"{$track['stream_url']}\" data-artwork=\"{$track['artwork']}\" data-title=\"{$title}\" data-artist=\"{$artist}\"";
    } else {
        $title = $sound->title ?? '';
        $artist = $sound->creator_name ?: 'Creator';
        $hasArtwork = false;
        $dataAttrs = "data-sound-id=\"{$sound->id}\" data-title=\"{$title}\" data-artist=\"{$artist}\" data-preview-url=\"{$sound->preview_url}\"";
    }
@endphp

<button type="button"
    class="sound-item group flex w-full items-center gap-3 rounded-xl border border-transparent px-3 py-2.5 text-left transition-colors hover:border-white/10 hover:bg-white/[0.08]"
    {!! $dataAttrs !!}>
    @if ($type === 'track' && $hasArtwork)
        <img src="{{ $artwork }}" class="h-10 w-10 shrink-0 rounded-lg object-cover" alt="" loading="lazy">
    @else
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $iconBg }}">
            <svg viewBox="0 0 24 24" class="h-5 w-5 {{ $iconColor }}" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M9 18V5l12-2v13" />
                <circle cx="6" cy="18" r="3" />
                <circle cx="18" cy="16" r="3" />
            </svg>
        </span>
    @endif
    <div class="min-w-0 flex-1">
        <div class="flex items-center gap-2">
            <span class="truncate text-sm font-semibold text-white">{{ $title }}</span>
            @if ($badge)
                <span class="ml-auto shrink-0 rounded px-1.5 py-0.5 text-[9px] font-bold tracking-wide uppercase {{ $badgeClass }}">{{ $badge }}</span>
            @elseif ($type === 'db')
                <span
                    class="sound-save-btn ml-auto shrink-0 cursor-pointer rounded p-0.5 transition-colors @if (in_array($sound->id, $savedIds)) text-(--accent) @else text-zinc-500 hover:text-(--accent) @endif"
                    data-sound-id="{{ $sound->id }}"
                    data-saved="@if (in_array($sound->id, $savedIds)) 1 @else 0 @endif"
                    role="button" tabindex="0">
                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5"
                        fill="@if (in_array($sound->id, $savedIds)) currentColor @else none @endif"
                        stroke="currentColor" stroke-width="2">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                    </svg>
                </span>
            @endif
        </div>
        <span class="block truncate text-[11px] text-zinc-500">{{ $artist }}</span>
    </div>
    <span class="sound-play-indicator invisible group-hover:visible flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-(--accent)/15 text-(--accent)">
        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="currentColor">
            <polygon points="5,3 19,12 5,21" />
        </svg>
    </span>
</button>

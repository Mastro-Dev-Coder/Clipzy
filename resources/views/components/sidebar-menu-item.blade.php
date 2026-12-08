@props(['item'])

<a href="{{ $item['route'] }}"
    class="group relative flex items-center gap-3 rounded-lg px-3 py-2.5 text-[15px] font-medium transition-all duration-200 {{ $item['active'] ? 'text-(--text-primary)' : 'text-(--text-secondary) hover:bg-(--bg-hover) hover:text-(--text-primary)' }}"
    style="{{ $item['active'] ? 'background: linear-gradient(90deg, rgba(var(--accent-rgb), 0.14), transparent 72%); box-shadow: inset 3px 0 0 var(--accent);' : '' }}">
    @if (array_key_exists('avatar', $item))
        <span
            class="flex h-[22px] w-[22px] shrink-0 items-center justify-center overflow-hidden rounded-full ring-2 {{ $item['active'] ? 'ring-(--accent)' : 'ring-(--border-strong)' }}">
            @if ($item['avatar'])
                <img src="{{ $item['avatar'] }}" class="h-full w-full object-cover" alt="">
            @else
                <span
                    class="flex h-full w-full items-center justify-center bg-gradient-to-br from-purple-500 to-rose-500 text-[9px] font-bold text-white">{{ \Illuminate\Support\Str::upper(mb_substr($item['label'], 0, 1)) }}</span>
            @endif
        </span>
    @else
        <x-icon.solar :name="$item['icon']" class="h-[22px] w-[22px] shrink-0"
            style="color: {{ $item['active'] ? 'var(--accent)' : '#a1a1aa' }}" />
    @endif
    <span class="truncate">{{ $item['label'] }}</span>
    @if (!empty($item['dot']) && !empty($item['dotCount']) && $item['dotCount'] > 0)
        <span class="relative ml-auto h-2 w-2" title="{{ $item['dotCount'] }}">
            <span class="absolute inset-0 animate-ping rounded-full opacity-60"
                style="background: {{ $item['dotColor'] ?? 'var(--accent)' }};"></span>
            <span class="absolute inset-0 rounded-full"
                style="background: {{ $item['dotColor'] ?? 'var(--accent)' }}; box-shadow: 0 0 8px {{ $item['dotColor'] ?? 'var(--accent)' }};"></span>
        </span>
    @endif
</a>

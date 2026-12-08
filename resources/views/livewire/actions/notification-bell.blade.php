<div class="relative" data-notification-bell-root wire:poll.5s="loadNotifications">
    <button type="button" data-notification-bell wire:click="toggle" aria-label="{{ __('notifications.title') }}"
        class="relative inline-flex h-9 w-9 items-center justify-center rounded-full border border-white/10 bg-white/5 text-zinc-400 transition hover:bg-white/10 hover:text-white">
        <x-icon.solar name="bell" class="h-[22px] w-[22px]" />
        @if ($unreadCount > 0)
            <span data-notification-badge
                class="absolute -right-0.5 -top-0.5 flex h-[18px] min-w-[18px] items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white ring-2 ring-[#0f0f0f]">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
        @endif
    </button>

    @if ($open)
        <div data-notification-panel
            class="absolute right-0 top-[calc(100%+10px)] z-50 w-[340px] overflow-hidden rounded-2xl border border-white/10 bg-[#161616]/95 shadow-2xl backdrop-blur-xl">
            <div class="flex items-center justify-between border-b border-white/[0.06] px-4 py-3">
                <div class="flex items-center gap-2">
                    <x-icon.solar name="bell" class="h-4 w-4 text-zinc-500" />
                    <p class="text-sm font-bold text-white">{{ __('notifications.title') }}</p>
                    @if ($unreadCount > 0)
                        <span class="rounded-full bg-rose-500/15 px-2 py-0.5 text-[10px] font-bold text-rose-400">{{ $unreadCount }}</span>
                    @endif
                </div>
                @if ($unreadCount > 0)
                    <button type="button" wire:click="markAllAsRead"
                        class="text-xs font-semibold transition hover:opacity-80" style="color: var(--accent)">{{ __('notifications.mark_all_read') }}</button>
                @endif
            </div>

            <div class="max-h-[380px] overflow-y-auto custom-scrollbar">
                @forelse ($notifications as $notification)
                    <a href="{{ $notification['url'] }}" wire:key="notification-{{ $notification['id'] }}"
                        wire:click.prevent="openNotification({{ $notification['id'] }})"
                        class="flex items-start gap-3 px-4 py-3 transition hover:bg-white/[0.05] {{ $notification['is_read'] ? '' : 'bg-white/[0.03]' }}">
                        <span class="relative mt-0.5 h-9 w-9 shrink-0">
                            <span data-static-avatar
                                class="flex h-full w-full items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-cyan-400 to-rose-500">
                                @if ($notification['actor']['avatar_url'])
                                    <img src="{{ $notification['actor']['avatar_url'] }}" class="h-full w-full object-cover" />
                                @else
                                    <span
                                        class="flex h-full w-full items-center justify-center text-[10px] font-bold text-white">{{ $notification['actor']['initials'] }}</span>
                                @endif
                            </span>
                            <x-notification-icon :type="$notification['type']" size="sm"
                                class="absolute -bottom-0.5 -right-0.5 z-10 border-2 border-[#141417]" />
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-[13px] font-semibold text-white">{{ '@' . $notification['actor']['username'] }}</span>
                            <span class="block text-[12px] leading-snug text-zinc-400">{{ $notification['message'] }}</span>
                            <span class="mt-1 block text-[10px] text-zinc-600">{{ $notification['human_time'] }}</span>
                        </span>
                        @if (! $notification['is_read'])
                            <span class="mt-2 h-2 w-2 shrink-0 rounded-full"
                                style="background: var(--accent); box-shadow: 0 0 8px var(--accent);"></span>
                        @endif
                    </a>
                @empty
                    <div class="flex flex-col items-center gap-2 px-6 py-10 text-center">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-white/[0.04]">
                            <x-icon.solar name="bell" class="h-5 w-5 text-zinc-600" />
                        </span>
                        <p class="text-sm font-medium text-zinc-400">{{ __('notifications.none') }}</p>
                        <p class="text-xs text-zinc-600">{{ __('notifications.empty_hint') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    @endif
</div>

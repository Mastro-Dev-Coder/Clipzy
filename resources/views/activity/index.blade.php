<x-layout :title="__('activity.title') . ' · ' . \App\Models\AppSetting::get('site_name')">
    <section class="h-full overflow-y-auto custom-scrollbar">
        <div class="relative mx-auto max-w-3xl space-y-6 px-6 py-6">
            <div class="pointer-events-none absolute -top-24 right-4 h-80 w-80 rounded-full opacity-20 blur-3xl"
                style="background: radial-gradient(circle, var(--accent), transparent 65%);"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full opacity-15 blur-3xl"
                style="background: radial-gradient(circle, var(--accent-2), transparent 65%);"></div>

            <div class="relative flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl text-white shadow-lg shadow-(--accent)/25"
                    style="background: var(--accent-grad);">
                    <x-icon.solar name="bell" class="h-6 w-6" />
                </div>
                <div class="min-w-0">
                    <h1 class="text-2xl font-bold tracking-tight text-white">{{ __('activity.title') }}</h1>
                    <p class="mt-0.5 text-sm text-zinc-400">{{ __('activity.subtitle') }}</p>
                </div>
            </div>

            <div
                class="relative overflow-hidden rounded-3xl border border-white/[0.08] bg-gradient-to-br from-[#1a1a1f]/95 via-[#141417]/95 to-[#101013]/95 p-5 backdrop-blur-xl sm:p-6">
                <div class="pointer-events-none absolute -right-20 -top-24 h-64 w-64 rounded-full opacity-20 blur-3xl"
                    style="background: radial-gradient(circle, var(--accent), transparent 65%);"></div>

                <div class="relative">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap gap-2">
                            @php
                                $tabs = [
                                    'all' => ['label' => 'Tutti', 'icon' => 'home'],
                                    'follow' => ['label' => 'Follow', 'icon' => 'user'],
                                    'like' => ['label' => 'Mi piace', 'icon' => 'heart'],
                                    'comment' => ['label' => 'Commenti', 'icon' => 'comment'],
                                    'message' => ['label' => 'Messaggi', 'icon' => 'send'],
                                    'repost' => ['label' => 'Ripost', 'icon' => 'share'],
                                ];
                            @endphp
                            @foreach ($tabs as $key => $tab)
                                <a href="{{ route('activity.index', $key !== 'all' ? ['type' => $key] : []) }}"
                                    class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-semibold transition-all duration-200 {{ $type === $key ? 'border-(--accent)/40 bg-(--accent)/15 text-(--accent)' : 'border-white/[0.08] bg-white/[0.04] text-zinc-400 hover:bg-white/[0.08] hover:text-white' }}">
                                    <x-icon.solar :name="$tab['icon']" class="h-3.5 w-3.5" />
                                    {{ $tab['label'] }}
                                    <span class="text-[10px] opacity-70">{{ number_format($counts[$key] ?? 0) }}</span>
                                </a>
                            @endforeach
                        </div>

                        @if ($unreadCount > 0)
                            <form method="POST" action="{{ route('activity.read-all') }}">
                                @csrf
                                <button type="submit"
                                    class="inline-flex items-center gap-1.5 rounded-full border border-(--accent)/30 bg-(--accent)/10 px-3.5 py-1.5 text-xs font-semibold text-(--accent) transition-colors hover:bg-(--accent)/20">
                                    <x-icon.solar name="check-circle" class="h-3.5 w-3.5" />
                                    Segna tutto come letto
                                </button>
                            </form>
                        @endif
                    </div>

                    <div class="divide-y divide-white/[0.05]">
                        @forelse ($notifications as $notification)
                            @php $url = \App\Http\Controllers\ActivityController::urlFor($notification); @endphp
                            <a href="{{ $url !== '#' ? $url : '#' }}" {{ $url === '#' ? 'onclick="return false;"' : '' }}
                                class="flex items-start gap-3 rounded-xl px-2 py-3 transition hover:bg-white/[0.04]">
                                <span class="relative mt-0.5 flex h-10 w-10 shrink-0">
                                    <span data-static-avatar
                                        class="flex h-full w-full items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-cyan-400 to-rose-500">
                                        @if ($notification->actor?->avatar_url)
                                            <img src="{{ $notification->actor->avatar_url }}"
                                                class="h-full w-full object-cover" />
                                        @else
                                            <span
                                                class="flex h-full w-full items-center justify-center text-[10px] font-bold text-white">{{ $notification->actor?->initials() ?? 'S' }}</span>
                                        @endif
                                    </span>
                                    <x-notification-icon :type="$notification->type"
                                        class="absolute -bottom-0.5 -right-0.5 z-10 border-2 border-[#141417]" />
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-semibold text-white">
                                        {{ $notification->actor?->username ? '@' . $notification->actor->username : 'Sistema' }}
                                    </span>
                                    <span class="block text-[13px] leading-snug text-zinc-400">{{ $notification->message }}</span>
                                    <span class="mt-1 block text-[11px] text-zinc-600">{{ $notification->created_at?->diffForHumans() }}</span>
                                </span>
                                @if (! $notification->is_read)
                                    <span class="mt-2 h-2 w-2 shrink-0 rounded-full"
                                        style="background: var(--accent); box-shadow: 0 0 8px var(--accent);"></span>
                                @endif
                            </a>
                        @empty
                            <div class="flex flex-col items-center gap-2 px-6 py-12 text-center">
                                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-white/[0.04]">
                                    <x-icon.solar name="bell" class="h-6 w-6 text-zinc-600" />
                                </span>
                                <p class="text-sm font-medium text-zinc-400">{{ __('activity.none') }}tà</p>
                                <p class="text-xs text-zinc-600">Le tue attività appariranno qui in tempo reale.</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-5">
                        {{ $notifications->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark theme-dark">
@php
    $brandName = \App\Models\AppSetting::get('site_name', config('app.name', 'Clipzy'));
    $brandLogo = \App\Models\AppSetting::get('site_logo');
    $sidebarCreators = auth()->check()
        ? auth()->user()->following()->limit(7)->get()
        : \App\Models\User::query()
            ->withCount('followers')
            ->whereIn('role', ['creator', 'admin'])
            ->orderByDesc('followers_count')
            ->limit(7)
            ->get();

    $menuItems = [
        [
            'label' => __('nav.for_you'),
            'route' => route('feed.index'),
            'icon' => 'home',
            'active' => request()->routeIs('home', 'feed.*'),
            'accent' => '#fe2c55',
        ],
        [
            'label' => __('nav.following'),
            'route' => route('following.index'),
            'icon' => 'user-plus',
            'active' => request()->routeIs('following.*'),
            'accent' => '#25f4ee',
        ],
        [
            'label' => __('nav.creators'),
            'route' => route('creators.index'),
            'icon' => 'users',
            'active' => request()->routeIs('creators.*'),
            'accent' => '#a855f7',
        ],
        [
            'label' => __('nav.explore'),
            'route' => route('explore.index'),
            'icon' => 'compass',
            'active' => request()->routeIs('explore.*', 'sounds.*'),
            'accent' => '#f97316',
        ],
        [
            'label' => __('nav.reels'),
            'route' => route('reels.index'),
            'icon' => 'play',
            'active' => request()->routeIs('reels.*'),
            'accent' => '#22d3ee',
        ],
        [
            'label' => __('nav.live'),
            'route' => route('live.index'),
            'icon' => 'live',
            'active' => request()->routeIs('live.*'),
            'accent' => '#ef4444',
        ],
    ];

    $headerData = null;
    if (auth()->check()) {
        $authUser = auth()->user();
        $videoIds = \App\Models\Video::query()->where('user_id', $authUser->id)->pluck('id');

        $messageItems = \App\Models\Comment::query()
            ->with(['user', 'video'])
            ->whereIn('video_id', $videoIds)
            ->where('user_id', '!=', $authUser->id)
            ->latest()
            ->limit(5)
            ->get();

        $notificationItems = \App\Models\Comment::query()
            ->with(['user', 'video', 'parent'])
            ->whereNotNull('parent_id')
            ->whereHas('parent', fn($q) => $q->where('user_id', $authUser->id))
            ->where('user_id', '!=', $authUser->id)
            ->latest()
            ->limit(5)
            ->get();

        $headerData = [
            'messages_count' => $messageItems->count(),
            'notifications_count' => $notificationItems->count(),
            'messages' => $messageItems,
            'notifications' => $notificationItems,
        ];
    }
@endphp

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'Clipzy') }}</title>
    <script>
        window.GIPHY_KEY = '{{ \App\Models\AppSetting::get('giphy_api_key', config('services.giphy.key')) }}';
    </script>
    <script>
        (function() {
            const saved = localStorage.getItem('theme') || 'dark';
            const root = document.documentElement;
            root.classList.toggle('dark', saved === 'dark');
            root.classList.toggle('theme-dark', saved === 'dark');
            root.classList.toggle('theme-light', saved !== 'dark');
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('components.i18n-js')
</head>

<body class="min-h-screen bg-zinc-50 text-zinc-900 antialiased dark:bg-zinc-900 dark:text-zinc-100">

    <header
        class="sticky top-0 z-50 mx-auto mt-3 w-[calc(100%-24px)] max-w-[1360px] rounded-2xl border border-zinc-200/80 bg-white/70 p-3 backdrop-blur-xl/65 dark:border-white/10 dark:bg-white/5">
        <div class="mx-auto grid w-full grid-cols-[220px_minmax(0,1fr)_260px] items-center gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                @if ($brandLogo)
                    <img src="{{ asset('storage/' . ltrim($brandLogo, '/')) }}" alt="{{ $brandName }}"
                        class="h-7 w-7 rounded-lg object-cover ring-1 ring-black/5 dark:ring-white/10" />
                @else
                    <span class="h-3.5 w-3.5 rounded-full bg-gradient-to-br from-cyan-400 to-rose-500"></span>
                @endif
                <span
                    class="text-2xl font-extrabold tracking-tight text-zinc-900 dark:text-zinc-100">{{ $brandName }}</span>
            </a>
            <div class="relative mx-auto w-full max-w-[560px]">
                <livewire:global-search />
            </div>
            <div class="ml-auto flex items-center gap-2">
                <details class="relative">
                    <summary
                        class="relative inline-flex h-9 w-9 cursor-pointer list-none items-center justify-center rounded-full border border-zinc-900/10 bg-white/80 text-zinc-600 transition-colors hover:bg-zinc-100 hover:text-zinc-900 dark:border-white/15 dark:bg-white/10 dark:text-zinc-100 dark:hover:bg-white/15 dark:hover:text-white"
                        aria-label="{{ __('header.language') }}" title="{{ __('header.language') }}">
                        <x-icon.solar name="globe" class="h-4.5 w-4.5" />
                    </summary>
                    <div
                        class="absolute right-0 z-50 mt-2 w-40 rounded-xl border border-zinc-200/80 bg-white p-1 text-zinc-800 shadow-2xl backdrop-blur-xl dark:border-white/10 dark:bg-zinc-900/95 dark:text-zinc-100">
                        @foreach (['it' => __('header.italian'), 'en' => __('header.english')] as $code => $label)
                            <form method="POST" action="{{ route('locale.switch') }}">
                                @csrf
                                <input type="hidden" name="locale" value="{{ $code }}">
                                <button type="submit"
                                    class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-left text-xs font-semibold transition-colors {{ app()->getLocale() === $code ? 'text-(--accent) bg-zinc-100 dark:bg-white/10' : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-white/10' }}">
                                    {{ $label }}
                                    @if (app()->getLocale() === $code)
                                        <x-icon.solar name="check-read" class="ml-auto h-3.5 w-3.5" />
                                    @endif
                                </button>
                            </form>
                        @endforeach
                    </div>
                </details>
                <button id="theme-toggle" type="button"
                    class="relative inline-flex h-9 w-9 cursor-pointer list-none items-center justify-center rounded-full border border-zinc-900/10 bg-white/80 text-zinc-600 transition-colors hover:bg-zinc-100 hover:text-zinc-900 dark:border-white/15 dark:bg-white/10 dark:text-zinc-100 dark:hover:bg-white/15 dark:hover:text-white"
                    aria-label="{{ __('header.theme') }}" title="{{ __('header.theme') }}">
                    <x-icon.solar name="sun" class="h-4 w-4 hidden" data-theme-icon="sun" />
                    <x-icon.solar name="moon" class="h-4 w-4 hidden" data-theme-icon="moon" />
                </button>
                @auth
                    <a href="{{ route('videos.upload', ['is_reel' => 1]) }}"
                        class="inline-flex h-9 items-center gap-1.5 rounded-full bg-gradient-to-r from-red-500 to-yellow-500 px-4 text-xs font-semibold text-white shadow-lg shadow-amber-500/20 transition-all duration-200 hover:from-amber-400 hover:to-orange-400 hover:shadow-amber-400/30 active:scale-95 dark:from-red-500 dark:to-orange-600 dark:hover:from-amber-400 dark:hover:to-orange-500">
                        <x-icon.solar name="play" class="h-4 w-4" />
                        <span class="hidden sm:inline">{{ __("header.upload") }}</span>
                    </a>
                    <details class="relative">
                        <summary
                            class="relative inline-flex h-9 w-9 cursor-pointer list-none items-center justify-center rounded-full border border-zinc-900/10 bg-white/80 text-zinc-600 transition-colors hover:bg-zinc-100 hover:text-zinc-900 dark:border-white/15 dark:bg-white/10 dark:text-zinc-100 dark:hover:bg-white/15 dark:hover:text-white"
                            aria-label="{{ __("header.messages") }}">
                            <x-icon.solar name="chat-round-dots" class="h-4.5 w-4.5" />
                            @if (($headerData['messages_count'] ?? 0) > 0)
                                <span
                                    class="absolute -right-0.5 -top-0.5 rounded-full bg-cyan-500 px-1 text-[10px] font-bold text-white">{{ $headerData['messages_count'] }}</span>
                            @endif
                        </summary>
                        <div
                            class="absolute right-0 z-50 mt-2 w-80 rounded-xl border border-zinc-200/80 bg-white p-2 text-zinc-800 shadow-2xl backdrop-blur-xl dark:border-white/10 dark:bg-zinc-900/95 dark:text-zinc-100">
                            <p class="px-2 py-1 text-xs font-bold uppercase tracking-wide text-zinc-400">{{ __("header.messages") }}</p>
                            @forelse ($headerData['messages'] ?? [] as $msg)
                                <a href="{{ route('videos.show', $msg->video) }}"
                                    class="block rounded-lg px-2 py-2 hover:bg-zinc-100 dark:hover:bg-white/10">
                                    <p class="text-xs font-semibold">{{ $msg->user->username }}</p>
                                    <p class="truncate text-xs text-zinc-500 dark:text-zinc-300">
                                        {{ \Illuminate\Support\Str::limit($msg->body, 70) }}</p>
                                </a>
                            @empty
                                <p class="px-2 py-2 text-xs text-zinc-400">{{ __("header.no_new_messages") }}</p>
                            @endforelse
                        </div>
                    </details>

                    <details class="relative">
                        <summary
                            class="relative inline-flex h-9 w-9 cursor-pointer list-none items-center justify-center rounded-full border border-zinc-900/10 bg-white/80 text-zinc-600 transition-colors hover:bg-zinc-100 hover:text-zinc-900 dark:border-white/15 dark:bg-white/10 dark:text-zinc-100 dark:hover:bg-white/15 dark:hover:text-white"
                            aria-label="{{ __("header.notifications") }}">
                            <x-icon.solar name="bell" class="h-4.5 w-4.5" />
                            @if (($headerData['notifications_count'] ?? 0) > 0)
                                <span
                                    class="absolute -right-0.5 -top-0.5 rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white">{{ $headerData['notifications_count'] }}</span>
                            @endif
                        </summary>
                        <div
                            class="absolute right-0 z-50 mt-2 w-80 rounded-xl border border-zinc-200/80 bg-white p-2 text-zinc-800 shadow-2xl backdrop-blur-xl dark:border-white/10 dark:bg-zinc-900/95 dark:text-zinc-100">
                            <p class="px-2 py-1 text-xs font-bold uppercase tracking-wide text-zinc-400">{{ __("header.notifications") }}</p>
                            @forelse ($headerData['notifications'] ?? [] as $note)
                                <a href="{{ route('videos.show', $note->video) }}"
                                    class="block rounded-lg px-2 py-2 hover:bg-zinc-100 dark:hover:bg-white/10">
                                    <p class="text-xs font-semibold">{{ $note->user->username }} {{ __("header.replied") }}</p>
                                    <p class="truncate text-xs text-zinc-500 dark:text-zinc-300">
                                        {{ \Illuminate\Support\Str::limit($note->body, 70) }}</p>
                                </a>
                            @empty
                                <p class="px-2 py-2 text-xs text-zinc-400">{{ __("header.no_new_notifications") }}</p>
                            @endforelse
                        </div>
                    </details>
                @else
                    <a href="{{ route('login') }}"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-zinc-900/10 bg-white/80 text-zinc-600 transition-colors hover:bg-zinc-100 hover:text-zinc-900 dark:border-white/15 dark:bg-white/10 dark:text-zinc-100 dark:hover:bg-white/15 dark:hover:text-white"
                        aria-label="{{ __("header.messages") }}">
                        <x-icon.solar name="chat-round-dots" class="h-4.5 w-4.5" />
                    </a>
                    <a href="{{ route('login') }}"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-zinc-900/10 bg-white/80 text-zinc-600 transition-colors hover:bg-zinc-100 hover:text-zinc-900 dark:border-white/15 dark:bg-white/10 dark:text-zinc-100 dark:hover:bg-white/15 dark:hover:text-white"
                        aria-label="{{ __("header.notifications") }}">
                        <x-icon.solar name="bell" class="h-4.5 w-4.5" />
                    </a>
                @endauth
                @auth
                    <a href="{{ route('profile.show', auth()->user()) }}"
                        class="inline-flex h-9 w-9 items-center justify-center overflow-hidden rounded-full border border-white/15 bg-white/10"
                        aria-label="{{ __("header.profile") }}">
                        @if (auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->username }}"
                                class="h-full w-full object-cover">
                        @else
                            <span class="text-[10px] font-bold text-white">{{ auth()->user()->initials() }}</span>
                        @endif
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-zinc-900/10 bg-white/80 text-zinc-600 transition-colors hover:bg-zinc-100 hover:text-zinc-900 dark:border-white/15 dark:bg-white/10 dark:text-zinc-100 dark:hover:bg-white/15 dark:hover:text-white"
                        aria-label="{{ __("nav.login") }}">
                        <x-icon.solar name="user" class="h-4.5 w-4.5" />
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <div class="mx-auto grid w-full max-w-[1360px] grid-cols-[196px_minmax(0,1fr)] gap-3 px-3 py-3">
        <aside class="space-y-3">
            <div
                class="rounded-2xl border border-zinc-200/80 bg-white/70 p-3 backdrop-blur-xl/65 dark:border-white/10 dark:bg-white/5">
                <p class="mb-2 text-sm font-bold">{{ __("nav.menu") }}</p>
                <nav class="space-y-1">
                    @foreach ($menuItems as $item)
                        <a href="{{ $item['route'] }}"
                            class="flex items-center gap-2 rounded-lg px-2 py-2 text-sm font-semibold transition-all duration-200 {{ $item['active'] ? 'text-zinc-900 dark:text-white' : 'text-zinc-700 dark:text-zinc-300 hover:bg-white/5' }}"
                            style="{{ $item['active'] ? 'background: linear-gradient(90deg, ' . $item['accent'] . '1f, transparent 75%); box-shadow: inset 3px 0 0 ' . $item['accent'] . '; color: ' . $item['accent'] . ';' : '' }}">
                            <x-icon.solar :name="$item['icon']" class="h-4 w-4"
                                style="{{ $item['active'] ? 'color: ' . $item['accent'] . ';' : '' }}" />
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            @auth
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-2 rounded-2xl border border-orange-200/70 bg-orange-50/70 px-3 py-3 text-sm font-semibold text-orange-700 backdrop-blur-xl/65 transition-colors hover:bg-orange-100/80 dark:border-orange-500/15 dark:bg-orange-500/8 dark:text-orange-300 dark:hover:bg-orange-500/15">
                        <x-icon.solar name="chart-square" class="h-5 w-5" />
                        <span>{{ __("nav.admin_panel") }}</span>
                    </a>
                @endif

                <div
                    class="rounded-2xl border border-zinc-200/80 bg-white/70 p-3 backdrop-blur-xl/65 dark:border-white/10 dark:bg-white/5">
                    <p class="mb-2 text-sm font-bold">{{ __("nav.my_profile") }}</p>
                    <nav class="space-y-1">
                        <a href="{{ route('profile.show', auth()->user()) }}"
                            class="flex items-center gap-2 rounded-lg px-2 py-2 text-sm font-semibold text-zinc-700 dark:text-zinc-300 hover:text-cyan-600 dark:hover:text-cyan-400">
                            <x-icon.solar name="user" class="h-4 w-4" />
                            <span>{{ __("nav.profile") }}</span>
                        </a>
                        <a href="{{ route('profile.edit') }}"
                            class="flex items-center gap-2 rounded-lg px-2 py-2 text-sm font-semibold text-zinc-700 dark:text-zinc-300 hover:text-cyan-600 dark:hover:text-cyan-400">
                            <x-icon.solar name="settings" class="h-4 w-4" />
                            <span>{{ __("nav.edit_profile") }}</span>
                        </a>
                    </nav>
                </div>
            @endauth

            <div
                class="rounded-2xl border border-zinc-200/80 bg-white/70 p-3 backdrop-blur-xl/65 dark:border-white/10 dark:bg-white/5">
                <p class="mb-2 text-sm font-bold">{{ __("nav.subscribed_accounts") }}</p>
                <div class="space-y-2">
                    @forelse ($sidebarCreators as $creator)
                        <a href="{{ route('profile.show', $creator) }}" class="flex items-center gap-2">
                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-rose-400 to-cyan-400 text-[10px] font-bold text-white">
                                {{ $creator->initials() }}</div>
                            <div class="min-w-0">
                                <p
                                    class="truncate text-sm font-semibold text-zinc-900 dark:text-zinc-100">
                                    {{ $creator->username }}</p>
                                <p class="truncate text-xs text-zinc-500 dark:text-zinc-400">{{ __("nav.author_nickname") }}</p>
                            </div>
                        </a>
                    @empty
                        <p class="text-sm text-zinc-400">{{ __("nav.no_creators") }}</p>
                    @endforelse
                </div>
            </div>

            <div
                class="rounded-2xl border border-zinc-200/80 bg-white/70 p-3 text-center text-zinc-600 backdrop-blur-xl/65 dark:border-white/10 dark:bg-white/5 dark:text-white">
                <a href="{{ route('sounds.index') }}"
                    class="block text-sm font-bold dark:text-white text-zinc-900">{{ __("nav.show_all_links") }}</a>
                <p class="mt-8 text-xs">Terms of license, etc.</p>
                <p class="mt-1 text-xs">&copy; 2026 TikTok</p>
            </div>
        </aside>

        <main class="min-w-0">{{ $slot }}</main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const html = document.documentElement;
            const btn = document.getElementById('theme-toggle');
            const sun = btn?.querySelector('[data-theme-icon="sun"]');
            const moon = btn?.querySelector('[data-theme-icon="moon"]');
            const saved = localStorage.getItem('theme') || 'dark';

            html.classList.toggle('dark', saved === 'dark');
            html.classList.toggle('theme-dark', saved === 'dark');
            html.classList.toggle('theme-light', saved !== 'dark');

            const syncThemeUi = () => {
                const isDark = html.classList.contains('dark');
                sun?.classList.toggle('hidden', isDark);
                moon?.classList.toggle('hidden', !isDark);
            };
            syncThemeUi();

            btn?.addEventListener('click', function() {
                const isDark = html.classList.contains('dark');
                html.classList.toggle('dark', !isDark);
                html.classList.toggle('theme-dark', !isDark);
                html.classList.toggle('theme-light', isDark);
                localStorage.setItem('theme', isDark ? 'light' : 'dark');
                syncThemeUi();
            });
        });
    </script>
</body>

</html>

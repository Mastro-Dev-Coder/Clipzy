<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}" class="theme-dark dark">
@php
    $viewer = auth()->user();
    $followingIds = $viewer ? $viewer->following()->pluck('users.id') : collect();

    $sidebarCreators = $viewer
        ? $viewer
            ->following()
            ->withCount(['followers', 'following', 'videos'])
            ->limit(7)
            ->get()
        : \App\Models\User::query()
            ->withCount(['followers', 'following', 'videos'])
            ->whereIn('role', ['creator', 'admin'])
            ->orderByDesc('followers_count')
            ->limit(7)
            ->get();

    $theme = \App\Services\ThemeService::colors();
    $since = now()->subHours(24);

    $newFeed = \App\Models\Video::query()
        ->where('status', 'published')
        ->where('is_approved', true)
        ->where('published_at', '>=', $since)
        ->count();

    $newSubscriptions = 0;
    if ($viewer && $followingIds->isNotEmpty()) {
        $newSubscriptions = \App\Models\Video::query()
            ->where('status', 'published')
            ->where('is_approved', true)
            ->whereIn('user_id', $followingIds)
            ->where('published_at', '>=', $since)
            ->count();
    }

    $newSounds = \App\Models\Sound::query()->where('created_at', '>=', $since)->count();
    $liveCount = \App\Models\Live::query()->where('status', 'live')->count();

    $menuItems = [
        [
            'label' => __('nav.for_you'),
            'icon' => 'home',
            'route' => route('feed.index'),
            'active' => request()->routeIs('home', 'feed.*'),
            'dot' => true,
            'dotColor' => 'var(--accent)',
            'dotCount' => $newFeed,
        ],
        [
            'label' => 'Subscriptions',
            'icon' => 'users',
            'route' => route('following.index'),
            'active' => request()->routeIs('following.*'),
            'dot' => true,
            'dotColor' => 'var(--accent)',
            'dotCount' => $newSubscriptions,
        ],
        [
            'label' => __('nav.discover'),
            'icon' => 'compass',
            'route' => route('explore.index'),
            'active' => request()->routeIs('explore.*', 'sounds.*'),
            'dot' => false,
        ],
        [
            'label' => __('nav.live'),
            'icon' => 'live',
            'route' => route('live.index'),
            'active' => request()->routeIs('live.*'),
            'dot' => true,
            'dotColor' => '#ef4444',
            'dotCount' => $liveCount,
        ],
    ];

    if ($viewer) {
        $menuItems = array_merge($menuItems, [
            [
                'label' => __('nav.messages'),
                'icon' => 'send',
                'route' => route('messages.index'),
                'active' => request()->routeIs('messages.*'),
                'dot' => false,
            ],
            [
                'label' => __('nav.activity'),
                'icon' => 'bell',
                'route' => route('activity.index'),
                'active' => request()->routeIs('activity.*'),
                'dot' => false,
            ],
        ]);
    }

    $accountItems = $viewer ? [
        [
            'label' => __('nav.profile'),
            'avatar' => $viewer->avatar_url,
            'route' => route('profile.show', $viewer),
            'active' => (request()->routeIs('profile.show') && request()->route('user')?->is($viewer) && request('tab', 'videos') !== 'saved')
                || request()->routeIs('profile.edit', 'profile.update'),
            'dot' => false,
        ],
        [
            'label' => __('nav.saved'),
            'icon' => 'bookmark',
            'route' => route('profile.show', ['user' => $viewer, 'tab' => 'saved']),
            'active' => request()->routeIs('profile.show') && request()->route('user')?->is($viewer) && request('tab') === 'saved',
            'dot' => false,
        ],
        [
            'label' => __('nav.upload_reel'),
            'icon' => 'upload',
            'route' => route('videos.upload'),
            'active' => request()->routeIs('videos.upload', 'videos.store'),
            'dot' => false,
        ],
        [
            'label' => __('nav.settings'),
            'icon' => 'settings',
            'route' => route('settings.index'),
            'active' => request()->routeIs('settings.*', 'security.edit', 'appearance.edit'),
            'dot' => false,
        ],
    ] : [];

    $discoverItems = [
        [
            'label' => __('nav.sounds'),
            'icon' => 'music',
            'route' => route('sounds.index'),
            'active' => request()->routeIs('sounds.*'),
            'dot' => false,
        ],
        [
            'label' => __('nav.creators'),
            'icon' => 'sparkles',
            'route' => route('creators.index'),
            'active' => request()->routeIs('creators.*'),
            'dot' => false,
        ],
    ];
@endphp

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? \App\Models\AppSetting::get('site_name') }}</title>
    @php $siteFavicon = \App\Models\AppSetting::get('site_favicon'); @endphp
    @if ($siteFavicon)
        <link rel="shortcut icon" href="{{ asset('storage/' . $siteFavicon) }}" type="image/x-icon">
    @endif
    <script>
        (function() {
            const saved = localStorage.getItem('theme') === 'light' ? 'light' : 'dark';
            document.documentElement.classList.toggle('dark', saved === 'dark');
            document.documentElement.classList.toggle('theme-dark', saved === 'dark');
            document.documentElement.classList.toggle('theme-light', saved !== 'dark');
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('components.i18n-js')
    <script>
        window.GIPHY_KEY = '{{ \App\Models\AppSetting::get('giphy_api_key', config('services.giphy.key')) }}';
    </script>
    @livewireStyles
    <style>
        :root {
            --accent: {{ $theme['primary'] }};
            --accent-2: {{ $theme['secondary'] }};
            --accent-rgb: {{ $theme['primary_rgb'] }};
            --accent-2-rgb: {{ $theme['secondary_rgb'] }};
            --accent-grad: linear-gradient(135deg, {{ $theme['primary'] }}, {{ $theme['secondary'] }});
        }
    </style>
</head>

<body class="h-screen overflow-hidden bg-(--bg-primary) text-(--text-primary) antialiased font-sans">

    {{-- HEADER --}}
    <header
        class="fixed top-0 left-0 right-0 z-[60] flex h-[60px] items-center justify-between border-b border-(--border-medium) bg-(--bg-primary)/95 px-4 backdrop-blur-md">
        <div class="flex items-center gap-5">
            <a href="{{ route('home') }}" class="flex items-center gap-1.5">
                @if (\App\Models\AppSetting::get('site_logo'))
                    <img src="{{ asset('storage/' . \App\Models\AppSetting::get('site_logo')) }}"
                        alt="{{ \App\Models\AppSetting::get('site_name') }}" class="h-8 w-8">
                @endif
                <span
                    class="text-xl font-bold text-(--text-primary) hidden sm:inline">{{ \App\Models\AppSetting::get('site_name') }}</span>
            </a>
        </div>
        <div class="hidden md:block max-w-md flex-1 px-6">
            <livewire:global-search />
        </div>
        <div class="flex items-center gap-4">
            @auth
                <a href="{{ route('videos.upload') }}" title="{{ __("nav.upload_reel") }}"
                    class="inline-flex items-center gap-1.5 rounded-full border border-(--border-strong) bg-(--bg-hover) px-3.5 py-1.5 text-sm font-semibold text-(--text-secondary) transition-all duration-200 hover:bg-(--bg-hover-strong) hover:text-(--text-primary) active:scale-95">
                    <x-icon.solar name="upload" class="h-4.5 w-4.5" />
                    <span class="hidden sm:inline">{{ __("nav.upload") }}</span>
                </a>
                <livewire:actions.notification-bell />
                <a href="{{ route('messages.index') }}"
                    class="relative inline-flex h-9 w-9 items-center justify-center rounded-full border border-(--border-strong) bg-(--bg-hover) text-(--text-secondary) transition hover:bg-(--bg-hover-strong) hover:text-(--text-primary)">
                    <x-icon.solar name="chat-round-dots" class="h-5 w-5" />
                </a>
                <button type="button" x-data="{ isDark: localStorage.getItem('theme') !== 'light' }"
                    x-on:click="
                        isDark = !isDark;
                        localStorage.setItem('theme', isDark ? 'dark' : 'light');
                        const root = document.documentElement;
                        root.classList.toggle('dark', isDark);
                        root.classList.toggle('theme-dark', isDark);
                        root.classList.toggle('theme-light', !isDark);
                    "
                    :title="isDark ? '{{ __('common.dark_theme') }}' : '{{ __('common.light_theme') }}'"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-(--border-strong) bg-(--bg-hover) text-(--text-secondary) transition hover:bg-(--bg-hover-strong) hover:text-(--text-primary)">
                    <x-icon.solar x-show="isDark" name="moon" class="h-5 w-5" />
                    <x-icon.solar x-show="!isDark" name="sun-1" class="h-5 w-5" x-cloak />
                </button>
                <details class="relative">
                    <summary
                        class="inline-flex h-9 w-9 cursor-pointer list-none items-center justify-center rounded-full border border-(--border-strong) bg-(--bg-hover) text-(--text-secondary) transition hover:bg-(--bg-hover-strong) hover:text-(--text-primary)"
                        aria-label="{{ __('header.language') }}" title="{{ __('header.language') }}">
                        <x-icon.solar name="globe" class="h-5 w-5" />
                    </summary>
                    <div
                        class="absolute right-0 z-[70] mt-2 w-40 rounded-xl border border-(--border-medium) bg-(--bg-secondary) p-1 shadow-2xl">
                        @foreach (['it' => __('header.italian'), 'en' => __('header.english')] as $code => $label)
                            <form method="POST" action="{{ route('locale.switch') }}">
                                @csrf
                                <input type="hidden" name="locale" value="{{ $code }}">
                                <button type="submit"
                                    class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-left text-xs font-semibold transition-colors {{ app()->getLocale() === $code ? 'text-(--accent) bg-(--bg-active)' : 'text-(--text-secondary) hover:bg-(--bg-hover) hover:text-(--text-primary)' }}">
                                    {{ $label }}
                                    @if (app()->getLocale() === $code)
                                        <x-icon.solar name="check-read" class="ml-auto h-3.5 w-3.5" />
                                    @endif
                                </button>
                            </form>
                        @endforeach
                    </div>
                </details>
                <a href="{{ route('profile.show', auth()->user()) }}"
                    class="h-9 w-9 overflow-hidden rounded-full bg-gradient-to-tr from-purple-500 to-rose-500 ring-2 ring-transparent hover:ring-(--text-primary)/40 transition">
                    @if (auth()->user()->avatar_url)
                        <img src="{{ auth()->user()->avatar_url }}" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full w-full items-center justify-center text-xs font-bold text-white">
                            {{ auth()->user()->initials() }}</div>
                    @endif
                </a>
            @else
                <a href="{{ route('login') }}"
                    class="rounded-lg bg-(--accent) px-5 py-2 text-sm font-semibold text-white shadow-lg shadow-(--accent)/25 transition hover:opacity-90">{{ __("nav.login") }}</a>
            @endauth
        </div>
    </header>

    {{-- LAYOUT PRINCIPALE --}}
    <div class="flex h-screen pt-[60px]">

        {{-- SIDEBAR SINISTRA --}}
        <aside
            class="hidden lg:flex flex-col w-[240px] xl:w-[280px] shrink-0 h-full border-r border-(--border-medium) bg-(--bg-primary) overflow-y-auto custom-scrollbar">
            <div class="p-3 space-y-2">
                {{-- Menu --}}
                <nav class="rounded-xl border border-(--bg-card-border) bg-(--bg-card) p-2 space-y-0.5">
                    @foreach ($menuItems as $item)
                        <x-sidebar-menu-item :item="$item" />
                    @endforeach
                </nav>

                @if (count($accountItems))
                    <p class="px-2 pt-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-(--text-muted)">{{ __("nav.your_account") }}</p>
                <nav class="rounded-xl bg-(--bg-card) border border-(--bg-card-border) p-2 space-y-0.5">
                        @foreach ($accountItems as $item)
                            <x-sidebar-menu-item :item="$item" />
                        @endforeach
                    </nav>
                @endif

                <p class="px-2 pt-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-(--text-muted)">{{ __("nav.explore_section") }}</p>
                <nav class="rounded-xl bg-(--bg-card) border border-(--bg-card-border) p-2 space-y-0.5">
                    @foreach ($discoverItems as $item)
                        <x-sidebar-menu-item :item="$item" />
                    @endforeach
                </nav>

                {{-- Pannello Admin (solo per gli amministratori) --}}
                @if ($viewer?->is_admin)
                    <div class="mt-3">
                        <nav
                            class="rounded-xl border border-amber-500/20 bg-gradient-to-br from-amber-500/[0.06] via-white/[0.02] to-white/[0.01] p-2">
                            <a href="{{ route('admin.dashboard') }}"
                                class="group relative flex items-center gap-3 overflow-hidden rounded-lg px-3 py-2.5 text-[15px] font-medium text-amber-800 transition-all duration-200 hover:bg-amber-500/10 hover:text-amber-950 dark:text-amber-100 dark:hover:text-white">

                                <div
                                    class="relative flex h-9 w-9 items-center justify-center rounded-lg border border-amber-500/20 bg-amber-500/10">
                                    <svg viewBox="0 0 24 24" class="h-5 w-5 text-amber-400" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round">
                                        </g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path opacity="0.5"
                                                d="M3 10.4167C3 7.21907 3 5.62028 3.37752 5.08241C3.75503 4.54454 5.25832 4.02996 8.26491 3.00079L8.83772 2.80472C10.405 2.26824 11.1886 2 12 2C12.8114 2 13.595 2.26824 15.1623 2.80472L15.7351 3.00079C18.7417 4.02996 20.245 4.54454 20.6225 5.08241C21 5.62028 21 7.21907 21 10.4167C21 10.8996 21 11.4234 21 11.9914C21 17.6294 16.761 20.3655 14.1014 21.5273C13.38 21.8424 13.0193 22 12 22C10.9807 22 10.62 21.8424 9.89856 21.5273C7.23896 20.3655 3 17.6294 3 11.9914C3 11.4234 3 10.8996 3 10.4167Z"
                                                stroke="currentColor" stroke-width="1.5"></path>
                                            <path
                                                d="M10.8613 8.36335C11.3679 7.45445 11.6213 7 12 7C12.3787 7 12.6321 7.45445 13.1387 8.36335L13.2698 8.59849C13.4138 8.85677 13.4858 8.98591 13.598 9.07112C13.7103 9.15633 13.8501 9.18796 14.1296 9.25122L14.3842 9.30881C15.3681 9.53142 15.86 9.64273 15.977 10.0191C16.0941 10.3955 15.7587 10.7876 15.088 11.572L14.9144 11.7749C14.7238 11.9978 14.6285 12.1092 14.5857 12.2471C14.5428 12.385 14.5572 12.5336 14.586 12.831L14.6122 13.1018C14.7136 14.1482 14.7644 14.6715 14.4579 14.9041C14.1515 15.1367 13.6909 14.9246 12.7697 14.5005L12.5314 14.3907C12.2696 14.2702 12.1387 14.2099 12 14.2099C11.8613 14.2099 11.7304 14.2702 11.4686 14.3907L11.2303 14.5005C10.3091 14.9246 9.84847 15.1367 9.54206 14.9041C9.23565 14.6715 9.28635 14.1482 9.38776 13.1018L9.41399 12.831C9.44281 12.5336 9.45722 12.385 9.41435 12.2471C9.37147 12.1092 9.27617 11.9978 9.08557 11.7749L8.91204 11.572C8.2413 10.7876 7.90593 10.3955 8.02297 10.0191C8.14001 9.64273 8.63194 9.53142 9.61581 9.30881L9.87035 9.25122C10.1499 9.18796 10.2897 9.15633 10.402 9.07112C10.5142 8.98591 10.5862 8.85677 10.7302 8.59849L10.8613 8.36335Z"
                                                stroke="currentColor" stroke-width="1.5"></path>
                                        </g>
                                    </svg>
                                    <span
                                        class="absolute -right-1 -top-1 flex h-4 w-4 items-center justify-center rounded-full bg-amber-400 text-[9px] font-black text-black">
                                        â˜…
                                    </span>
                                </div>

                                <div class="flex flex-col leading-tight">
                                    <span class="font-semibold">
                                        {{ __("nav.admin_area") }}
                                    </span>

                                    <span class="text-xs text-amber-200/60">
                                        {{ __("nav.admin_subtitle") }}
                                    </span>
                                </div>

                            </a>
                        </nav>
                    </div>
                @endif

                {{-- Subscribed Accounts --}}
                <div class="rounded-xl bg-(--bg-card) border border-(--bg-card-border) p-3">
                    <h3 class="px-1 mb-2 text-xs font-semibold text-(--text-muted) tracking-wide">{{ __("nav.subscriptions_list") }}</h3>
                    <div class="space-y-1">
                        @forelse ($sidebarCreators as $creator)
                            <a href="{{ route('profile.show', $creator) }}"
                                class="flex items-center gap-3 rounded-lg px-2 py-2 hover:bg-(--bg-hover) transition">
                                <div
                                    class="h-9 w-9 shrink-0 rounded-full overflow-hidden bg-gradient-to-br from-teal-400 to-orange-500">
                                    @if ($creator->avatar_url)
                                        <img src="{{ $creator->avatar_url }}" class="h-full w-full object-cover" />
                                    @else
                                        <div
                                            class="flex h-full w-full items-center justify-center text-xs font-bold text-white">
                                            {{ $creator->initials() }}</div>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-(--text-primary)">{{ $creator->name }}
                                    </p>
                                    <p class="truncate text-[11px] text-(--text-muted)">{{ '@' . $creator->username }}</p>
                                </div>
                            </a>
                        @empty
                            <p class="text-xs text-(--text-muted) px-2 py-2">{{ __("nav.not_following_anyone") }}</p>
                        @endforelse
                    </div>
                    @auth
                        <a href="{{ route('following.index') }}"
                            class="mt-2 block w-full rounded-lg bg-(--bg-hover) py-2 text-center text-xs font-medium text-(--text-secondary) hover:bg-(--bg-hover-strong) hover:text-(--text-primary) transition">{{ __('nav.see_all') }}</a>
                    @endauth
                </div>

                {{-- Footer --}}
                <div class="rounded-xl bg-(--bg-card) border border-(--bg-card-border) p-3">
                    <div class="flex flex-wrap items-center justify-center gap-x-3 gap-y-1">
                        <a href="{{ route('terms') }}"
                            class="text-[11px] text-(--text-muted) hover:text-(--text-primary) transition">{{ __("nav.terms") }}</a>
                        <a href="{{ route('privacy') }}"
                            class="text-[11px] text-(--text-muted) hover:text-(--text-primary) transition">{{ __("nav.privacy") }}</a>
                        <a href="{{ route('cookie.policy') }}"
                            class="text-[11px] text-(--text-muted) hover:text-(--text-primary) transition">{{ __("nav.cookies") }}</a>
                        <a href="{{ route('contact') }}"
                            class="text-[11px] text-(--text-muted) hover:text-(--text-primary) transition">{{ __("nav.contact_us") }}</a>
                        <a href="{{ route('about') }}"
                            class="text-[11px] text-(--text-muted) hover:text-(--text-primary) transition">{{ __("nav.about_us") }}</a>
                    </div>
                    <p class="mt-2 text-[10px] text-(--text-dim)">© {{ date('Y') }}
                        {{ \App\Models\AppSetting::get('site_name') }}</p>
                </div>

                {{-- Profilo e Logout --}}
                @auth
                    <div class="rounded-xl bg-(--bg-card) border border-(--bg-card-border) p-2 space-y-1">
                        <a href="{{ route('profile.show', auth()->user()) }}"
                            class="flex items-center gap-3 rounded-lg px-2 py-2 hover:bg-(--bg-hover) transition">
                            <div
                                class="h-9 w-9 shrink-0 overflow-hidden rounded-full bg-gradient-to-br from-purple-500 to-rose-500">
                                @if (auth()->user()->avatar_url)
                                    <img src="{{ auth()->user()->avatar_url }}" class="h-full w-full object-cover" />
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-xs font-bold text-white">
                                        {{ auth()->user()->initials() }}</div>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-(--text-primary)">{{ auth()->user()->username }}</p>
                                <p class="truncate text-[11px] text-(--text-muted)">{{ __("nav.profile") }}</p>
                            </div>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="flex w-full items-center gap-3 rounded-lg px-2 py-2 text-left text-sm font-medium text-(--text-secondary) hover:bg-(--bg-hover) hover:text-rose-600 dark:hover:text-rose-300 transition">
                                <svg class="h-[22px] w-[22px]" fill="none" stroke="currentColor" stroke-width="1.5"
                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                </svg>
                                <span>{{ __("nav.logout") }}</span>
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </aside>

        {{-- AREA CONTENUTO PRINCIPALE --}}
        <main class="relative flex-1 h-full overflow-hidden">
            {{ $slot }}
        </main>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: var(--scrollbar-thumb);
            border-radius: 9999px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: var(--scrollbar-thumb-hover);
        }
    </style>
    {{-- TOAST DI SISTEMA --}}
    <div id="toast-container" class="pointer-events-none fixed right-4 top-4 z-[200] flex flex-col items-end gap-2">
    </div>

    {{-- FLOATING PLAYER --}}
    <div id="floating-player" data-floating-player class="fixed bottom-5 right-5 z-[140] flex-col gap-2"
        style="display:none">
        <a data-floating-link href="#" target="_self" class="group relative block" aria-label="Apri il reel">
            <video data-floating-video playsinline
                class="h-52 w-32 rounded-2xl bg-black object-cover shadow-[0_12px_40px_rgba(0,0,0,0.6)] ring-1 ring-white/20"></video>
            <span data-floating-play-state class="pointer-events-none absolute inset-0 flex items-center justify-center text-white/80 opacity-0 transition-opacity group-hover:opacity-100"><span class="rounded-full bg-black/45 p-2 backdrop-blur-sm">â–¶</span></span>
            <span
                class="pointer-events-none absolute inset-0 rounded-2xl bg-black/20 opacity-0 transition-opacity group-hover:opacity-100"></span>
        </a>
        <button type="button" data-close-floating-player aria-label="Chiudi floating player"
            class="absolute -right-2 -top-2 flex h-7 w-7 items-center justify-center rounded-full bg-(--bg-tertiary) text-(--text-primary) shadow-lg ring-1 ring-(--border-strong) transition-colors hover:bg-(--bg-hover-strong)">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24">
                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.6">
                    <path d="m6 6 12 12M18 6 6 18" />
                </g>
            </svg>
        </button>
    </div>
    @include('videos.partials.stories-viewer')
    @livewireScripts
</body>

</html>

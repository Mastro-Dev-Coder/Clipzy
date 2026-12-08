<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}" class="theme-dark dark">
@php
    $brandName = \App\Models\AppSetting::get('site_name', config('app.name', 'Clipzy'));
    $brandLogo = \App\Models\AppSetting::get('site_logo');
    $currentRoute = request()->route()?->getName() ?? '';
    $pendingReports = \App\Models\Report::pending()->count();

    $navGroups = [
        'dashboard' => [
            'label' => __('admin.dashboard'),
            'icon' => 'chart-square',
            'route' => 'admin.dashboard',
        ],
        'content' => [
            'label' => __('admin.content'),
            'icon' => 'video-play',
            'sub' => [
                ['label' => __('admin.videos'), 'route' => 'admin.videos.index'],
                ['label' => __('admin.comments'), 'route' => 'admin.comments.index'],
                ['label' => __('admin.live_streaming'), 'route' => 'admin.live.index'],
            ],
        ],
        'reports' => [
            'label' => __('admin.reports'),
            'icon' => 'flag',
            'route' => 'admin.segnalazioni.index',
            'match' => 'admin.segnalazioni',
        ],
        'users' => [
            'label' => __('admin.users'),
            'icon' => 'users',
            'sub' => [
                ['label' => __('admin.all_users'), 'route' => 'admin.users.index'],
                ['label' => __('admin.creators'), 'route' => 'admin.creators.index'],
            ],
        ],
        'monetization' => [
            'label' => __('admin.monetization'),
            'icon' => 'dollar',
            'sub' => [
                ['label' => __('admin.payouts'), 'route' => 'admin.payouts.index'],
                ['label' => __('admin.report_files'), 'route' => 'admin.reports.index'],
            ],
        ],
        'settings' => [
            'label' => __('admin.system'),
            'icon' => 'settings',
            'sub' => [
                ['label' => __('admin.settings'), 'route' => 'admin.settings.index'],
                ['label' => __('admin.design'), 'route' => 'admin.settings.design'],
            ],
        ],
    ];

@endphp

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php $siteFavicon = \App\Models\AppSetting::get('site_favicon'); @endphp
    @if ($siteFavicon)
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $siteFavicon) }}">
    @endif
    <title>{{ $title ?? __('admin.panel') }} — {{ $brandName }}</title>
    <script>
        (function() {
            const saved = localStorage.getItem('theme') || 'dark';
            document.documentElement.classList.toggle('dark', saved === 'dark');
            document.documentElement.classList.toggle('theme-dark', saved === 'dark');
            document.documentElement.classList.toggle('theme-light', saved !== 'dark');
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .admin-sidebar {
            scrollbar-width: thin;
            scrollbar-color: rgba(0, 0, 0, 0.12) transparent;
        }

        .dark .admin-sidebar {
            scrollbar-color: rgba(255, 255, 255, 0.08) transparent;
        }

        .admin-sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .admin-sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .admin-sidebar::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.12);
            border-radius: 999px;
        }

        .dark .admin-sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.08);
        }
    </style>
</head>

<body class="min-h-screen bg-zinc-50 text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100">

    <div
        class="pointer-events-none fixed inset-0 bg-[radial-gradient(ellipse_at_top_left,rgba(20,184,166,0.06),transparent_50%),radial-gradient(ellipse_at_bottom_right,rgba(249,115,22,0.04),transparent_50%)] dark:bg-[radial-gradient(ellipse_at_top_left,rgba(20,184,166,0.10),transparent_50%),radial-gradient(ellipse_at_bottom_right,rgba(249,115,22,0.07),transparent_50%)]">
    </div>

    <div class="relative flex min-h-screen">
        <aside
            class="fixed bottom-0 left-0 top-0 z-40 flex w-[230px] flex-col border-r border-zinc-200/60 bg-white/80 backdrop-blur-2xl dark:border-zinc-700/30 dark:bg-zinc-900/70">
            <div class="flex h-16 shrink-0 items-center gap-3 border-b border-zinc-200/60 px-5 dark:border-zinc-700/30">
                @if ($brandLogo)
                    <img src="{{ asset('storage/' . ltrim($brandLogo, '/')) }}" alt="{{ $brandName }}"
                        class="h-7 w-7 rounded-lg object-cover ring-1 ring-black/5 dark:ring-white/10" />
                @else
                    <span
                        class="h-3.5 w-3.5 rounded-md bg-gradient-to-br from-teal-400 to-orange-500 ring-1 ring-black/10 dark:ring-white/20"></span>
                @endif
                <span
                    class="text-base font-bold tracking-tight text-zinc-800 dark:text-zinc-100">{{ $brandName }}</span>
                <span
                    class="ml-auto rounded-md border border-amber-500/20 bg-amber-500/8 px-1.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-amber-600 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-400">Admin</span>
            </div>

            <nav class="flex-1 overflow-y-auto overscroll-contain px-3 py-4 admin-sidebar" id="admin-sidebar-nav">
                <div class="flex flex-col gap-1">
                    @foreach ($navGroups as $key => $group)
                        @if (isset($group['route']))
                            @php
                                $isActive =
                                    $currentRoute === $group['route'] ||
                                    str_starts_with($currentRoute, $group['route'] . '.') ||
                                    (($group['match'] ?? null) &&
                                        str_starts_with($currentRoute, $group['match'] . '.'));
                            @endphp
                            <a href="{{ route($group['route']) }}"
                                class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-all duration-200 {{ $isActive ? 'bg-amber-500/10 text-amber-600 dark:bg-amber-500/12 dark:text-amber-400' : 'text-zinc-500 hover:bg-zinc-100 hover:text-zinc-700 dark:text-zinc-400 dark:hover:bg-zinc-800/40 dark:hover:text-zinc-200' }}">
                                <x-icon.solar name="{{ $group['icon'] }}" class="h-4.5 w-4.5 shrink-0" />
                                <span class="flex-1">{{ $group['label'] }}</span>
                                @if ($key === 'segnalazioni' && $pendingReports > 0)
                                    <span class="h-2 w-2 shrink-0 animate-pulse rounded-full bg-rose-400 shadow-[0_0_10px_rgba(251,113,133,0.95)]" title="{{ $pendingReports }} {{ __('admin.pending_reports') }}"></span>
                                @endif
                            </a>
                        @else
                        @php
                            $isGroupActive = false;
                            foreach ($group['sub'] as $item) {
                                if (
                                    $currentRoute === $item['route'] ||
                                    str_starts_with($currentRoute, $item['route'] . '.')
                                ) {
                                    $isGroupActive = true;
                                    break;
                                }
                            }
                        @endphp
                        <div class="flex flex-col" data-nav-group="{{ $key }}">
                            <button type="button" data-nav-toggle="{{ $key }}"
                                class="nav-group-btn flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left text-sm font-medium transition-all duration-200 {{ $isGroupActive ? 'bg-amber-500/10 text-amber-600 dark:bg-amber-500/12 dark:text-amber-400' : 'text-zinc-500 hover:bg-zinc-100 hover:text-zinc-700 dark:text-zinc-400 dark:hover:bg-zinc-800/40 dark:hover:text-zinc-200' }}">
                                <x-icon.solar name="{{ $group['icon'] }}" class="h-4.5 w-4.5 shrink-0" />
                                <span class="flex-1">{{ $group['label'] }}</span>
                                <svg class="nav-chevron h-3.5 w-3.5 transition-transform duration-200 {{ $isGroupActive ? 'rotate-90' : '' }}"
                                    fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                </svg>
                            </button>
                            <div
                                class="nav-submenu ml-3 mt-0.5 flex flex-col border-l border-zinc-200/60 pl-3 dark:border-zinc-700/30 {{ $isGroupActive ? '' : 'hidden' }}">
                                @foreach ($group['sub'] as $item)
                                    @php
                                        $isItemActive =
                                            $currentRoute === $item['route'] ||
                                            str_starts_with($currentRoute, $item['route'] . '.');
                                    @endphp
                                    <a href="{{ route($item['route']) }}"
                                        class="rounded-md px-3 py-1.5 text-sm transition-all duration-150 {{ $isItemActive ? 'bg-amber-500/10 font-semibold text-amber-600 dark:bg-amber-500/12 dark:text-amber-400' : 'text-zinc-500 hover:bg-zinc-100 hover:text-zinc-700 dark:text-zinc-400 dark:hover:bg-zinc-800/30 dark:hover:text-zinc-200' }}">
                                        {{ $item['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>
            </nav>

            <div class="shrink-0 border-t border-zinc-200/60 p-3 dark:border-zinc-700/30">
                <div class="flex flex-col gap-0.5">
                    <a href="{{ route('home') }}"
                        class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-zinc-500 transition-colors hover:bg-zinc-100 hover:text-zinc-700 dark:text-zinc-400 dark:hover:bg-zinc-800/30 dark:hover:text-zinc-200">
                        <x-icon.solar name="home" class="h-4.5 w-4.5" />
                        <span>{{ __('admin.back_to_site') }}</span>
                    </a>
                    @auth
                        <a href="{{ route('profile.show', auth()->user()) }}"
                            class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-zinc-500 transition-colors hover:bg-zinc-100 hover:text-zinc-700 dark:text-zinc-400 dark:hover:bg-zinc-800/30 dark:hover:text-zinc-200">
                            @if (auth()->user()->avatar_path)
                                <img src="{{ asset('storage/' . auth()->user()->avatar_path) }}"
                                    alt="{{ auth()->user()->name }}" class="h-6 w-6 rounded-full">
                            @else
                                <span
                                    class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-teal-400 to-orange-500 text-[9px] font-bold text-white">{{ auth()->user()->initials() }}</span>
                            @endif
                            <span class="truncate text-zinc-800 dark:text-zinc-100">{{ auth()->user()->name }}</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-zinc-500 transition-colors hover:bg-zinc-100 hover:text-zinc-700 dark:text-zinc-400 dark:hover:bg-zinc-800/30 dark:hover:text-zinc-200">
                                <x-icon.solar name="login" class="h-4.5 w-4.5" />
                                <span>{{ __('nav.logout') }}</span>
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </aside>

        <main class="ml-[230px] min-h-screen w-[calc(100%-230px)]">
            <header
                class="sticky top-0 z-30 border-b border-zinc-200/60 bg-white/70 px-8 py-3 backdrop-blur-2xl dark:border-zinc-700/30 dark:bg-zinc-900/60">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-lg font-bold tracking-tight text-zinc-800 dark:text-zinc-100">
                            {{ $title ?? __('admin.panel') }}</h1>
                    </div>
                    <div class="flex items-center gap-3">
                        <button id="theme-toggle" type="button"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-zinc-500 transition-colors hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800/50">
                            <x-icon.solar name="sun" class="h-4 w-4 hidden" data-theme-icon="sun" />
                            <x-icon.solar name="moon" class="h-4 w-4" data-theme-icon="moon" />
                        </button>
                    </div>
                </div>
            </header>

            <div class="p-8">
                @if (session('success'))
                    <div
                        class="mb-6 rounded-xl border border-emerald-500/20 bg-emerald-500/8 px-5 py-3 text-sm font-medium text-emerald-600 backdrop-blur-xl dark:border-emerald-500/25 dark:text-emerald-400">
                        {{ session('success') }}
                    </div>
                @endif
                {{ $slot }}
            </div>
        </main>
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

            const sidebar = document.getElementById('admin-sidebar-nav');
            if (sidebar) {
                const OPEN_CLS = ['bg-amber-500/10', 'bg-amber-500/12', 'text-amber-600', 'text-amber-400'];
                const CLOSED_CLS = ['text-zinc-500', 'text-zinc-400', 'dark:text-zinc-400'];

                const setClosed = (btn) => {
                    OPEN_CLS.forEach(function(c) { btn.classList.remove(c); });
                    btn.classList.add('text-zinc-500', 'dark:text-zinc-400');
                };
                const setOpen = (btn) => {
                    CLOSED_CLS.forEach(function(c) { btn.classList.remove(c); });
                    btn.classList.add('bg-amber-500/10', 'bg-amber-500/12', 'text-amber-600', 'text-amber-400');
                };

                sidebar.addEventListener('click', function(e) {
                    const toggleBtn = e.target.closest('[data-nav-toggle]');
                    if (!toggleBtn) return;
                    const group = toggleBtn.closest('[data-nav-group]');
                    const submenu = group.querySelector('.nav-submenu');
                    const chevron = group.querySelector('.nav-chevron');
                    const isOpen = !submenu.classList.contains('hidden');

                    sidebar.querySelectorAll('[data-nav-group]').forEach(function(g) {
                        if (g === group) return;
                        const s = g.querySelector('.nav-submenu');
                        const c = g.querySelector('.nav-chevron');
                        const b = g.querySelector('.nav-group-btn');
                        if (s) s.classList.add('hidden');
                        if (c) c.classList.remove('rotate-90');
                        if (b) setClosed(b);
                    });

                    if (isOpen) {
                        submenu.classList.add('hidden');
                        chevron.classList.remove('rotate-90');
                        setClosed(toggleBtn);
                    } else {
                        submenu.classList.remove('hidden');
                        chevron.classList.add('rotate-90');
                        setOpen(toggleBtn);
                    }
                });
            }
        });
    </script>
</body>

</html>

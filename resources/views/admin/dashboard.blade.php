<x-admin-layout :title="__('admin.dashboard')">
    @php
        $trendUp = $stats['users_this_week'] > 0 && $stats['total_users'] > 0;
        $videoTrendUp = $stats['videos_this_week'] > 0 && $stats['total_videos'] > 0;
        $maxChart = max($chartViews->max(), $chartVideos->max(), 1);
        $chartHeight = 200;
        $barMaxHeight = 160;
        $totalRoles = max($stats['total_users'], 1);
    @endphp

    <div class="mb-8">
        <p class="text-[11px] font-bold tracking-[.26em] uppercase text-amber-600 dark:text-amber-400">{{ __('admin.overview') }}</p>
        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('admin.admin_dashboard_of', ['app' => $brandName ?? 'Clipzy']) }}
        </p>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div
            class="group rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl transition-all duration-200 hover:border-zinc-300/60 dark:hover:border-zinc-600/40 hover:bg-white/85 dark:hover:bg-zinc-900/50">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.total_users') }}</span>
                <span
                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-500/12 text-amber-400 transition-all duration-200 group-hover:bg-amber-500/20">
                    <x-icon.solar name="users" class="h-4 w-4" />
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold tracking-tight text-zinc-800 dark:text-zinc-100">
                {{ number_format($stats['total_users']) }}</p>
            <div class="mt-2 flex items-center gap-2 text-xs text-zinc-500">
                <span
                    class="inline-flex items-center gap-1 rounded-full bg-emerald-500/10 px-2 py-0.5 text-emerald-400">
                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.5l7.5-7.5 7.5 7.5" />
                    </svg>
                    +{{ $stats['users_this_week'] }}
                </span>
                <span>{{ __('admin.this_week') }}</span>
            </div>
        </div>
        <div
            class="group rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl transition-all duration-200 hover:border-zinc-300/60 dark:hover:border-zinc-600/40 hover:bg-white/85 dark:hover:bg-zinc-900/50">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.total_videos') }}</span>
                <span
                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-violet-500/12 text-violet-400 transition-all duration-200 group-hover:bg-violet-500/20">
                    <x-icon.solar name="video-play" class="h-4 w-4" />
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold tracking-tight text-zinc-800 dark:text-zinc-100">
                {{ number_format($stats['total_videos']) }}</p>
            <div class="mt-2 flex items-center gap-2 text-xs text-zinc-500">
                <span class="inline-flex items-center gap-1 rounded-full bg-violet-500/10 px-2 py-0.5 text-violet-400">
                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.5l7.5-7.5 7.5 7.5" />
                    </svg>
                    +{{ $stats['videos_this_week'] }}
                </span>
                <span>{{ __('admin.this_week') }}</span>
            </div>
        </div>
        <div
            class="group rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl transition-all duration-200 hover:border-zinc-300/60 dark:hover:border-zinc-600/40 hover:bg-white/85 dark:hover:bg-zinc-900/50">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.legend_views') }}</span>
                <span
                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-sky-500/12 text-sky-400 transition-all duration-200 group-hover:bg-sky-500/20">
                    <x-icon.solar name="eye" class="h-4 w-4" />
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold tracking-tight text-zinc-800 dark:text-zinc-100">
                {{ number_format($stats['total_views']) }}</p>
            <div class="mt-2 flex items-center gap-2 text-xs text-zinc-500">
                <span
                    class="text-zinc-500 dark:text-zinc-400">{{ $stats['total_videos'] > 0 ? number_format($stats['total_views'] / $stats['total_videos']) : 0 }}</span>
                <span>{{ __('admin.avg_per_video') }}</span>
            </div>
        </div>
        <div
            class="group rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl transition-all duration-200 hover:border-zinc-300/60 dark:hover:border-zinc-600/40 hover:bg-white/85 dark:hover:bg-zinc-900/50">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.total_likes') }}</span>
                <span
                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-rose-500/12 text-rose-400 transition-all duration-200 group-hover:bg-rose-500/20">
                    <x-icon.solar name="heart" class="h-4 w-4" />
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold tracking-tight text-zinc-800 dark:text-zinc-100">
                {{ number_format($stats['total_likes']) }}</p>
            <div class="mt-2 flex items-center gap-2 text-xs text-zinc-500">
                <span
                    class="text-zinc-500 dark:text-zinc-400">{{ $stats['total_videos'] > 0 ? number_format($stats['total_likes'] / $stats['total_videos'], 1) : 0 }}</span>
                <span>{{ __('admin.avg_per_video') }}</span>
            </div>
        </div>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div
            class="group rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl transition-all duration-200 hover:border-zinc-300/60 dark:hover:border-zinc-600/40 hover:bg-white/85 dark:hover:bg-zinc-900/50">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.creators') }}</span>
                <span
                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-teal-500/12 text-teal-400 transition-all duration-200 group-hover:bg-teal-500/20">
                    <x-icon.solar name="user" class="h-4 w-4" />
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold tracking-tight text-zinc-800 dark:text-zinc-100">
                {{ number_format($stats['total_creators']) }}</p>
            <div class="mt-2 flex items-center gap-2 text-xs text-zinc-500">
                <span
                    class="inline-flex items-center gap-1 rounded-full bg-white/80 dark:bg-zinc-800/60 px-2 py-0.5 text-zinc-500 dark:text-zinc-400">
                    {{ number_format($stats['total_sounds']) }} {{ __('admin.sounds_word') }}
                </span>
                <span>{{ $stats['total_creators'] > 0 && $stats['total_users'] > 0 ? number_format(($stats['total_creators'] / $stats['total_users']) * 100, 1) : 0 }}%
                    {{ __('admin.of_users') }}</span>
            </div>
        </div>
        <div
            class="group rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl transition-all duration-200 hover:border-zinc-300/60 dark:hover:border-zinc-600/40 hover:bg-white/85 dark:hover:bg-zinc-900/50">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.comments') }}</span>
                <span
                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-cyan-500/12 text-cyan-400 transition-all duration-200 group-hover:bg-cyan-500/20">
                    <x-icon.solar name="comment" class="h-4 w-4" />
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold tracking-tight text-zinc-800 dark:text-zinc-100">
                {{ number_format($stats['total_comments']) }}</p>
            <div class="mt-2 flex items-center gap-2 text-xs text-zinc-500">
                <span
                    class="text-zinc-500 dark:text-zinc-400">{{ $stats['total_videos'] > 0 ? number_format($stats['total_comments'] / $stats['total_videos'], 1) : 0 }}</span>
                <span>{{ __('admin.avg_per_video') }}</span>
            </div>
        </div>
        <div
            class="group rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl transition-all duration-200 hover:border-zinc-300/60 dark:hover:border-zinc-600/40 hover:bg-white/85 dark:hover:bg-zinc-900/50">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.live_now') }}</span>
                <span
                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-rose-500/12 text-rose-400 transition-all duration-200 group-hover:bg-rose-500/20">
                    <x-icon.solar name="live" class="h-4 w-4" />
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <p class="text-2xl font-bold tracking-tight text-zinc-800 dark:text-zinc-100">{{ $stats['live_now'] }}
                </p>
                @if ($stats['live_now'] > 0)
                    <span class="relative flex h-2 w-2">
                        <span
                            class="absolute inline-flex h-full w-full animate-ping rounded-full bg-rose-400 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-rose-500"></span>
                    </span>
                @endif
            </div>
            <p class="mt-2 text-xs text-zinc-500">{{ __('admin.live_streams') }}</p>
        </div>
        <div
            class="group rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl transition-all duration-200 hover:border-zinc-300/60 dark:hover:border-zinc-600/40 hover:bg-white/85 dark:hover:bg-zinc-900/50">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.total_earnings') }}</span>
                <span
                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-500/12 text-emerald-400 transition-all duration-200 group-hover:bg-emerald-500/20">
                    <x-icon.solar name="dollar" class="h-4 w-4" />
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold tracking-tight text-zinc-800 dark:text-zinc-100">
                {{ number_format($stats['total_earnings'], 2) }}€</p>
            <p class="mt-2 text-xs text-zinc-500">
                <span class="inline-flex items-center gap-1 rounded-full bg-orange-500/10 px-2 py-0.5 text-orange-400">
                    <x-icon.solar name="clock-circle" class="h-3 w-3" />
                    {{ __('admin.pending_payouts', ['count' => $stats['pending_payouts']]) }}
                </span>
            </p>
        </div>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div
            class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl xl:col-span-2">
            <div class="mb-5 flex items-center justify-between">
                <h3 class="text-sm font-bold text-zinc-800 dark:text-zinc-100">{{ __('admin.trend_7_days') }}</h3>
                <div class="flex items-center gap-4">
                    <span class="flex items-center gap-1.5 text-xs text-zinc-500">
                        <span class="h-2.5 w-2.5 rounded-sm bg-gradient-to-b from-sky-400 to-sky-600"></span>
                        {{ __('admin.legend_views') }}
                    </span>
                    <span class="flex items-center gap-1.5 text-xs text-zinc-500">
                        <span class="h-2.5 w-2.5 rounded-sm bg-gradient-to-b from-amber-400 to-amber-600"></span> {{ __('admin.legend_videos') }}
                    </span>
                    <span class="flex items-center gap-1.5 text-xs text-zinc-500">
                        <span class="h-2.5 w-2.5 rounded-sm bg-gradient-to-b from-teal-400 to-teal-600"></span> {{ __('admin.legend_users') }}
                    </span>
                </div>
            </div>

            <div class="relative" style="height: {{ $chartHeight }}px;">
                <svg class="h-full w-full" viewBox="0 0 {{ count($chartLabels) * 80 }} {{ $chartHeight }}"
                    preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="viewsGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.9" />
                            <stop offset="100%" stop-color="#38bdf8" stop-opacity="0.15" />
                        </linearGradient>
                        <linearGradient id="videosGrad" x1="0" y1="0" x2="0"
                            y2="1">
                            <stop offset="0%" stop-color="#f59e0b" stop-opacity="0.9" />
                            <stop offset="100%" stop-color="#f59e0b" stop-opacity="0.15" />
                        </linearGradient>
                        <linearGradient id="usersGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#2dd4bf" stop-opacity="0.9" />
                            <stop offset="100%" stop-color="#2dd4bf" stop-opacity="0.15" />
                        </linearGradient>
                    </defs>

                    @php
                        $segments = count($chartLabels);
                        $segW = 80;
                        $padL = 20;
                        $padR = 20;
                        $padB = 30;
                        $padT = 10;
                        $plotH = $chartHeight - $padB - $padT;
                        $barW = 8;
                        $groupGap = 4;
                        $groupW = ($segW - $groupGap * 2) / 3;

                        $maxVal = max($chartViews->max(), $chartVideos->max() * 5, $chartUsers->max() * 10, 1);
                        $tickCount = 4;
                        $tickStep = $maxVal / $tickCount;
                    @endphp

                    @for ($t = 0; $t <= $tickCount; $t++)
                        @php $y = $padT + $plotH - ($t / $tickCount) * $plotH; @endphp
                        <line x1="{{ $padL }}" y1="{{ $y }}"
                            x2="{{ $segments * $segW - $padR }}" y2="{{ $y }}"
                            stroke="rgb(63 63 70 / 0.3)" stroke-width="1" stroke-dasharray="3,3" />
                        <text x="{{ $padL - 6 }}" y="{{ $y + 3 }}" text-anchor="end"
                            class="fill-zinc-500" font-size="9">{{ number_format($tickStep * $t) }}</text>
                    @endfor

                    @foreach ($chartLabels as $i => $label)
                        @php
                            $cx = $i * $segW + $segW / 2;
                            $v = (int) $chartViews[$i];
                            $vid = (int) $chartVideos[$i];
                            $u = (int) $chartUsers[$i];
                            $vH = $maxVal > 0 ? ($v / $maxVal) * $plotH : 0;
                            $vidH = $maxVal > 0 ? (($vid * 5) / $maxVal) * $plotH : 0;
                            $uH = $maxVal > 0 ? (($u * 10) / $maxVal) * $plotH : 0;
                            $bx = $cx - $groupW * 1.5 - $groupGap;
                        @endphp
                        <rect x="{{ $bx + $groupGap }}" y="{{ $padT + $plotH - $vH }}" width="{{ $groupW }}"
                            height="{{ max($vH, 2) }}" rx="2" fill="url(#viewsGrad)" />
                        <rect x="{{ $bx + $groupW + $groupGap * 2 }}" y="{{ $padT + $plotH - $vidH }}"
                            width="{{ $groupW }}" height="{{ max($vidH, 2) }}" rx="2"
                            fill="url(#videosGrad)" />
                        <rect x="{{ $bx + $groupW * 2 + $groupGap * 3 }}" y="{{ $padT + $plotH - $uH }}"
                            width="{{ $groupW }}" height="{{ max($uH, 2) }}" rx="2"
                            fill="url(#usersGrad)" />
                        <text x="{{ $cx }}" y="{{ $chartHeight - 6 }}" text-anchor="middle"
                            class="fill-zinc-500" font-size="9">{{ $label }}</text>
                    @endforeach
                </svg>
            </div>

            <div
                class="mt-4 grid grid-cols-3 gap-4 border-t border-zinc-200/40 dark:border-zinc-700/20 pt-4 text-center text-xs text-zinc-500">
                <div>
                    <p class="text-lg font-bold text-sky-400">{{ number_format($chartViews->sum()) }}</p>
                    <p>{{ __('admin.chart_total_views') }}</p>
                </div>
                <div>
                    <p class="text-lg font-bold text-amber-400">{{ number_format($chartVideos->sum()) }}</p>
                    <p>{{ __('admin.chart_uploaded_videos') }}</p>
                </div>
                <div>
                    <p class="text-lg font-bold text-teal-400">{{ number_format($chartUsers->sum()) }}</p>
                    <p>{{ __('admin.chart_new_users') }}</p>
                </div>
            </div>
        </div>

        <div
            class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl">
            <h3 class="mb-5 text-sm font-bold text-zinc-800 dark:text-zinc-100">{{ __('admin.role_distribution') }}</h3>

            @php
                $adminPct = ($stats['total_admins'] / $totalRoles) * 100;
                $creatorPct = (($stats['total_creators'] - $stats['total_admins']) / $totalRoles) * 100;
                $userPct = ($stats['total_viewer_role'] / $totalRoles) * 100;
                $circumference = 2 * M_PI * 45;
                $offset1 = $circumference;
                $offset2 = $offset1 - ($adminPct / 100) * $circumference;
                $offset3 = $offset2 - ($creatorPct / 100) * $circumference;
            @endphp

            <div class="flex flex-col items-center">
                <svg class="h-40 w-40 -rotate-90" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="45" fill="none" stroke="rgb(63 63 70 / 0.4)"
                        stroke-width="9" />
                    <circle cx="50" cy="50" r="45" fill="none" stroke="#f59e0b" stroke-width="9"
                        stroke-dasharray="{{ $circumference }}" stroke-dashoffset="{{ $offset2 }}"
                        stroke-linecap="round" />
                    <circle cx="50" cy="50" r="45" fill="none" stroke="#2dd4bf" stroke-width="9"
                        stroke-dasharray="{{ $circumference }}" stroke-dashoffset="{{ $offset3 }}"
                        stroke-linecap="round" />
                    <circle cx="50" cy="50" r="45" fill="none" stroke="rgb(161 161 170 / 0.5)"
                        stroke-width="9" stroke-dasharray="{{ $circumference }}" stroke-dashoffset="0"
                        stroke-linecap="round" opacity="0" />
                </svg>
                <div class="mt-4 w-full space-y-2.5">
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                            <span class="text-zinc-700 dark:text-zinc-300">{{ __('admin.role_admin') }}</span>
                        </span>
                        <span
                            class="font-semibold text-zinc-800 dark:text-zinc-100">{{ number_format($stats['total_admins']) }}
                            ({{ number_format($adminPct, 1) }}%)</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-teal-500"></span>
                            <span class="text-zinc-700 dark:text-zinc-300">{{ __('admin.role_creator') }}</span>
                        </span>
                        <span
                            class="font-semibold text-zinc-800 dark:text-zinc-100">{{ number_format($stats['total_creators'] - $stats['total_admins']) }}
                            ({{ number_format($creatorPct, 1) }}%)</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-zinc-400"></span>
                            <span class="text-zinc-700 dark:text-zinc-300">{{ __('admin.role_user') }}</span>
                        </span>
                        <span
                            class="font-semibold text-zinc-800 dark:text-zinc-100">{{ number_format($stats['total_viewer_role']) }}
                            ({{ number_format($userPct, 1) }}%)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div
            class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl xl:col-span-2">
            <h3 class="mb-5 text-sm font-bold text-zinc-800 dark:text-zinc-100">{{ __('admin.quick_stats') }}</h3>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <div class="mb-1.5 flex items-center justify-between text-sm">
                        <span class="text-zinc-700 dark:text-zinc-300">{{ __('admin.approved_videos') }}</span>
                        <span
                            class="font-semibold text-zinc-800 dark:text-zinc-100">{{ $stats['total_videos'] > 0 ? number_format(($stats['approved_videos'] / $stats['total_videos']) * 100, 1) : 0 }}%</span>
                    </div>
                    <div class="h-2 overflow-hidden rounded-full bg-zinc-100/60 dark:bg-zinc-700/50">
                        <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-emerald-400 transition-all"
                            style="width: {{ $stats['total_videos'] > 0 ? ($stats['approved_videos'] / $stats['total_videos']) * 100 : 0 }}%">
                        </div>
                    </div>
                    <p class="mt-1 text-xs text-zinc-500">{{ number_format($stats['approved_videos']) }} /
                        {{ number_format($stats['total_videos']) }} video</p>
                </div>
                <div>
                    <div class="mb-1.5 flex items-center justify-between text-sm">
                        <span class="text-zinc-700 dark:text-zinc-300">{{ __('admin.creator_ratio') }}</span>
                        <span
                            class="font-semibold text-zinc-800 dark:text-zinc-100">{{ $stats['total_users'] > 0 ? number_format(($stats['total_creators'] / $stats['total_users']) * 100, 1) : 0 }}%</span>
                    </div>
                    <div class="h-2 overflow-hidden rounded-full bg-zinc-100/60 dark:bg-zinc-700/50">
                        <div class="h-full rounded-full bg-gradient-to-r from-teal-500 to-teal-400 transition-all"
                            style="width: {{ $stats['total_users'] > 0 ? ($stats['total_creators'] / $stats['total_users']) * 100 : 0 }}%">
                        </div>
                    </div>
                    <p class="mt-1 text-xs text-zinc-500">{{ number_format($stats['total_creators']) }} /
                        {{ number_format($stats['total_users']) }} {{ __('admin.role_user') }}</p>
                </div>
                <div>
                    <div class="mb-1.5 flex items-center justify-between text-sm">
                        <span class="text-zinc-700 dark:text-zinc-300">{{ __('admin.engagement_rate') }}</span>
                        <span
                            class="font-semibold text-zinc-800 dark:text-zinc-100">{{ $stats['total_views'] > 0 ? number_format(($stats['total_likes'] / $stats['total_views']) * 100, 2) : 0 }}%</span>
                    </div>
                    <div class="h-2 overflow-hidden rounded-full bg-zinc-100/60 dark:bg-zinc-700/50">
                        <div class="h-full rounded-full bg-gradient-to-r from-rose-500 to-rose-400 transition-all"
                            style="width: {{ $stats['total_views'] > 0 ? min(($stats['total_likes'] / $stats['total_views']) * 100, 100) : 0 }}%">
                        </div>
                    </div>
                    <p class="mt-1 text-xs text-zinc-500">{{ number_format($stats['total_likes']) }} like /
                        {{ number_format($stats['total_views']) }} {{ __('search.views') }}</p>
                </div>
                <div>
                    <div class="mb-1.5 flex items-center justify-between text-sm">
                        <span class="text-zinc-700 dark:text-zinc-300">{{ __('admin.pending_videos') }}</span>
                        <span
                            class="font-semibold text-zinc-800 dark:text-zinc-100">{{ $stats['total_videos'] > 0 ? number_format(($stats['pending_videos'] / $stats['total_videos']) * 100, 1) : 0 }}%</span>
                    </div>
                    <div class="h-2 overflow-hidden rounded-full bg-zinc-100/60 dark:bg-zinc-700/50">
                        <div class="h-full rounded-full bg-gradient-to-r from-amber-500 to-amber-400 transition-all"
                            style="width: {{ $stats['total_videos'] > 0 ? ($stats['pending_videos'] / $stats['total_videos']) * 100 : 0 }}%">
                        </div>
                    </div>
                    <p class="mt-1 text-xs text-zinc-500">{{ number_format($stats['pending_videos']) }} {{ __('admin.to_review') }}
                    </p>
                </div>
            </div>
            @if ($topVideo)
                <div class="mt-5 rounded-xl border border-zinc-200/50 dark:border-zinc-700/25 bg-zinc-800/30 p-4">
                    <p class="mb-2 text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.most_watched_video') }}
                    </p>
                    <div class="flex items-center gap-3">
                        <div class="h-12 w-12 shrink-0 overflow-hidden rounded-lg bg-white/80 dark:bg-zinc-800/50">
                            @if ($topVideo->thumbnail_url)
                                <img src="{{ $topVideo->thumbnail_url }}" alt=""
                                    class="h-full w-full object-cover" />
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-zinc-800 dark:text-zinc-100">
                                {{ $topVideo->title }}</p>
                            <p class="truncate text-xs text-zinc-500">
                                {{ '@' . ($topVideo->user?->username ?? __('admin.unknown')) }}</p>
                        </div>
                        <div class="shrink-0 text-right">
                            <p class="text-sm font-bold text-sky-400">{{ number_format($topVideo->views_count) }}</p>
                            <p class="text-[10px] text-zinc-500">{{ __('admin.views_word') }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div
            class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-sm font-bold text-zinc-800 dark:text-zinc-100">{{ __('admin.pending_payouts_title') }}</h3>
                <span
                    class="rounded-full bg-orange-500/10 px-2 py-0.5 text-[10px] font-semibold text-orange-400">{{ $stats['pending_payouts'] }}</span>
            </div>
            <div class="flex flex-col gap-1">
                @forelse ($pendingPayouts as $payout)
                    <div
                        class="flex items-center gap-3 rounded-lg border-b border-zinc-200/40 dark:border-zinc-700/20 px-2 py-2.5 last:border-0">
                        <span
                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-teal-400 to-orange-500 text-[10px] font-bold text-white">{{ $payout->user?->initials() ?? '?' }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-zinc-800 dark:text-zinc-100">
                                {{ $payout->user?->name ?? 'N/A' }}</p>
                            <p class="text-xs text-zinc-500">{{ $payout->created_at->format('d/m/Y') }}</p>
                        </div>
                        <span
                            class="shrink-0 text-sm font-bold text-zinc-800 dark:text-zinc-100">{{ number_format($payout->amount, 2) }}€</span>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-zinc-500">{{ __('admin.no_payouts_found') }}</p>
                @endforelse
            </div>
            <a href="{{ route('admin.payouts.index') }}"
                class="mt-4 flex items-center justify-center gap-1.5 rounded-lg border border-zinc-200/60 dark:border-zinc-700/30 px-3 py-2 text-xs font-semibold text-amber-400 transition-colors hover:bg-zinc-100 dark:hover:bg-zinc-800/40 hover:text-amber-300">
                <x-icon.solar name="arrow-right" class="h-3.5 w-3.5" />
                {{ __('admin.manage_payouts') }}
            </a>
        </div>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-6 xl:grid-cols-2">
        <div
            class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl">
            <h3 class="mb-4 text-sm font-bold text-zinc-800 dark:text-zinc-100">{{ __('admin.recent_users') }}</h3>
            <div class="flex flex-col gap-1">
                @forelse ($recentUsers as $user)
                    <a href="{{ route('admin.users.show', $user) }}"
                        class="flex items-center gap-3 rounded-lg px-2 py-2 transition-colors hover:bg-zinc-100 dark:hover:bg-zinc-800/30">
                        @if ($user->avatar_path)
                            <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="{{ $user->name }}"
                                class="h-8 w-8 rounded-full object-cover">
                        @else
                            <span
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-teal-400 to-orange-500 text-[10px] font-bold text-white">{{ $user->initials() }}</span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-zinc-800 dark:text-zinc-100">
                                {{ $user->name }}</p>
                            <p class="truncate text-xs text-zinc-500 dark:text-zinc-400">@ {{ $user->username }}</p>
                        </div>
                        <span
                            class="shrink-0 text-xs text-zinc-500 dark:text-zinc-400">{{ $user->created_at->diffForHumans() }}</span>
                    </a>
                @empty
                    <p class="py-4 text-center text-sm text-zinc-500">{{ __('admin.no_users_short') }}</p>
                @endforelse
            </div>
        </div>
        <div
            class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl">
            <h3 class="mb-4 text-sm font-bold text-zinc-800 dark:text-zinc-100">{{ __('admin.recent_videos') }}</h3>
            <div class="flex flex-col gap-1">
                @forelse ($recentVideos as $video)
                    <div class="flex items-center gap-3 rounded-lg px-2 py-2">
                        <div class="h-10 w-10 shrink-0 overflow-hidden rounded-lg bg-white/80 dark:bg-zinc-800/50">
                            @if ($video->thumbnail_url)
                                <img src="{{ $video->thumbnail_url }}" alt=""
                                    class="h-full w-full object-cover" />
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-zinc-800 dark:text-zinc-100">
                                {{ $video->title }}</p>
                            <p class="truncate text-xs text-zinc-500 dark:text-zinc-400">
                                {{ '@' . ($video->user?->username ?? __('admin.unknown')) }} ·
                                {{ number_format($video->views_count) }} {{ __('admin.views_word') }}</p>
                        </div>
                        <span
                            class="shrink-0 text-xs text-zinc-500 dark:text-zinc-400">{{ $video->created_at->diffForHumans() }}</span>
                    </div>
                @empty
                    <p class="py-4 text-center text-sm text-zinc-500">{{ __('admin.no_videos_short') }}</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <div
            class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl">
            <h3 class="mb-4 text-sm font-bold text-zinc-800 dark:text-zinc-100">{{ __('admin.top_creators') }}</h3>
            <div class="flex flex-col gap-1">
                @forelse ($topCreators as $i => $creator)
                    <a href="{{ route('admin.users.show', $creator) }}"
                        class="flex items-center gap-3 rounded-lg px-2 py-2 transition-colors hover:bg-zinc-100 dark:hover:bg-zinc-800/30">
                        <span
                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/80 dark:bg-zinc-800/50 text-[10px] font-bold {{ $i === 0 ? 'text-amber-400' : ($i === 1 ? 'text-zinc-700 dark:text-zinc-300' : ($i === 2 ? 'text-orange-400' : 'text-zinc-500')) }}">
                            #{{ $i + 1 }}
                        </span>
                        @if ($creator->avatar_path)
                            <img src="{{ asset('storage/' . $creator->avatar_path) }}" alt="{{ $creator->name }}"
                                class="h-8 w-8 rounded-full object-cover">
                        @else
                            <span
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-teal-400 to-orange-500 text-[10px] font-bold text-white">{{ $creator->initials() }}</span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-zinc-800 dark:text-zinc-100">
                                {{ $creator->name }}</p>
                            <p class="truncate text-xs text-zinc-500 dark:text-zinc-400">{{ $creator->username }} ·
                                {{ number_format($creator->followers_count ?? 0) }} {{ __('search.followers') }}</p>
                        </div>
                    </a>
                @empty
                    <p class="py-4 text-center text-sm text-zinc-500">{{ __('admin.no_creators_short') }}</p>
                @endforelse
            </div>
        </div>
        <div
            class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl">
            <h3 class="mb-4 text-sm font-bold text-zinc-800 dark:text-zinc-100">{{ __('admin.top_sounds') }}</h3>
            <div class="flex flex-col gap-1">
                @forelse ($topSounds as $i => $sound)
                    <div class="flex items-center gap-3 rounded-lg px-2 py-2">
                        <span
                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/80 dark:bg-zinc-800/50 text-[10px] font-bold {{ $i === 0 ? 'text-amber-400' : ($i === 1 ? 'text-zinc-700 dark:text-zinc-300' : ($i === 2 ? 'text-orange-400' : 'text-zinc-500')) }}">
                            #{{ $i + 1 }}
                        </span>
                        <span
                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-purple-400 to-pink-500">
                            <x-icon.solar name="music" class="h-4 w-4 text-white" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-zinc-800 dark:text-zinc-100">
                                {{ $sound->title }}</p>
                            <p class="truncate text-xs text-zinc-500 dark:text-zinc-400">{{ $sound->creator_name }} ·
                                {{ number_format($sound->uses_count) }} {{ __('search.uses') }}</p>
                        </div>
                    </div>
                @empty
                    <p class="py-4 text-center text-sm text-zinc-500">{{ __('admin.no_sounds_short') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</x-admin-layout>

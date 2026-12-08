<x-admin-layout :title="__('admin.report_stats_title')">
<div class="mb-8">
<p class="text-[11px] font-bold tracking-[.26em] uppercase text-amber-600 dark:text-amber-400">{{ __('admin.monetization') }}</p>
<p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('admin.reports_subtitle') }}</p>
</div>
<div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl">
<span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.total_earnings') }}</span>
<p class="mt-2 text-2xl font-bold text-zinc-800 dark:text-zinc-100">{{ number_format($totalEarnings, 2) }}€</p>
<p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ __('admin.of_completed_payouts', ['count' => number_format($totalPayouts)]) }}</p>
</div>
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl">
<span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.total_views') }}</span>
<p class="mt-2 text-2xl font-bold text-zinc-800 dark:text-zinc-100">{{ number_format($totalViews) }}</p>
<p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ __('admin.of_videos', ['count' => number_format($totalVideos)]) }}</p>
</div>
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl">
<span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.total_likes') }}</span>
<p class="mt-2 text-2xl font-bold text-rose-600 dark:text-rose-400">{{ number_format($totalLikes) }}</p>
<p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ __('admin.avg_per_video_value', ['value' => $totalVideos > 0 ? number_format($totalLikes / $totalVideos, 1) : 0]) }}</p>
</div>
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl">
<span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.total_comments') }}</span>
<p class="mt-2 text-2xl font-bold text-sky-600 dark:text-sky-400">{{ number_format($totalComments) }}</p>
<p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ __('admin.per_user', ['value' => $totalUsers > 0 ? number_format($totalComments / $totalUsers, 1) : 0]) }}</p>
</div>
</div>
<div class="mb-6 grid grid-cols-1 gap-6 xl:grid-cols-2">
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl">
<h3 class="mb-5 text-sm font-bold text-zinc-800 dark:text-zinc-100">{{ __('admin.platform_stats') }}</h3>
<div class="space-y-4"> @php $metrics = [ ['label' => __('admin.total_users'), 'value' => number_format($totalUsers), 'color' => 'bg-amber-500', 'max' => $totalUsers], ['label' => __('admin.creators'), 'value' => number_format($totalCreators), 'color' => 'bg-teal-500', 'max' => $totalUsers], ['label' => __('admin.total_videos'), 'value' => number_format($totalVideos), 'color' => 'bg-violet-500', 'max' => max($totalVideos, $totalUsers)], ['label' => __('admin.metric_sounds'), 'value' => number_format($totalSounds), 'color' => 'bg-pink-500', 'max' => max($totalSounds, $totalUsers)], ['label' => __('admin.metric_live_active'), 'value' => number_format($totalLiveNow), 'color' => 'bg-rose-500', 'max' => max($totalLiveNow, 1)], ]; @endphp @foreach ($metrics as $m) <div>
<div class="mb-1 flex items-center justify-between text-sm">
<span class="font-medium text-zinc-700 dark:text-zinc-300">{{ $m['label'] }}</span>
<span class="font-semibold text-zinc-800 dark:text-zinc-100">{{ $m['value'] }}</span>
</div>
<div class="h-2 overflow-hidden rounded-full bg-zinc-100/60 dark:bg-zinc-700/50"> @php $pct = $m['max'] > 0 ? ($m['value'] / $m['max'] * 100) : 0; @endphp <div class="h-full rounded-full {{ $m['color'] }} transition-all" style="width: {{ min($pct, 100) }}%">
</div>
</div>
</div> @endforeach </div>
</div>
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl">
<h3 class="mb-5 text-sm font-bold text-zinc-800 dark:text-zinc-100">{{ __('admin.role_distribution') }}</h3>
<div class="space-y-4"> @php $total = max($totalUsers, 1); $adminPct = $totalAdmins / $total * 100; $creatorPct = $totalCreatorRole / $total * 100; $userPct = $totalUserRole / $total * 100; @endphp <div>
<div class="mb-1 flex items-center justify-between text-sm">
<span class="font-medium text-amber-400">{{ __('admin.role_admin') }}</span>
<span class="font-semibold text-zinc-800 dark:text-zinc-100">{{ number_format($totalAdmins) }} ({{ number_format($adminPct, 1) }}%)</span>
</div>
<div class="h-2 overflow-hidden rounded-full bg-zinc-100/60 dark:bg-zinc-700/50">
<div class="h-full rounded-full bg-amber-500" style="width: {{ $adminPct }}%">
</div>
</div>
</div>
<div>
<div class="mb-1 flex items-center justify-between text-sm">
<span class="font-medium text-teal-400">{{ __('admin.role_creator') }}</span>
<span class="font-semibold text-zinc-800 dark:text-zinc-100">{{ number_format($totalCreatorRole) }} ({{ number_format($creatorPct, 1) }}%)</span>
</div>
<div class="h-2 overflow-hidden rounded-full bg-zinc-100/60 dark:bg-zinc-700/50">
<div class="h-full rounded-full bg-teal-500" style="width: {{ $creatorPct }}%">
</div>
</div>
</div>
<div>
<div class="mb-1 flex items-center justify-between text-sm">
<span class="font-medium text-zinc-700 dark:text-zinc-300">{{ __('admin.role_user') }}</span>
<span class="font-semibold text-zinc-800 dark:text-zinc-100">{{ number_format($totalUserRole) }} ({{ number_format($userPct, 1) }}%)</span>
</div>
<div class="h-2 overflow-hidden rounded-full bg-zinc-100/60 dark:bg-zinc-700/50">
<div class="h-full rounded-full bg-zinc-500" style="width: {{ $userPct }}%">
</div>
</div>
</div>
</div>
</div>
</div>
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl">
<h3 class="mb-5 text-sm font-bold text-zinc-800 dark:text-zinc-100">{{ __('admin.historical_trend') }}</h3>
<div class="overflow-x-auto">
<table class="w-full">
<thead>
<tr class="border-b border-zinc-200/60 dark:border-zinc-700/30 text-left text-[11px] font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400  dark:text-zinc-500">
<th class="px-4 py-3">{{ __("admin.period") }}</th>
<th class="px-4 py-3">{{ __("admin.new_users_col") }}</th>
<th class="px-4 py-3">{{ __("admin.new_videos_col") }}</th>
<th class="px-4 py-3">{{ __("admin.legend_views") }}</th>
<th class="px-4 py-3">{{ __("admin.like_col") }}</th>
<th class="px-4 py-3">{{ __("admin.comments") }}</th>
<th class="px-4 py-3">{{ __("admin.earnings_col") }}</th>
</tr>
</thead>
<tbody class="divide-y divide-zinc-200/60 dark:divide-zinc-700/30"> @foreach ($monthlyReports as $report) <tr class="hover:bg-zinc-100 dark:hover:bg-zinc-800/30">
<td class="px-4 py-3 text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $report['period'] }}</td>
<td class="px-4 py-3 text-sm text-zinc-500 dark:text-zinc-400">{{ number_format($report['users']) }}</td>
<td class="px-4 py-3 text-sm text-zinc-500 dark:text-zinc-400">{{ number_format($report['videos']) }}</td>
<td class="px-4 py-3 text-sm text-zinc-500 dark:text-zinc-400">{{ number_format($report['views']) }}</td>
<td class="px-4 py-3 text-sm text-zinc-500 dark:text-zinc-400">{{ number_format($report['likes']) }}</td>
<td class="px-4 py-3 text-sm text-zinc-500 dark:text-zinc-400">{{ number_format($report['comments']) }}</td>
<td class="px-4 py-3 text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ number_format($report['earnings'], 2) }}€</td>
</tr> @endforeach </tbody>
</table>
</div>
</div>
</x-admin-layout>
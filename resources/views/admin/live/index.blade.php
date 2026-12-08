<x-admin-layout :title="__('admin.live_streaming')"> @php $liveCount = $lives->filter(fn($l) => $l->status === 'live')->count(); $scheduledCount = $lives->filter(fn($l) => $l->status === 'scheduled')->count(); $endedCount = $lives->filter(fn($l) => $l->status === 'ended')->count(); @endphp <div class="mb-8">
<p class="text-[11px] font-bold tracking-[.26em] uppercase text-amber-600 dark:text-amber-400">{{ __('admin.live_content') }}</p>
<p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('admin.live_subtitle_full') }}</p>
</div>
<div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl">
<span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.on_air') }}</span>
<p class="mt-2 text-2xl font-bold text-rose-600 dark:text-rose-400">{{ $liveCount }}</p>
</div>
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl">
<span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.scheduled_count') }}</span>
<p class="mt-2 text-2xl font-bold text-amber-600 dark:text-amber-400">{{ $scheduledCount }}</p>
</div>
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl">
<span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.ended_count') }}</span>
<p class="mt-2 text-2xl font-bold text-zinc-800 dark:text-zinc-100">{{ $endedCount }}</p>
</div>
</div>
<div class="overflow-hidden rounded-2xl border border-zinc-200/60 dark:border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 backdrop-blur-xl">
<div class="overflow-x-auto">
<table class="w-full">
<thead>
<tr class="border-b border-zinc-200/60 dark:border-zinc-200/60 dark:border-zinc-700/30 text-left text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
<th class="px-5 py-3">{{ __("admin.streamer") }}</th>
<th class="px-5 py-3">{{ __("admin.title_col") }}</th>
<th class="px-5 py-3">{{ __("admin.status_col") }}</th>
<th class="px-5 py-3">{{ __("admin.viewers") }}</th>
<th class="px-5 py-3">{{ __("admin.started") }}</th>
<th class="px-5 py-3 text-right">{{ __("admin.actions_col") }}</th>
</tr>
</thead>
<tbody class="divide-y divide-zinc-200/60 dark:divide-zinc-700/30"> @forelse ($lives as $live) <tr class="transition-colors hover:bg-zinc-100 dark:hover:bg-zinc-800/30">
<td class="px-5 py-3.5">
<a href="{{ route('admin.users.show', $live->user) }}" class="flex items-center gap-2">
<span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-rose-400 to-pink-500 text-[10px] font-bold text-white shadow-sm">{{ $live->user?->initials() ?? '?' }}</span>
<span class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $live->user?->username ?? __('admin.unknown') }}</span>
</a>
</td>
<td class="px-5 py-3.5 max-w-[200px]">
<p class="truncate text-sm text-zinc-700 dark:text-zinc-300">{{ $live->title ?: __('admin.untitled') }}</p>
</td>
<td class="px-5 py-3.5"> @if ($live->status === 'live') <span class="inline-flex items-center gap-1.5 rounded-lg bg-rose-500/12 px-2.5 py-1 text-[11px] font-semibold text-rose-400">
<span class="h-1.5 w-1.5 animate-pulse rounded-full bg-rose-500">
</span> Live </span> @elseif ($live->status === 'scheduled') <span class="inline-flex items-center gap-1 rounded-lg bg-amber-500/12 px-2.5 py-1 text-[11px] font-semibold text-amber-400">{{ __('admin.status_scheduled') }}</span> @else <span class="inline-flex items-center gap-1 rounded-lg bg-zinc-500/12 px-2.5 py-1 text-[11px] font-semibold text-zinc-500 dark:text-zinc-400">{{ __('admin.status_ended') }}</span> @endif </td>
<td class="px-5 py-3.5 text-sm text-zinc-500 dark:text-zinc-400">{{ number_format($live->viewers_count ?? 0) }}</td>
<td class="px-5 py-3.5 text-sm text-zinc-500 dark:text-zinc-400">{{ $live->started_at?->format('d/m/Y H:i') ?? $live->created_at->format('d/m/Y') }}</td>
<td class="px-5 py-3.5 text-right"> @if ($live->status === 'live') <form method="POST" action="{{ route('admin.live.update', $live) }}" class="inline"> @csrf @method('PATCH') <input type="hidden" name="status" value="ended">
<button type="submit" class="rounded-lg bg-rose-500/80 px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-rose-500">{{ __('admin.end_stream') }}</button>
</form> @else <span class="text-xs text-zinc-500 dark:text-zinc-400">—</span> @endif </td>
</tr> @empty <tr>
<td colspan="6" class="px-5 py-12 text-center text-sm text-zinc-500 dark:text-zinc-400">{{ __('admin.no_live_found') }}</td>
</tr> @endforelse </tbody>
</table>
</div> @if ($lives->hasPages()) <div class="border-t border-zinc-200/60 dark:border-zinc-200/60 dark:border-zinc-700/30 px-5 py-3"> {{ $lives->links() }} </div> @endif </div>
</x-admin-layout>
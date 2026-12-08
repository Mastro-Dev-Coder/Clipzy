<x-admin-layout :title="__('admin.video_management')"> @php $totalViews = $videos->sum('views_count'); $totalLikes = $videos->sum('likes_count'); $approved = $videos->filter(fn($v) => $v->is_approved)->count(); $pending = $videos->filter(fn($v) => !$v->is_approved)->count(); @endphp <div class="mb-8">
<p class="text-[11px] font-bold tracking-[.26em] uppercase text-amber-600 dark:text-amber-400">{{ __('admin.content') }}</p>
<p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('admin.videos_subtitle') }}</p>
</div>
<div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl">
<span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.total_videos') }}</span>
<p class="mt-2 text-2xl font-bold text-zinc-800 dark:text-zinc-100">{{ number_format($videos->total()) }}</p>
</div>
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl">
<span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.approved') }}</span>
<p class="mt-2 text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $approved }}</p>
</div>
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl">
<span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.awaiting') }}</span>
<p class="mt-2 text-2xl font-bold text-amber-600 dark:text-amber-400">{{ $pending }}</p>
</div>
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl">
<span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.total_views') }}</span>
<p class="mt-2 text-2xl font-bold text-zinc-800 dark:text-zinc-100">{{ number_format($totalViews) }}</p>
</div>
</div>
<div class="overflow-hidden rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 backdrop-blur-xl">
<div class="overflow-x-auto">
<table class="w-full">
<thead>
<tr class="border-b border-zinc-200/60 dark:border-zinc-700/30 text-left text-[11px] font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400  dark:text-zinc-500">
<th class="px-5 py-3">{{ __("admin.video_col") }}</th>
<th class="px-5 py-3">{{ __("admin.creator_col") }}</th>
<th class="px-5 py-3">{{ __("admin.stats_col") }}</th>
<th class="px-5 py-3">{{ __("admin.status_col") }}</th>
<th class="px-5 py-3">{{ __("admin.date_col") }}</th>
<th class="px-5 py-3 text-right">{{ __("admin.actions_col") }}</th>
</tr>
</thead>
<tbody class="divide-y divide-zinc-200/60 dark:divide-zinc-700/30"> @forelse ($videos as $video) <tr class="transition-colors hover:bg-zinc-100 dark:hover:bg-zinc-800/30">
<td class="px-5 py-3">
<a href="{{ route('admin.videos.show', $video) }}" class="flex items-center gap-3">
<div class="h-12 w-10 shrink-0 overflow-hidden rounded-lg bg-white/80 dark:bg-zinc-800/50"> @if ($video->thumbnail_url) <img src="{{ $video->thumbnail_url }}" alt="" class="h-full w-full object-cover" /> @endif </div>
<div class="min-w-0">
<p class="truncate text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $video->title ?: __('admin.untitled') }}</p>
<p class="truncate text-xs text-zinc-500 dark:text-zinc-400">{{ $video->duration ? gmdate('i:s', $video->duration) : '--:--' }}</p>
</div>
</a>
</td>
<td class="px-5 py-3.5 text-sm text-zinc-500 dark:text-zinc-400">{{ $video->user?->username ?? __('admin.unknown') }}</td>
<td class="px-5 py-3.5">
<div class="flex items-center gap-3 text-xs text-zinc-500 dark:text-zinc-400">
<span title="{{ __("search.views") }}"><x-icon.solar name="eye" class="mr-1 inline h-3.5 w-3.5" />{{ number_format($video->views_count) }}</span>
<span title="{{ __("admin.like_col") }}"><x-icon.solar name="heart" class="mr-1 inline h-3.5 w-3.5" />{{ number_format($video->likes_count) }}</span>
<span title="{{ __("comments.title") }}"><x-icon.solar name="comment" class="mr-1 inline h-3.5 w-3.5" />{{ number_format($video->comments_count) }}</span>
</div>
</td>
<td class="px-5 py-3.5"> @if ($video->is_approved) <span class="inline-flex items-center gap-1 rounded-lg bg-emerald-500/12 px-2.5 py-1 text-[11px] font-semibold text-emerald-400">
<span class="h-1.5 w-1.5 rounded-full bg-emerald-500">
</span> {{ __('admin.approved') }} </span> @else <span class="inline-flex items-center gap-1 rounded-lg bg-amber-500/12 px-2.5 py-1 text-[11px] font-semibold text-amber-400">
<span class="h-1.5 w-1.5 rounded-full bg-amber-500">
</span> {{ __('admin.awaiting') }} </span> @endif </td>
<td class="px-5 py-3.5 text-sm text-zinc-500 dark:text-zinc-400">{{ $video->created_at->format('d/m/Y') }}</td>
<td class="px-5 py-3.5 text-right">
<div class="flex items-center justify-end gap-2">
<a href="{{ route('admin.videos.show', $video) }}" class="inline-flex items-center gap-1 rounded-lg border border-zinc-200/60 dark:border-zinc-700/30 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-600 backdrop-blur-xl transition-colors hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-700/40">{{ __('admin.details') }}</a>
<form method="POST" action="{{ route('admin.videos.update', $video) }}" class="inline"> @csrf @method('PATCH') <input type="hidden" name="is_approved" value="{{ $video->is_approved ? '0' : '1' }}">
<button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors {{ $video->is_approved ? 'bg-amber-500/12 text-amber-400 hover:bg-amber-500/20' : 'bg-emerald-500/12 text-emerald-400 hover:bg-emerald-500/20' }}"> {{ $video->is_approved ? __('admin.remove') : __('admin.approve') }} </button>
</form>
</div>
</td>
</tr> @empty <tr>
<td colspan="6" class="px-5 py-12 text-center text-sm text-zinc-500 dark:text-zinc-400">{{ __('admin.no_videos_found') }}</td>
</tr> @endforelse </tbody>
</table>
</div> @if ($videos->hasPages()) <div class="border-t border-zinc-200/60 dark:border-zinc-700/30 px-5 py-3"> {{ $videos->links() }} </div> @endif </div>
</x-admin-layout>
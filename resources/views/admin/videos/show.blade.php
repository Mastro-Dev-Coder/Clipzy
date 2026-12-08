<x-admin-layout :title="__('admin.video_title', ['title' => $video->title ?: __('admin.untitled')])">
<div class="mb-6">
<a href="{{ route('admin.videos.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-amber-600 hover:text-amber-700 dark:text-amber-400">
<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
<path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
</svg> {{ __('admin.back_to_videos') }} </a>
</div>
<div class="mb-8 grid grid-cols-1 gap-6 xl:grid-cols-3">
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 overflow-hidden backdrop-blur-xl xl:col-span-1">
<div class="aspect-[9/16] bg-zinc-800/50"> @if ($video->thumbnail_url) <img src="{{ $video->thumbnail_url }}" alt="" class="h-full w-full object-cover" /> @endif </div>
</div>
<div class="xl:col-span-2 space-y-6">
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl">
<div class="flex items-start justify-between gap-4">
<div>
<h2 class="text-xl font-bold text-zinc-800 dark:text-zinc-100">{{ $video$video->title ?: __('admin.untitled') }}</h2> @if ($video->description) <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">{{ $video->description }}</p> @endif </div>
<div class="flex items-center gap-2"> @if ($video->is_approved) <span class="inline-flex items-center gap-1 rounded-lg bg-emerald-500/12 px-3 py-1.5 text-xs font-semibold text-emerald-400">{{ __('admin.approved') }}</span> @else <span class="inline-flex items-center gap-1 rounded-lg bg-amber-500/12 px-3 py-1.5 text-xs font-semibold text-amber-400">{{ __('admin.awaiting') }}</span> @endif </div>
</div>
<div class="mt-5 grid grid-cols-2 gap-4 rounded-xl bg-white dark:bg-zinc-800/40 p-4 sm:grid-cols-4">
<div>
<p class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">{{ __('admin.creator_col') }}</p>
<p class="mt-1 text-sm font-semibold text-zinc-800 dark:text-zinc-100">
<a href="{{ route('admin.users.show', $video->user) }}" class="hover:text-amber-600">{{ $video->user?->username ?? __('admin.unknown') }}</a>
</p>
</div>
<div>
<p class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">{{ __('admin.duration') }}</p>
<p class="mt-1 text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $video->duration ? gmdate('i:s', $video->duration) : '--:--' }}</p>
</div>
<div>
<p class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">{{ __('admin.resolution') }}</p>
<p class="mt-1 text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $video->width }}x{{ $video->height }}</p>
</div>
<div>
<p class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">{{ __('admin.published') }}</p>
<p class="mt-1 text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $video->created_at->format('d/m/Y H:i') }}</p>
</div>
</div>
</div>
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl">
<h3 class="mb-4 text-sm font-bold text-zinc-800 dark:text-zinc-100">{{ __('admin.statistics') }}</h3>
<div class="grid grid-cols-2 gap-4 sm:grid-cols-5">
<div class="text-center rounded-xl bg-white dark:bg-zinc-800/40 p-3">
<p class="text-lg font-bold text-zinc-800 dark:text-zinc-100">{{ number_format($video->views_count) }}</p>
<p class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Views</p>
</div>
<div class="text-center rounded-xl bg-white dark:bg-zinc-800/40 p-3">
<p class="text-lg font-bold text-rose-600">{{ number_format($video->likes_count) }}</p>
<p class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Like</p>
</div>
<div class="text-center rounded-xl bg-white dark:bg-zinc-800/40 p-3">
<p class="text-lg font-bold text-sky-600">{{ number_format($video->comments_count) }}</p>
<p class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">{{ __('admin.comments') }}</p>
</div>
<div class="text-center rounded-xl bg-white dark:bg-zinc-800/40 p-3">
<p class="text-lg font-bold text-teal-600">{{ number_format($video->saves_count) }}</p>
<p class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">{{ __('admin.saves') }}</p>
</div>
<div class="text-center rounded-xl bg-white dark:bg-zinc-800/40 p-3">
<p class="text-lg font-bold text-violet-600">{{ number_format($video->shares_count) }}</p>
<p class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">{{ __('admin.shares') }}</p>
</div>
</div>
</div>
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl">
<h3 class="mb-4 text-sm font-bold text-zinc-800 dark:text-zinc-100">{{ __('admin.moderation') }}</h3>
<form method="POST" action="{{ route('admin.videos.update', $video) }}" class="flex items-center justify-between"> @csrf @method('PATCH') <div class="flex items-center gap-4">
<label class="flex items-center gap-2.5 cursor-pointer">
<input type="radio" name="is_approved" value="1" {{ $video->is_approved ? 'checked' : '' }} class="h-4 w-4 border-zinc-300 text-emerald-600 focus:ring-emerald-500 dark:border-zinc-600 dark:bg-zinc-800 bg-white">
<span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ __('admin.approve') }}</span>
</label>
<label class="flex items-center gap-2.5 cursor-pointer">
<input type="radio" name="is_approved" value="0" {{ !$video->is_approved ? 'checked' : '' }} class="h-4 w-4 border-zinc-300 text-rose-600 focus:ring-rose-500 dark:border-zinc-600 dark:bg-zinc-800 bg-white">
<span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ __('admin.reject') }}</span>
</label>
</div>
<button type="submit" class="rounded-xl bg-amber-600 px-5 py-2 text-sm font-semibold text-white transition-colors hover:bg-amber-700">{{ __('admin.update') }}</button>
</form>
</div>
</div>
</div> @if ($video->comments->isNotEmpty()) <div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl">
<h3 class="mb-4 text-sm font-bold text-zinc-800 dark:text-zinc-100">{{ __('admin.comments') }} ({{ $video->comments->count() }})</h3>
<div class="space-y-3"> @foreach ($video->comments as $comment) <div class="flex items-start gap-3 rounded-xl bg-white dark:bg-zinc-800/40 p-3">
<span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-teal-400 to-orange-500 text-[10px] font-bold text-white">{{ $comment->user?->initials() ?? '?' }}</span>
<div class="min-w-0 flex-1">
<p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $comment->user?->username ?? __('admin.unknown') }}</p>
<p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $comment->body }}</p>
<p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ $comment->created_at->diffForHumans() }} · {{ $comment->likes_count }} like</p>
</div>
</div> @endforeach </div>
</div> @endif
</x-admin-layout>
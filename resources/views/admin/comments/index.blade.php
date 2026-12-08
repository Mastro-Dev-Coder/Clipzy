<x-admin-layout :title="__('admin.comments_moderation')">
<div class="mb-8">
<p class="text-[11px] font-bold tracking-[.26em] uppercase text-amber-600 dark:text-amber-400">{{ __('admin.content') }}</p>
<p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('admin.comments_subtitle') }}</p>
</div>
<div class="overflow-hidden rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 backdrop-blur-xl">
<div class="overflow-x-auto">
<table class="w-full">
<thead>
<tr class="border-b border-zinc-200/60 dark:border-zinc-700/30 text-left text-[11px] font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400  dark:text-zinc-500">
<th class="px-5 py-3 w-12">#</th>
<th class="px-5 py-3">{{ __("admin.comment_col") }}</th>
<th class="px-5 py-3">{{ __("admin.user_col") }}</th>
<th class="px-5 py-3">Video</th>
<th class="px-5 py-3">{{ __("admin.like_col") }}</th>
<th class="px-5 py-3">{{ __("admin.date_col") }}</th>
<th class="px-5 py-3 text-right">{{ __("admin.actions_col") }}</th>
</tr>
</thead>
<tbody class="divide-y divide-zinc-200/60 dark:divide-zinc-700/30"> @forelse ($comments as $comment) <tr class="transition-colors hover:bg-zinc-100 dark:hover:bg-zinc-800/30">
<td class="px-5 py-3.5 text-sm text-zinc-500 dark:text-zinc-400">{{ $comment->id }}</td>
<td class="px-5 py-3.5 max-w-xs">
<p class="truncate text-sm text-zinc-800 dark:text-zinc-100">{{ $comment->body }}</p>
</td>
<td class="px-5 py-3.5">
                <a href="{{ $comment->user ? route('admin.users.show', $comment->user) : '#' }}" class="flex items-center gap-2 text-sm font-medium text-zinc-700 hover:text-amber-600 dark:text-zinc-300 dark:hover:text-amber-400">
<span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-teal-400 to-orange-500 text-[8px] font-bold text-white">{{ $comment->user?->initials() ?? '?' }}</span> {{ $comment->user?->username ?? __('admin.unknown') }} </a>
</td>
<td class="px-5 py-3.5 text-sm text-zinc-500 dark:text-zinc-400"> @if ($comment->video) <a href="{{ route('admin.videos.show', $comment->video) }}" class="hover:text-amber-600">{{ Str::limit($comment->video->title, 30) }}</a> @else <span class="text-zinc-500 dark:text-zinc-400">—</span> @endif </td>
<td class="px-5 py-3.5 text-sm text-zinc-500 dark:text-zinc-400">{{ $comment->likes_count }}</td>
<td class="px-5 py-3.5 text-sm text-zinc-500 dark:text-zinc-400">{{ $comment->created_at->format('d/m/Y') }}</td>
<td class="px-5 py-3.5 text-right">
<form method="POST" action="{{ route('admin.comments.destroy', $comment) }}" class="inline" onsubmit="return confirm("{{ __('admin.delete_comment_confirm') }}")"> @csrf @method('DELETE') <button type="submit" class="rounded-lg bg-rose-500/80 px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-rose-500">{{ __('common.delete') }}</button>
</form>
</td>
</tr> @empty <tr>
<td colspan="7" class="px-5 py-12 text-center text-sm text-zinc-500 dark:text-zinc-400">{{ __('admin.no_comments_found') }}</td>
</tr> @endforelse </tbody>
</table>
</div> @if ($comments->hasPages()) <div class="border-t border-zinc-200/60 dark:border-zinc-700/30 px-5 py-3"> {{ $comments->links() }} </div> @endif </div>
</x-admin-layout>
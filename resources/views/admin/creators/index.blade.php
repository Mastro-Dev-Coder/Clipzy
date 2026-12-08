<x-admin-layout :title="__('admin.creators_management')">
<div class="mb-8">
<p class="text-[11px] font-bold tracking-[.26em] uppercase text-amber-600 dark:text-amber-400">{{ __('admin.creators') }}</p>
<p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('admin.creators_subtitle_full') }}</p>
</div>
<div class="overflow-hidden rounded-2xl border border-zinc-200/60 dark:border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 backdrop-blur-xl">
<div class="overflow-x-auto">
<table class="w-full">
<thead>
<tr class="border-b border-zinc-200/60 dark:border-zinc-200/60 dark:border-zinc-700/30 text-left text-[11px] font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400  dark:text-zinc-500">
<th class="px-5 py-3">Creator</th>
<th class="px-5 py-3">Video</th>
<th class="px-5 py-3">{{ __("admin.followers") }}</th>
<th class="px-5 py-3">{{ __("admin.role") }}</th>
<th class="px-5 py-3">{{ __("admin.monetization") }}</th>
<th class="px-5 py-3 text-right">{{ __("admin.actions_col") }}</th>
</tr>
</thead>
<tbody class="divide-y divide-zinc-200/60 dark:divide-zinc-700/30"> @forelse ($creators as $creator) <tr class="transition-colors hover:bg-zinc-100 dark:hover:bg-zinc-800/30">
<td class="px-5 py-3.5">
<a href="{{ route('admin.users.show', $creator) }}" class="flex items-center gap-3">
<span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-teal-400 to-orange-500 text-[10px] font-bold text-white shadow-sm">{{ $creator->initials() }}</span>
<div class="min-w-0">
<p class="truncate text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $creator->name }}</p>
<p class="truncate text-xs text-zinc-500 dark:text-zinc-400">@ {{ $creator->username }}</p>
</div>
</a>
</td>
<td class="px-5 py-3.5 text-sm text-zinc-500 dark:text-zinc-400">{{ number_format($creator->videos_count) }}</td>
<td class="px-5 py-3.5 text-sm text-zinc-500 dark:text-zinc-400">{{ number_format($creator->followers_count) }}</td>
<td class="px-5 py-3.5">
<span class="inline-block rounded-lg px-2.5 py-1 text-[11px] font-semibold uppercase {{ $creator->role === 'admin' ? 'bg-amber-500/12 text-amber-400' : 'bg-teal-500/12 text-teal-400' }}">{{ $creator->role }}</span>
</td>
<td class="px-5 py-3.5"> @if ($creator->monetization_enabled) <span class="inline-flex items-center gap-1 rounded-lg bg-emerald-500/12 px-2.5 py-1 text-[11px] font-semibold text-emerald-400">
<span class="h-1.5 w-1.5 rounded-full bg-emerald-500">
</span> {{ __('admin.active') }} </span> @elseif ($creator->monetization_requested) <span class="inline-flex items-center gap-1 rounded-lg bg-amber-500/12 px-2.5 py-1 text-[11px] font-semibold text-amber-400">
<span class="h-1.5 w-1.5 rounded-full bg-amber-500">
</span> {{ __('admin.requested') }} </span> @else <span class="inline-flex items-center gap-1 rounded-lg bg-zinc-500/12 px-2.5 py-1 text-[11px] font-semibold text-zinc-500 dark:text-zinc-400">{{ __('admin.not_requested') }}</span> @endif </td>
<td class="px-5 py-3.5 text-right">
<form method="POST" action="{{ route('admin.creators.update', $creator) }}" class="inline-flex items-center gap-2"> @csrf @method('PATCH') <select name="monetization_enabled" onchange="this.form.submit()" class="rounded-lg bg-white dark:bg-zinc-800/40 border border-zinc-300/50 dark:border-zinc-600/30 px-2.5 py-1.5 text-xs font-medium backdrop-blur-xl focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20 dark:focus:border-amber-500/50">
<option value="1" {{ $creator->monetization_enabled ? 'selected' : '' }}>{{ __('admin.enable') }}</option>
<option value="0" {{ !$creator->monetization_enabled ? 'selected' : '' }}>{{ __('admin.disable') }}</option>
</select>
</form>
</td>
</tr> @empty <tr>
<td colspan="6" class="px-5 py-12 text-center text-sm text-zinc-500 dark:text-zinc-400">{{ __('admin.no_creators_found') }}</td>
</tr> @endforelse </tbody>
</table>
</div> @if ($creators->hasPages()) <div class="border-t border-zinc-200/60 dark:border-zinc-200/60 dark:border-zinc-700/30 px-5 py-3"> {{ $creators->links() }} </div> @endif </div>
</x-admin-layout>
<x-admin-layout :title="__('admin.payout_management')"> @php $totalPaid = $payouts->where('status', 'paid')->sum('amount'); $totalPending = $payouts->where('status', 'pending')->sum('amount'); $thisMonth = $payouts->where('status', 'paid')->filter(fn($p) => $p->paid_at && $p->paid_at->isCurrentMonth())->sum('amount'); @endphp <div class="mb-8">
<p class="text-[11px] font-bold tracking-[.26em] uppercase text-amber-600 dark:text-amber-400">{{ __('admin.monetization') }}</p>
<p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('admin.payouts_subtitle') }}</p>
</div>
<div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl">
<span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.total_paid') }}</span>
<p class="mt-2 text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ number_format($totalPaid, 2) }}€</p>
</div>
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl">
<span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.awaiting') }}</span>
<p class="mt-2 text-2xl font-bold text-amber-600 dark:text-amber-400">{{ number_format($totalPending, 2) }}€</p>
</div>
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl">
<span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.this_month') }}</span>
<p class="mt-2 text-2xl font-bold text-zinc-800 dark:text-zinc-100">{{ number_format($thisMonth, 2) }}€</p>
</div>
</div>
<div class="overflow-hidden rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 backdrop-blur-xl">
<div class="overflow-x-auto">
<table class="w-full">
<thead>
<tr class="border-b border-zinc-200/60 dark:border-zinc-700/30 text-left text-[11px] font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400  dark:text-zinc-500">
<th class="px-5 py-3">Creator</th>
<th class="px-5 py-3">{{ __("admin.amount") }}</th>
<th class="px-5 py-3">{{ __("admin.status_col") }}</th>
<th class="px-5 py-3">{{ __("admin.requested") }}</th>
<th class="px-5 py-3">{{ __("admin.paid") }}</th>
<th class="px-5 py-3 text-right">{{ __("admin.actions_col") }}</th>
</tr>
</thead>
<tbody class="divide-y divide-zinc-200/60 dark:divide-zinc-700/30"> @forelse ($payouts as $payout) <tr class="transition-colors hover:bg-zinc-100 dark:hover:bg-zinc-800/30">
<td class="px-5 py-3.5">
<div class="flex items-center gap-3">
<span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-teal-400 to-orange-500 text-[10px] font-bold text-white shadow-sm">{{ $payout->user?->initials() ?? '?' }}</span>
<div class="min-w-0">
<p class="truncate text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $payout->user?->name ?? __('admin.unknown') }}</p>
<p class="truncate text-xs text-zinc-500 dark:text-zinc-400">@ {{ $payout->user?->username ?? '?' }}</p>
</div>
</div>
</td>
<td class="px-5 py-3.5 text-sm font-bold text-zinc-800 dark:text-zinc-100">{{ number_format($payout->amount, 2) }}€</td>
<td class="px-5 py-3.5"> @php $statusStyles = [ 'paid' => 'bg-emerald-500/12 text-emerald-400', 'approved' => 'bg-sky-500/12 text-sky-400', 'pending' => 'bg-amber-500/12 text-amber-400', 'rejected' => 'bg-rose-500/12 text-rose-400', ]; @endphp <span class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-[11px] font-semibold {{ $statusStyles[$payout->status] ?? $statusStyles['pending'] }}">
<span class="h-1.5 w-1.5 rounded-full {{ $payout->status === 'paid' ? 'bg-emerald-500' : ($payout->status === 'rejected' ? 'bg-rose-500' : 'bg-amber-500') }}">
</span> {{ __('admin.status_' . $payout->status) }} </span>
</td>
<td class="px-5 py-3.5 text-sm text-zinc-500 dark:text-zinc-400">{{ $payout->created_at->format('d/m/Y') }}</td>
<td class="px-5 py-3.5 text-sm text-zinc-500 dark:text-zinc-400">{{ $payout->paid_at?->format('d/m/Y') ?? '-' }}</td>
<td class="px-5 py-3.5 text-right"> @if (in_array($payout->status, ['pending', 'approved'])) <div class="flex items-center justify-end gap-1.5">
<form method="POST" action="{{ route('admin.payouts.update', $payout) }}" class="inline"> @csrf @method('PATCH') <input type="hidden" name="status" value="approved">
<button type="submit" class="rounded-lg bg-sky-600/80 px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-sky-600">{{ __('admin.approve') }}</button>
</form>
<form method="POST" action="{{ route('admin.payouts.update', $payout) }}" class="inline"> @csrf @method('PATCH') <input type="hidden" name="status" value="paid">
<button type="submit" class="rounded-lg bg-emerald-600/80 px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-emerald-600">{{ __('admin.pay') }}</button>
</form>
<form method="POST" action="{{ route('admin.payouts.update', $payout) }}" class="inline" onsubmit="return confirm("{{ __('admin.reject_payout_confirm') }}")"> @csrf @method('PATCH') <input type="hidden" name="status" value="rejected">
<button type="submit" class="rounded-lg bg-rose-500/80 px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-rose-500">{{ __('admin.reject') }}</button>
</form>
</div> @else <span class="text-xs text-zinc-500 dark:text-zinc-400">—</span> @endif </td>
</tr> @empty <tr>
<td colspan="6" class="px-5 py-12 text-center text-sm text-zinc-500 dark:text-zinc-400">{{ __('admin.no_payouts_found') }}</td>
</tr> @endforelse </tbody>
</table>
</div> @if ($payouts->hasPages()) <div class="border-t border-zinc-200/60 dark:border-zinc-700/30 px-5 py-3"> {{ $payouts->links() }} </div> @endif </div>
</x-admin-layout>
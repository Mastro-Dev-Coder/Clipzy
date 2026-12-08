<x-admin-layout :title="__('admin.reports')">
    <div class="mb-8">
        <p class="text-[11px] font-bold tracking-[.26em] uppercase text-amber-600 dark:text-amber-400">{{ __('admin.moderation_word') }}</p>
        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('admin.reports_manage_subtitle') }}</p>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-zinc-800/60">
                    <x-icon.solar name="menu-dots" class="h-5 w-5 text-zinc-500 dark:text-zinc-400" />
                </div>
                <div>
            <span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">{{ __('admin.total') }}</span>
                    <p class="text-2xl font-bold text-zinc-800 dark:text-zinc-100">{{ number_format($stats['total']) }}</p>
                </div>
            </div>
        </div>
        <div class="rounded-2xl border border-amber-500/20 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-amber-500/10">
                    <x-icon.solar name="clock" class="h-5 w-5 text-amber-400" />
                </div>
                <div>
                    <span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">{{ __('admin.pending_word') }}</span>
                    <p class="text-2xl font-bold text-amber-400">{{ number_format($stats['pending']) }}</p>
                </div>
            </div>
        </div>
        <div class="rounded-2xl border border-green-500/20 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-green-500/10">
                    <x-icon.solar name="check-circle" class="h-5 w-5 text-green-400" />
                </div>
                <div>
                    <span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">{{ __('admin.action_taken') }}</span>
                    <p class="text-2xl font-bold text-green-400">{{ number_format($stats['action_taken']) }}</p>
                </div>
            </div>
        </div>
        <div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-zinc-800/60">
                    <x-icon.solar name="close-circle" class="h-5 w-5 text-zinc-500 dark:text-zinc-400" />
                </div>
                <div>
                    <span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">{{ __('admin.dismissed') }}</span>
                    <p class="text-2xl font-bold text-zinc-500 dark:text-zinc-400">{{ number_format($stats['dismissed']) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/85 dark:bg-zinc-900/50 backdrop-blur-xl overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-zinc-200/60 dark:border-zinc-700/30 px-5 py-4">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.segnalazioni.index') }}"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors {{ !request('status') ? 'bg-amber-500/15 text-amber-400' : 'text-zinc-500 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800/30 hover:text-zinc-200' }}">
                    {{ __('admin.all') }}
                </a>
                <a href="{{ route('admin.segnalazioni.index', ['status' => 'pending']) }}"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors {{ request('status') === 'pending' ? 'bg-amber-500/15 text-amber-400' : 'text-zinc-500 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800/30 hover:text-zinc-200' }}">
                    {{ __('admin.pending_word') }}
                </a>
                <a href="{{ route('admin.segnalazioni.index', ['status' => 'action_taken']) }}"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors {{ request('status') === 'action_taken' ? 'bg-green-500/15 text-green-400' : 'text-zinc-500 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800/30 hover:text-zinc-200' }}">
                    {{ __('admin.action_taken') }}
                </a>
                <a href="{{ route('admin.segnalazioni.index', ['status' => 'dismissed']) }}"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors {{ request('status') === 'dismissed' ? 'bg-zinc-500/15 text-zinc-700 dark:text-zinc-300' : 'text-zinc-500 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800/30 hover:text-zinc-200' }}">
                    {{ __('admin.dismissed') }}
                </a>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.segnalazioni.index', ['type' => 'video']) }}"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors {{ request('type') === 'video' ? 'bg-teal-500/15 text-teal-400' : 'text-zinc-500 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800/30 hover:text-zinc-200' }}">
                    {{ __('admin.type_video') }}
                </a>
                <a href="{{ route('admin.segnalazioni.index', ['type' => 'comment']) }}"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors {{ request('type') === 'comment' ? 'bg-teal-500/15 text-teal-400' : 'text-zinc-500 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800/30 hover:text-zinc-200' }}">
                    {{ __('admin.type_comment') }}
                </a>
                <a href="{{ route('admin.segnalazioni.index', ['type' => 'user']) }}"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors {{ request('type') === 'user' ? 'bg-teal-500/15 text-teal-400' : 'text-zinc-500 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800/30 hover:text-zinc-200' }}">
                    {{ __('admin.type_user') }}
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-zinc-200/60 dark:border-zinc-700/30 text-left text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                        <th class="px-5 py-3">ID</th>
                        <th class="px-5 py-3">{{ __("admin.type") }}</th>
                        <th class="px-5 py-3">{{ __("admin.reported_by") }}</th>
                        <th class="px-5 py-3">{{ __("admin.reason") }}</th>
                        <th class="px-5 py-3">{{ __("admin.status_col") }}</th>
                        <th class="px-5 py-3">{{ __("admin.date_col") }}</th>
                        <th class="px-5 py-3">{{ __("admin.actions_col") }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200/60 dark:divide-zinc-700/30">
                    @forelse ($reports as $report)
                        <tr class="hover:bg-zinc-100 dark:hover:bg-zinc-800/20 transition-colors">
                            <td class="px-5 py-3 text-sm text-zinc-700 dark:text-zinc-300">#{{ $report->id }}</td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-xs font-medium
                                    {{ $report->reportable_type === 'App\Models\Video' ? 'bg-violet-500/10 text-violet-400' : '' }}
                                    {{ $report->reportable_type === 'App\Models\Comment' ? 'bg-sky-500/10 text-sky-400' : '' }}
                                    {{ $report->reportable_type === 'App\Models\User' ? 'bg-amber-500/10 text-amber-400' : '' }}">
                                    <x-icon.solar name="{{ $report->reportable_type === 'App\Models\Video' ? 'video-play' : ($report->reportable_type === 'App\Models\Comment' ? 'chat' : 'user') }}" class="h-3.5 w-3.5" />
                                    {{ $report->reportable_type === 'App\Models\Video' ? __('admin.type_video') : ($report->reportable_type === 'App\Models\Comment' ? __('admin.type_comment') : __('admin.type_user')) }}
                                </span>
                            </td>
                            <td class="px-5 py-3">
                                <a href="{{ route('admin.users.show', $report->user) }}" class="flex items-center gap-2 text-sm text-zinc-700 dark:text-zinc-300 hover:text-amber-400 transition-colors">
                                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-gradient-to-br from-teal-400 to-orange-500 text-[8px] font-bold text-white">{{ $report->user->initials() }}</span>
                                    {{ '@' . $report->user->username }}
                                </a>
                            </td>
                            <td class="px-5 py-3 text-sm text-zinc-700 dark:text-zinc-300">{{ $report->reasonLabel() }}</td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $report->statusBadge() }}">
                                    {{ $report->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-sm text-zinc-500">{{ $report->created_at->diffForHumans() }}</td>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('admin.segnalazioni.show', $report) }}"
                                        class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-zinc-500 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800/30 hover:text-zinc-200 transition-colors">
                                        {{ __('admin.details') }}
                                    </a>
                                    @if ($report->status === 'pending')
                                        <a href="{{ route('admin.segnalazioni.show', $report) }}#respond"
                                            class="rounded-lg px-2.5 py-1.5 text-xs font-semibold bg-amber-500/10 text-amber-400 hover:bg-amber-500/20 transition-colors">
                                            {{ __('admin.respond') }}
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-sm text-zinc-500">
                                <x-icon.solar name="menu-dots" class="mx-auto h-8 w-8 mb-3 text-zinc-600" />
                                @if (request('status')) {{ __('admin.no_reports_with_status') }} @else {{ __('admin.no_reports') }} @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($reports->hasPages())
            <div class="border-t border-zinc-200/60 dark:border-zinc-700/30 px-5 py-3">
                {{ $reports->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>

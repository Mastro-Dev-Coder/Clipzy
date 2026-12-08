<x-admin-layout :title="__('admin.report_number', ['id' => $report->id])">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <a href="{{ route('admin.segnalazioni.index') }}" class="mb-2 inline-flex items-center gap-1 text-xs text-zinc-500 hover:text-zinc-700 dark:text-zinc-300 transition-colors">
                <x-icon.solar name="arrow-left" class="h-3.5 w-3.5" />
                {{ __('admin.back_to_reports') }}
            </a>
            <p class="text-[11px] font-bold tracking-[.26em] uppercase text-amber-600 dark:text-amber-400 mt-2">Report #{{ $report->id }}</p>
        </div>
        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $report->statusBadge() }}">
            {{ $report->statusLabel() }}
        </span>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2 space-y-6">
            <div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/85 dark:bg-zinc-900/50 p-6 backdrop-blur-xl">
                <h3 class="mb-4 text-sm font-bold text-zinc-800 dark:text-zinc-100">{{ __('admin.report_details') }}</h3>
                <dl class="space-y-4">
                    <div class="flex justify-between">
                        <dt class="text-xs text-zinc-500">{{ __("admin.reported_by") }}</dt>
                        <dd class="text-sm text-zinc-700 dark:text-zinc-300">
                            <a href="{{ route('admin.users.show', $report->user) }}" class="hover:text-amber-400">
                                {{ $report->user->name }} (<span>@</span>{{ $report->user->username }})
                            </a>
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-xs text-zinc-500">{{ __("admin.content_type") }}</dt>
                        <dd class="text-sm text-zinc-700 dark:text-zinc-300">
                            {{ $report->reportable_type === 'App\Models\Video' ? __('admin.type_video') : ($report->reportable_type === 'App\Models\Comment' ? __('admin.type_comment') : __('admin.type_user')) }}
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-xs text-zinc-500">{{ __("admin.reason") }}</dt>
                        <dd class="text-sm text-zinc-700 dark:text-zinc-300">{{ $report->reasonLabel() }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-xs text-zinc-500">{{ __("admin.date_col") }}</dt>
                        <dd class="text-sm text-zinc-700 dark:text-zinc-300">{{ $report->created_at->format('d M Y H:i') }}</dd>
                    </div>
                    @if ($report->message)
                        <div>
                            <dt class="text-xs text-zinc-500 mb-1">{{ __("admin.user_message") }}</dt>
                            <dd class="text-sm text-zinc-700 dark:text-zinc-300 rounded-lg bg-white dark:bg-zinc-800/40 p-3">{{ $report->message }}</dd>
                        </div>
                    @endif
                    @if ($report->admin_message)
                        <div>
                            <dt class="text-xs text-zinc-500 mb-1">{{ __("admin.admin_response") }}</dt>
                            <dd class="text-sm text-zinc-700 dark:text-zinc-300 rounded-lg bg-amber-500/5 border border-amber-500/20 p-3">{{ $report->admin_message }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/85 dark:bg-zinc-900/50 p-6 backdrop-blur-xl">
                <h3 class="mb-4 text-sm font-bold text-zinc-800 dark:text-zinc-100">{{ __('admin.reported_content') }}</h3>
                @php $reportable = $report->reportable; @endphp

                @if ($report->reportable_type === 'App\Models\Video' && $reportable)
                    <div class="flex items-start gap-4">
                        <div class="shrink-0">
                            <img src="{{ $reportable->thumbnail_url }}" class="h-20 w-28 rounded-lg object-cover" />
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $reportable->title }}</p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">{{ Str::limit($reportable->description ?? '', 200) }}</p>
                            <div class="mt-2 flex items-center gap-3 text-xs text-zinc-500">
                                <span>{{ number_format($reportable->views_count) }} {{ __('admin.views_word') }}</span>
                                <span>{{ number_format($reportable->likes_count) }} like</span>
                                <span>{{ __('admin.by_user', ['username' => '@' . $reportable->user->username]) }}</span>
                            </div>
                            <a href="{{ route('admin.videos.show', $reportable) }}"
                                class="mt-2 inline-flex items-center gap-1 text-xs text-amber-400 hover:text-amber-300">
                                <x-icon.solar name="eye" class="h-3.5 w-3.5" /> {{ __("admin.view_video") }}
                            </a>
                        </div>
                    </div>
                @elseif ($report->reportable_type === 'App\Models\Comment' && $reportable)
                    <div class="rounded-lg bg-white dark:bg-zinc-800/40 p-4">
                        <div class="flex items-start gap-2">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-rose-400 to-cyan-400 text-[8px] font-bold text-white">{{ $reportable->user->initials() }}</span>
                            <div>
                                <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $reportable->user->username }}</p>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">{{ $reportable->body }}</p>
                                <p class="text-[11px] text-zinc-500 mt-1">{{ __('admin.on_video', ['title' => $reportable->video?->title ?? 'N/A']) }}</p>
                            </div>
                        </div>
                    </div>
                @elseif ($report->reportable_type === 'App\Models\User' && $reportable)
                    <div class="flex items-center gap-4">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-teal-400 to-orange-500 text-sm font-bold text-white">{{ $reportable->initials() }}</span>
                        <div>
                            <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $reportable->name }}</p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">@{{ $reportable->username }}</p>
                            <p class="text-xs text-zinc-500 mt-0.5">{{ $reportable->email }}</p>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('admin.users.show', $reportable) }}"
                            class="inline-flex items-center gap-1 text-xs text-amber-400 hover:text-amber-300">
                            <x-icon.solar name="eye" class="h-3.5 w-3.5" /> {{ __("admin.view_profile") }}
                        </a>
                    </div>
                @else
                    <p class="text-sm text-zinc-500">{{ __('admin.content_unavailable') }}</p>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            @if ($report->status === 'pending')
                <div id="respond" class="rounded-2xl border border-amber-500/20 bg-white/85 dark:bg-zinc-900/50 p-6 backdrop-blur-xl">
                    <h3 class="mb-4 text-sm font-bold text-amber-400">{{ __('admin.respond_to_report') }}</h3>

                    <div class="mb-4 space-y-2">
                        <p class="text-xs text-zinc-500 mb-2">{{ __('admin.predefined_messages') }}</p>
                        @foreach ($predefinedMessages as $msg)
                            <button type="button"
                                onclick="document.getElementById('admin_message').value = '{{ addslashes($msg) }}'; document.getElementById('admin_message').dispatchEvent(new Event('input'));"
                                class="w-full rounded-lg border border-zinc-200/60 dark:border-zinc-700/30 bg-zinc-800/30 px-3 py-2 text-left text-[11px] text-zinc-500 dark:text-zinc-400 hover:bg-zinc-800/60 hover:text-zinc-200 transition-colors">
                                {{ Str::limit($msg, 90) }}
                            </button>
                        @endforeach
                    </div>

                    <form method="POST" action="{{ route('admin.segnalazioni.respond', $report) }}" class="space-y-4">
                        @csrf
                        <div>
                            <textarea name="admin_message" id="admin_message" rows="4"
                                class="w-full rounded-lg border border-zinc-300/50 dark:border-zinc-600/30 bg-white dark:bg-zinc-800/40 px-3 py-2 text-sm text-zinc-800 dark:text-zinc-200 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 focus:border-amber-500/40 focus:outline-none focus:ring-1 focus:ring-amber-500/20"
                                placeholder="{{ __("admin.custom_message_placeholder") }}" required></textarea>
                        </div>
                        <div class="flex flex-col gap-2">
                            <button type="submit" name="status" value="action_taken"
                                class="w-full rounded-lg bg-amber-500/15 px-4 py-2.5 text-sm font-bold text-amber-400 hover:bg-amber-500/25 transition-colors active:scale-[0.98]">
                                {{ __('admin.take_action') }}
                            </button>
                            <button type="submit" name="status" value="reviewed"
                                class="w-full rounded-lg bg-blue-500/10 px-4 py-2.5 text-sm font-bold text-blue-400 hover:bg-blue-500/20 transition-colors active:scale-[0.98]">
                                {{ __('admin.reviewed_no_action') }}
                            </button>
                            <button type="submit" name="status" value="dismissed"
                                class="w-full rounded-lg bg-white dark:bg-zinc-800/40 px-4 py-2.5 text-sm font-bold text-zinc-500 dark:text-zinc-400 hover:bg-zinc-200/60 dark:hover:bg-zinc-700/50 transition-colors active:scale-[0.98]">
                                {{ __('admin.dismiss_report') }}
                            </button>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('admin.segnalazioni.dismiss', $report) }}" class="mt-4">
                        @csrf
                        <button type="submit"
                            class="w-full rounded-lg border border-zinc-200/60 dark:border-zinc-700/30 px-4 py-2 text-xs font-semibold text-zinc-500 hover:bg-zinc-100 dark:hover:bg-zinc-800/30 hover:text-zinc-200 transition-colors"
                            onclick="return confirm("{{ __('admin.archive_confirm') }}")">
                            {{ __('admin.archive_without_responding') }}
                        </button>
                    </form>
                </div>
            @else
                <div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/85 dark:bg-zinc-900/50 p-6 backdrop-blur-xl">
                    <h3 class="mb-4 text-sm font-bold text-zinc-800 dark:text-zinc-100">{{ __('admin.report_status') }}</h3>
                    <p class="text-sm text-zinc-700 dark:text-zinc-300">{!! __('admin.marked_as', ['status' => $report->statusLabel()]) !!}</p>
                    @if ($report->admin)
                        <p class="text-xs text-zinc-500 mt-2">{{ __('admin.by_admin', ['name' => $report->admin->name]) }}</p>
                    @endif
                    @if ($report->admin_message)
                        <div class="mt-3 rounded-lg bg-amber-500/5 border border-amber-500/20 p-3">
                            <p class="text-xs text-zinc-500 mb-1">{{ __("admin.response_sent") }}</p>
                            <p class="text-sm text-zinc-700 dark:text-zinc-300">{{ $report->admin_message }}</p>
                        </div>
                    @endif
                </div>
            @endif

            <form method="POST" action="{{ route('admin.segnalazioni.destroy', $report) }}"
                onsubmit="return confirm("{{ __('admin.delete_report_confirm') }}")">
                @csrf @method('DELETE')
                <button type="submit"
                    class="w-full rounded-lg border border-red-500/20 px-4 py-2 text-xs font-semibold text-red-400 hover:bg-red-500/10 transition-colors">
                    {{ __('admin.delete_report') }}
                </button>
            </form>
        </div>
    </div>
</x-admin-layout>

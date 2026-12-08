<x-admin-layout :title="__('admin.users')">
    <div class="mb-8">
        <p class="text-[11px] font-bold tracking-[.26em] uppercase text-amber-600 dark:text-amber-400">{{ __('admin.administration') }}
        </p>
        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('admin.users_subtitle') }}</p>
    </div>
    <div
        class="mb-6 rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-5 backdrop-blur-xl">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <div class="min-w-0 flex-1">
                <input type="text" name="search" placeholder="{{ __("admin.search_placeholder") }}"
                    value="{{ request('search') }}"
                    class="w-full rounded-xl bg-white border border-zinc-300/60 dark:bg-zinc-800/40 dark:border-zinc-600/30 px-4 py-2.5 text-sm placeholder-zinc-400 backdrop-blur-xl focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20 dark:placeholder-zinc-500">
            </div>
            <select name="role"
                class="rounded-xl bg-white border border-zinc-300/60 dark:bg-zinc-800/40 dark:border-zinc-600/30 px-4 py-2.5 text-sm backdrop-blur-xl focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
                <option value="">{{ __('admin.all_roles') }}</option>
                <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>{{ __('admin.user') }}</option>
                <option value="creator" {{ request('role') === 'creator' ? 'selected' : '' }}>Creator</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
            <button type="submit"
                class="rounded-xl bg-amber-600 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-amber-700">{{ __('admin.filter') }}</button>
            @if (request()->anyFilled(['search', 'role']))
                <a href="{{ route('admin.users.index') }}"
                    class="rounded-xl bg-zinc-100 px-5 py-2.5 text-sm font-medium text-zinc-900 transition-colors hover:bg-zinc-200 dark:bg-zinc-800/40 dark:text-zinc-300 dark:hover:bg-zinc-700/60">{{ __('admin.clear') }}</a>
            @endif
        </form>
    </div>
    <div
        class="overflow-hidden rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 backdrop-blur-xl">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr
                        class="border-b border-zinc-200/60 dark:border-zinc-700/30 text-left text-[11px] font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400  dark:text-zinc-500">
                        <th class="px-5 py-3">{{ __("admin.user_col") }}</th>
                        <th class="px-5 py-3">{{ __("admin.email") }}</th>
                        <th class="px-5 py-3">{{ __("admin.role") }}</th>
                        <th class="px-5 py-3">Video</th>
                        <th class="px-5 py-3">{{ __("admin.status_col") }}</th>
                        <th class="px-5 py-3">{{ __("admin.registered") }}</th>
                        <th class="px-5 py-3 text-right">{{ __("admin.actions_col") }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200/60 dark:divide-zinc-700/30">
                    @forelse ($users as $user)
                        <tr class="transition-colors hover:bg-zinc-100 dark:hover:bg-zinc-800/30">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('admin.users.show', $user) }}" class="flex items-center gap-3">
                                    @if ($user->avatar_path)
                                        <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="{{ $user->name }}" class="h-9 w-9 rounded-full object-cover">
                                    @else
                                        <span
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-teal-400 to-orange-500 text-[10px] font-bold text-white shadow-sm">{{ $user->initials() }}</span>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-zinc-800 dark:text-zinc-100">
                                            {{ $user->name }}</p>
                                        <p class="truncate text-xs text-zinc-500 dark:text-zinc-400">@
                                            {{ $user->username }}</p>
                                    </div>
                                </a>
                            </td>
                            <td class="px-5 py-3.5 text-sm text-zinc-500 dark:text-zinc-400">{{ $user->email }}</td>
                            <td class="px-5 py-3.5"> @php $roleColors = [ 'admin' => 'bg-amber-500/12 text-amber-400', 'creator' => 'bg-teal-500/12 text-teal-400', 'user' => 'bg-zinc-500/12 text-zinc-500 dark:text-zinc-400', ]; @endphp <span
                                    class="inline-block rounded-lg px-2.5 py-1 text-[11px] font-semibold uppercase {{ $roleColors[$user->role] ?? $roleColors['user'] }}">{{ $user->role }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-sm text-zinc-500 dark:text-zinc-400">
                                {{ $user->videos_count ?? $user->videos()->count() }}</td>
                            <td class="px-5 py-3.5">
                                @if ($user->is_banned)
                                    <span
                                        class="inline-flex items-center gap-1 rounded-lg bg-rose-500/12 px-2.5 py-1 text-[11px] font-semibold text-rose-400">
                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-500">
                                        </span> {{ __('admin.banned') }} </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1 rounded-lg bg-emerald-500/12 px-2.5 py-1 text-[11px] font-semibold text-emerald-400">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500">
                                        </span> {{ __('admin.active') }} </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-sm text-zinc-500 dark:text-zinc-400">
                                {{ $user->created_at->format('d/m/Y') }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('admin.users.show', $user) }}"
                                    class="inline-flex items-center gap-1 rounded-lg bg-zinc-100 px-3 py-1.5 text-xs font-semibold text-zinc-900 transition-colors hover:bg-zinc-200">
                                    {{ __('admin.details') }}
                                </a>
                            </td>
                    </tr> @empty <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-sm text-zinc-500 dark:text-zinc-400">
                                {{ __('admin.no_users_found') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="border-t border-zinc-200/60 dark:border-zinc-700/30 px-5 py-3"> {{ $users->links() }} </div>
        @endif
    </div>
</x-admin-layout>

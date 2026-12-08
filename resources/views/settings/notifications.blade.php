<x-layout :title="__('notifications.title') . ' · ' . \App\Models\AppSetting::get('site_name')">
    <section class="h-full overflow-y-auto custom-scrollbar">
        <div class="relative mx-auto max-w-3xl space-y-6 px-6 py-6">
            <div class="pointer-events-none absolute -top-24 right-4 h-80 w-80 rounded-full opacity-20 blur-3xl"
                style="background: radial-gradient(circle, var(--accent), transparent 65%);"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full opacity-15 blur-3xl"
                style="background: radial-gradient(circle, var(--accent-2), transparent 65%);"></div>

            <div class="relative flex items-center gap-4">
                <a href="{{ route('settings.index') }}"
                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl text-white shadow-lg shadow-(--accent)/25 transition hover:opacity-90"
                    style="background: var(--accent-grad);" aria-label="{{ __('notifications.back_to_settings') }}">
                    <x-icon.solar name="chevron-left" class="h-6 w-6" />
                </a>
                <div class="min-w-0">
                    <h1 class="text-2xl font-bold tracking-tight text-white">{{ __('notifications.title') }}</h1>
                    <p class="mt-0.5 text-sm text-zinc-400">{{ __('notifications.subtitle') }}</p>
                </div>
            </div>

            @if (session('success'))
                <div class="relative rounded-2xl border border-emerald-500/25 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('settings.notifications.update') }}"
                class="relative overflow-hidden rounded-3xl border border-white/[0.08] bg-gradient-to-br from-[#1a1a1f]/95 via-[#141417]/95 to-[#101013]/95 p-5 backdrop-blur-xl sm:p-6">
                @csrf
                <div class="pointer-events-none absolute -right-20 -top-24 h-64 w-64 rounded-full opacity-20 blur-3xl"
                    style="background: radial-gradient(circle, var(--accent), transparent 65%);"></div>

                <div class="relative divide-y divide-white/[0.05]">
                    @php
                        $options = [
                            'follow' => ['label' => __('notifications.opt_follow'), 'description' => __('notifications.opt_follow_desc'), 'icon' => 'user'],
                            'like' => ['label' => __('notifications.opt_like'), 'description' => __('notifications.opt_like_desc'), 'icon' => 'heart'],
                            'comment' => ['label' => __('notifications.opt_comment'), 'description' => __('notifications.opt_comment_desc'), 'icon' => 'comment'],
                            'message' => ['label' => __('notifications.opt_message'), 'description' => __('notifications.opt_message_desc'), 'icon' => 'send'],
                            'repost' => ['label' => __('notifications.opt_repost'), 'description' => __('notifications.opt_repost_desc'), 'icon' => 'share'],
                        ];
                    @endphp

                    @foreach ($options as $key => $option)
                        <label class="flex cursor-pointer items-center gap-4 py-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/[0.05]"
                                style="color: var(--accent)">
                                <x-icon.solar :name="$option['icon']" class="h-5 w-5" />
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-sm font-semibold text-white">{{ $option['label'] }}</span>
                                <span class="mt-0.5 block text-xs text-zinc-500">{{ $option['description'] }}</span>
                            </span>
                            <input type="checkbox" name="notifications_{{ $key }}" value="1"
                                @checked($prefs[$key] ?? true)
                                class="h-5 w-5 shrink-0 cursor-pointer rounded accent-[var(--accent)]">
                        </label>
                    @endforeach
                </div>

                <div class="mt-4 flex justify-end">
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-(--accent)/25 transition hover:opacity-90"
                        style="background: var(--accent-grad);">
                        <x-icon.solar name="check-circle" class="h-4 w-4" />
                        {{ __('notifications.save_prefs') }}
                    </button>
                </div>
            </form>
        </div>
    </section>
</x-layout>

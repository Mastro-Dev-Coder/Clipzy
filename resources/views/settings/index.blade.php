<x-layout :title="__('settings.index_page_title') . ' · ' . \App\Models\AppSetting::get('site_name')">
    <section class="h-full overflow-y-auto custom-scrollbar">
        <div class="relative mx-auto max-w-4xl space-y-6 px-6 py-6">
            <div class="pointer-events-none absolute -top-24 right-4 h-80 w-80 rounded-full opacity-20 blur-3xl"
                style="background: radial-gradient(circle, var(--accent), transparent 65%);"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full opacity-15 blur-3xl"
                style="background: radial-gradient(circle, var(--accent-2), transparent 65%);"></div>

            <div class="relative flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl text-white shadow-lg shadow-(--accent)/25"
                    style="background: var(--accent-grad);">
                    <x-icon.solar name="settings" class="h-6 w-6" />
                </div>
                <div class="min-w-0">
                    <h1 class="text-2xl font-bold tracking-tight text-white">{{ __('nav.settings') }}</h1>
                    <p class="mt-0.5 text-sm text-zinc-400">{{ __('settings.index_subtitle') }}</p>
                </div>
            </div>

            <div
                class="relative overflow-hidden rounded-3xl border border-white/[0.08] bg-gradient-to-br from-[#1a1a1f]/95 via-[#141417]/95 to-[#101013]/95 p-5 backdrop-blur-xl sm:p-6">
                <div class="pointer-events-none absolute -right-20 -top-24 h-64 w-64 rounded-full opacity-20 blur-3xl"
                    style="background: radial-gradient(circle, var(--accent), transparent 65%);"></div>

                <div class="relative grid gap-3 sm:grid-cols-2">
                    @php
                        $items = [
                            [
                                'label' => 'Modifica profilo',
                                'description' => 'Avatar, cover, bio e social',
                                'icon' => 'pen-2',
                                'route' => route('profile.edit'),
                                'style' => 'normal',
                            ],
                            [
                                'label' => 'Sicurezza',
                                'description' => 'Password e autenticazione a due fattori',
                                'icon' => 'shield',
                                'route' => route('security.edit'),
                                'style' => 'normal',
                            ],
                            [
                                'label' => 'Notifiche',
                                'description' => 'Scegli quali notifiche ricevere',
                                'icon' => 'bell',
                                'route' => route('settings.notifications'),
                                'style' => 'normal',
                            ],
                            [
                                'label' => 'Contenuti',
                                'description' => 'Visibilità e preferenze contenuti',
                                'icon' => 'upload',
                                'route' => route('settings.content'),
                                'style' => 'normal',
                            ],
                            [
                                'label' => 'Aspetto',
                                'description' => 'Tema e aspetto dell\'interfaccia',
                                'icon' => 'palette',
                                'route' => route('appearance.edit'),
                                'style' => 'normal',
                            ],
                            [
                                'label' => 'Elimina account',
                                'description' => 'Chiudi definitivamente il tuo account',
                                'icon' => 'close-circle',
                                'route' => route('settings.account'),
                                'style' => 'danger',
                            ],
                        ];
                    @endphp

                    @foreach ($items as $item)
                        <a href="{{ $item['route'] }}"
                            class="group flex items-center gap-4 rounded-2xl border p-4 transition-all duration-200 {{ $item['style'] === 'danger' ? 'border-red-500/20 bg-red-500/[0.04] hover:bg-red-500/[0.08]' : 'border-white/[0.06] bg-white/[0.02] hover:border-white/[0.14] hover:bg-white/[0.05]' }}">
                            <span
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $item['style'] === 'danger' ? 'bg-red-500/10 text-red-400' : 'bg-white/[0.05] text-zinc-300 group-hover:text-white' }}"
                                style="{{ $item['style'] === 'danger' ? '' : 'color: var(--accent)' }}">
                                <x-icon.solar :name="$item['icon']" class="h-5 w-5" />
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-sm font-semibold text-white">{{ $item['label'] }}</span>
                                <span class="mt-0.5 block truncate text-xs text-zinc-500">{{ $item['description'] }}</span>
                            </span>
                            <x-icon.solar name="chevron-right" class="h-4 w-4 shrink-0 text-zinc-600 transition-colors group-hover:text-zinc-300" />
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-layout>

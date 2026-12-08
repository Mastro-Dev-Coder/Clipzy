<x-layout :title="'{{ __('settings.delete_account') }} · ' . \App\Models\AppSetting::get('site_name')">
    <section class="h-full overflow-y-auto custom-scrollbar">
        <div class="relative mx-auto max-w-3xl space-y-6 px-6 py-6">
            <div class="pointer-events-none absolute -top-24 right-4 h-80 w-80 rounded-full opacity-20 blur-3xl"
                style="background: radial-gradient(circle, #ef4444, transparent 65%);"></div>

            <div class="relative flex items-center gap-4">
                <a href="{{ route('settings.index') }}"
                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl text-white shadow-lg shadow-red-500/25 transition hover:opacity-90"
                    style="background: linear-gradient(135deg, #ef4444, #b91c1c);" aria-label="Torna alle impostazioni">
                    <x-icon.solar name="chevron-left" class="h-6 w-6" />
                </a>
                <div class="min-w-0">
                    <h1 class="text-2xl font-bold tracking-tight text-white">{{ __('settings.delete_account') }}</h1>
                    <p class="mt-0.5 text-sm text-zinc-400">Chiudi definitivamente il tuo account.</p>
                </div>
            </div>

            <div
                class="relative overflow-hidden rounded-3xl border border-red-500/20 bg-gradient-to-br from-red-500/[0.06] via-[#141417]/95 to-[#101013]/95 p-5 backdrop-blur-xl sm:p-6">
                <div class="pointer-events-none absolute -right-20 -top-24 h-64 w-64 rounded-full opacity-15 blur-3xl"
                    style="background: radial-gradient(circle, #ef4444, transparent 65%);"></div>

                <div class="relative space-y-4">
                    <div>
                        <h2 class="text-lg font-semibold text-white">Zona pericolosa</h2>
                        <p class="mt-1 text-sm text-zinc-400">
                            {{ __("settings.account_warn1") }}
                            {{ __("settings.account_warn2") }}
                        </p>
                    </div>

                    <livewire:settings.delete-user-form />
                </div>
            </div>
        </div>
    </section>
</x-layout>

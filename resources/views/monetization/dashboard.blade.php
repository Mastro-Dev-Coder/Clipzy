<x-layout :title="__('monetization.dashboard_title') . ' · ' . \App\Models\AppSetting::get('site_name')">
    <section class="space-y-6">
        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-[2rem] border border-zinc-200/60 dark:border-white/10 bg-white/80 dark:bg-white/5 p-6">
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Saldo disponibile</p>
                <p class="mt-2 text-3xl font-semibold text-zinc-800 dark:text-white">${{ number_format((float) $user->available_balance, 2) }}</p>
            </div>
            <div class="rounded-[2rem] border border-zinc-200/60 dark:border-white/10 bg-white/80 dark:bg-white/5 p-6">
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Monetizzazione</p>
                <p class="mt-2 text-3xl font-semibold text-zinc-800 dark:text-white">{{ $user->monetization_enabled ? 'Attiva' : 'In review' }}</p>
            </div>
            <div class="rounded-[2rem] border border-zinc-200/60 dark:border-white/10 bg-white/80 dark:bg-white/5 p-6">
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Payout richiesti</p>
                <p class="mt-2 text-3xl font-semibold text-zinc-800 dark:text-white">{{ number_format($user->payouts->count()) }}</p>
            </div>
        </div>

        <div class="rounded-[2rem] border border-zinc-200/60 dark:border-white/10 bg-white/80 dark:bg-white/5 p-6">
            <h2 class="text-xl font-semibold text-zinc-800 dark:text-white">Ultimi earnings</h2>
            <div class="mt-4 space-y-3">
                @foreach ($earnings as $earning)
                    <div class="flex items-center justify-between rounded-2xl border border-white/10 px-4 py-3">
                        <span>{{ $earning->earning_date->format('d/m/Y') }}</span>
                        <span class="text-zinc-700 dark:text-zinc-300">{{ number_format($earning->valid_views) }} valid views</span>
                        <span class="font-medium text-zinc-800 dark:text-white">${{ number_format((float) $earning->amount, 2) }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layout>


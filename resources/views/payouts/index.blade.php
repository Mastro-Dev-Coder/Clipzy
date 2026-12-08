<x-layout :title="'Payouts · ' . \App\Models\AppSetting::get('site_name')">
    <section class="grid gap-6 lg:grid-cols-[0.9fr_1.1fr]">
        <div class="rounded-[2rem] border border-zinc-200/60 dark:border-white/10 bg-white/80 dark:bg-white/5 p-8">
            <h1 class="text-3xl font-semibold text-zinc-800 dark:text-white">Richiedi payout</h1>
            <p class="mt-3 text-sm text-zinc-500 dark:text-zinc-400">Soglia minima: ${{ number_format($minimum, 2) }}</p>
            <form method="POST" action="{{ route('monetization.payouts.request') }}" class="mt-6 space-y-4">
                @csrf
                <input type="number" step="0.01" name="amount" placeholder="Importo" class="w-full rounded-2xl border border-zinc-200/60 dark:border-white/10 bg-zinc-950 px-4 py-3 text-sm">
                <button class="rounded-full bg-white px-5 py-3 text-sm font-medium text-zinc-950">Invia richiesta</button>
            </form>
        </div>
        <div class="rounded-[2rem] border border-zinc-200/60 dark:border-white/10 bg-white/80 dark:bg-white/5 p-8">
            <h2 class="text-xl font-semibold text-zinc-800 dark:text-white">Storico richieste</h2>
            <div class="mt-4 space-y-3">
                @foreach ($payouts as $payout)
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-white/10 px-4 py-3 text-sm">
                        <span>${{ number_format((float) $payout->amount, 2) }}</span>
                        <span class="uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">{{ $payout->status }}</span>
                        <span>{{ optional($payout->requested_at)->format('d/m/Y H:i') }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">{{ $payouts->links() }}</div>
        </div>
    </section>
</x-layout>


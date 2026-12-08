<x-layout :title="'Earnings · ' . \App\Models\AppSetting::get('site_name')">
    <div class="rounded-[2rem] border border-zinc-200/60 dark:border-white/10 bg-white/80 dark:bg-white/5 p-6">
        <h1 class="text-3xl font-semibold text-zinc-800 dark:text-white">Storico guadagni</h1>
        <div class="mt-6 space-y-3">
            @foreach ($earnings as $earning)
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-white/10 px-4 py-3 text-sm">
                    <span>{{ $earning->earning_date->format('d/m/Y') }}</span>
                    <span>{{ number_format($earning->valid_views) }} valid views</span>
                    <span>RPM ${{ number_format((float) $earning->rpm, 2) }}</span>
                    <span class="font-medium text-zinc-800 dark:text-white">${{ number_format((float) $earning->amount, 2) }}</span>
                </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $earnings->links() }}</div>
    </div>
</x-layout>


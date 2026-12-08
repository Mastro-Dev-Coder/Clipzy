<x-layout :title="__('monetization.settings_title') . ' · ' . \App\Models\AppSetting::get('site_name')">
    <div class="mx-auto max-w-2xl rounded-[2rem] border border-zinc-200/60 dark:border-white/10 bg-white/80 dark:bg-white/5 p-8">
        <h1 class="text-3xl font-semibold text-zinc-800 dark:text-white">Impostazioni monetizzazione</h1>
        <form method="POST" action="{{ route('monetization.settings.update') }}" class="mt-6 space-y-5">
            @csrf
            @method('PUT')
            <label class="flex items-center gap-3 text-sm text-zinc-700 dark:text-zinc-300">
                <input type="checkbox" name="monetization_requested" value="1" @checked($user->monetization_requested) class="rounded border-zinc-200 dark:border-white/20 bg-zinc-900">
                {{ __("monetization.request_enable") }}
            </label>
            <button class="rounded-full bg-white px-5 py-3 text-sm font-medium text-zinc-950">Aggiorna richiesta</button>
        </form>
    </div>
</x-layout>


<x-layout :title="'AI Assistant · ' . \App\Models\AppSetting::get('site_name')">
    @php($result = session('ai_result_id') ? \App\Models\AiGeneration::find(session('ai_result_id')) : null)
    <section class="grid gap-6 lg:grid-cols-[0.95fr_1.05fr]">
        <div class="rounded-[2rem] border border-zinc-200/60 dark:border-white/10 bg-white/80 dark:bg-white/5 p-8">
            <h1 class="text-3xl font-semibold text-zinc-800 dark:text-white">AI Assistant</h1>
            <form method="POST" action="{{ route('ai.generate.video.meta') }}" class="mt-6 space-y-4">
                @csrf
                <textarea name="prompt" rows="10" placeholder="{{ __('ai.prompt_ph') }}" class="w-full rounded-[1.5rem] border border-zinc-200/60 dark:border-white/10 bg-zinc-950 px-4 py-4 text-sm text-zinc-800 dark:text-white"></textarea>
                <button class="rounded-full bg-white px-5 py-3 text-sm font-medium text-zinc-950">{{ __('ai.generate') }}</button>
            </form>
        </div>
        <div class="space-y-6">
            @if ($result)
                <div class="rounded-[2rem] border border-zinc-200/60 dark:border-white/10 bg-white/80 dark:bg-white/5 p-8">
                    <p class="text-xs uppercase tracking-[0.35em] text-amber-300">{{ strtoupper($result->provider) }}</p>
                    <h2 class="mt-2 text-2xl font-semibold text-zinc-800 dark:text-white">{{ $result->generated_title }}</h2>
                    <p class="mt-4 text-sm text-zinc-700 dark:text-zinc-300">{{ $result->generated_description }}</p>
                    <div class="mt-4 rounded-2xl bg-zinc-950 p-4 text-sm text-cyan-200">{{ $result->generated_hashtags }}</div>
                    <div class="mt-4 rounded-2xl border border-zinc-200/60 dark:border-white/10 p-4 text-sm text-zinc-800 dark:text-white">{{ $result->generated_hook }}</div>
                    <ul class="mt-4 space-y-2 text-sm text-zinc-700 dark:text-zinc-300">
                        @foreach ($result->retention_tips ?? [] as $tip)
                            <li>{{ $tip }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="rounded-[2rem] border border-zinc-200/60 dark:border-white/10 bg-white/80 dark:bg-white/5 p-8">
                <h2 class="text-xl font-semibold text-zinc-800 dark:text-white">{{ __('ai.recent_history') }}</h2>
                <div class="mt-4 space-y-3">
                    @foreach ($history as $item)
                        <div class="rounded-2xl border border-white/10 px-4 py-3">
                            <p class="text-xs uppercase tracking-[0.2em] text-zinc-500">{{ $item->provider }}</p>
                            <p class="mt-2 font-medium text-zinc-800 dark:text-white">{{ $item->generated_title }}</p>
                            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ \Illuminate\Support\Str::limit($item->prompt, 110) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-layout>


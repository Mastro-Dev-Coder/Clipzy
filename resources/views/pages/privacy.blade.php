<x-layout :title="__('pages.privacy.title') . ' · ' . config('app.name')">
    <section class="mx-auto max-w-3xl py-12 px-4">
        <h1 class="text-2xl font-bold text-zinc-100">{{ __('pages.privacy.title') }}</h1>
        <div class="mt-6 space-y-4 text-sm text-zinc-400 leading-relaxed">
            <p>{{ __('pages.privacy.p0') }}</p>
            <h2 class="text-lg font-semibold text-zinc-200 mt-6">{{ __('pages.privacy.h1') }}</h2>
            <p>{{ __('pages.privacy.p1') }}</p>
            <h2 class="text-lg font-semibold text-zinc-200 mt-6">{{ __('pages.privacy.h2') }}</h2>
            <p>{{ __('pages.privacy.p2') }}</p>
            <h2 class="text-lg font-semibold text-zinc-200 mt-6">{{ __('pages.privacy.h3') }}</h2>
            <p>{{ __('pages.privacy.p3') }}</p>
        </div>
    </section>
</x-layout>

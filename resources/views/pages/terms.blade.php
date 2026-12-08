<x-layout :title="__('pages.terms.title') . ' · ' . config('app.name')">
    <section class="mx-auto max-w-3xl py-12 px-4">
        <h1 class="text-2xl font-bold text-zinc-100">{{ __('pages.terms.title') }}</h1>
        <div class="mt-6 space-y-4 text-sm text-zinc-400 leading-relaxed">
            <p>{!! __('pages.terms.p0', ['app' => config('app.name')]) !!}</p>
        </div>
    </section>
</x-layout>

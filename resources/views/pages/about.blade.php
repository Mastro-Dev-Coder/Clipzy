<x-layout :title="__('pages.about.title') . ' · ' . \App\Models\AppSetting::get('site_name')">
    <section class="mx-auto max-w-3xl py-12 px-4">
        <h1 class="text-2xl font-bold text-zinc-100">{{ __('pages.about.title') }}</h1>
        <div class="mt-6 space-y-4 text-sm text-zinc-400 leading-relaxed">
            <p>{!! __('pages.about.p1', ['app' => config('app.name')]) !!}</p>
            <p>{{ __('pages.about.p2') }}</p>
        </div>
    </section>
</x-layout>

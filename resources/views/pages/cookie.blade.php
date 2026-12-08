<x-layout :title="__('pages.cookie.title') . ' · ' . \App\Models\AppSetting::get('site_name')">
    <section class="mx-auto max-w-3xl py-12 px-4">
        <h1 class="text-2xl font-bold text-zinc-100">{{ __('pages.cookie.title') }}</h1>
        <div class="mt-6 space-y-4 text-sm text-zinc-400 leading-relaxed">
            <p>{!! __('pages.cookie.intro', ['site' => \App\Models\AppSetting::get('site_name')]) !!}</p>
            <h2 class="text-lg font-semibold text-zinc-200 mt-6">{{ __('pages.cookie.h1') }}</h2>
            <p>{{ __('pages.cookie.p1') }}</p>
            <h2 class="text-lg font-semibold text-zinc-200 mt-6">{{ __('pages.cookie.h2') }}</h2>
            <p>{{ __('pages.cookie.p2') }}</p>
            <h2 class="text-lg font-semibold text-zinc-200 mt-6">{{ __('pages.cookie.h3') }}</h2>
            <p>{{ __('pages.cookie.p3') }}</p>
            <h2 class="text-lg font-semibold text-zinc-200 mt-6">{{ __('pages.cookie.h4') }}</h2>
            <p>{{ __('pages.cookie.p4') }}</p>
            <h2 class="text-lg font-semibold text-zinc-200 mt-6">{{ __('pages.cookie.h5') }}</h2>
            <p>{{ __('pages.cookie.p5') }} <a href="{{ route('contact') }}" class="text-cyan-500 hover:text-cyan-600 font-semibold">{{ __('pages.cookie.contact_link') }}</a>.</p>
        </div>
    </section>
</x-layout>

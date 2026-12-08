<x-layout :title="__('pages.contact.title') . ' · ' . \App\Models\AppSetting::get('site_name')">
    <section class="mx-auto max-w-3xl py-12 px-4">
        <h1 class="text-2xl font-bold text-zinc-100">{{ __('pages.contact.title') }}</h1>
        <div class="mt-6 space-y-4 text-sm text-zinc-400 leading-relaxed">
            <p>{{ __('pages.contact.p1') }}
                <a href="mailto:support@clipzy.app" class="text-cyan-500 hover:text-cyan-600 font-semibold">support@clipzy.app</a>.
            </p>
            <p>{{ __('pages.contact.p2') }}</p>
        </div>
    </section>
</x-layout>

<x-layout :title="__('settings.index_page_title') . ' · ' . \App\Models\AppSetting::get('site_name')">
    <section class="h-full overflow-y-auto custom-scrollbar">
        <div class="mx-auto max-w-3xl px-6 py-6">
            {{ $slot }}
        </div>
    </section>
</x-layout>

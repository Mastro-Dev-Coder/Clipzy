<x-layout :title="__('common.creators_page_title') . ' · ' . \App\Models\AppSetting::get('site_name')">
    <section class="mx-auto max-w-[1360px] space-y-6">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($creators as $creator)
                @include('creators.partials.creator-card', ['creator' => $creator])
            @endforeach
        </div>
        <div>{{ $creators->links() }}</div>
    </section>
</x-layout>

<x-layout :title="'Suoni · ' . \App\Models\AppSetting::get('site_name')">
    <section class="h-full overflow-y-auto custom-scrollbar px-6 py-6 space-y-6">
        <div class="mx-auto max-w-[1360px] space-y-6">
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($sounds as $sound)
                    @include('sounds.partials.sound-card', ['sound' => $sound])
                @endforeach
            </div>
            <div>{{ $sounds->links() }}</div>
        </div>
    </section>
</x-layout>

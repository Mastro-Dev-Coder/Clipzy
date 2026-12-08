<x-layouts.reel :title="$video->title . ' · Reels · ' . \App\Models\AppSetting::get('site_name')">
    <div data-feed class="relative h-full w-full overflow-hidden" style="scrollbar-width:none; -ms-overflow-style:none;">
        @include('reels.partials.feed-item', [
            'video' => $video,
            'navPrev' => $prevVideo ? route('reels.show', $prevVideo) : null,
            'navNext' => $nextVideo ? route('reels.show', $nextVideo) : null,
            'ambient' => true,
        ])
    </div>

    @include('videos.partials.share-modal')
</x-layouts.reel>

<x-layouts.reel title="{{ $video->title . ' · Video · ' . \App\Models\AppSetting::get('site_name') }}">
    @include('reels.partials.feed-item', [
        'video' => $video,
        'navPrev' => $prevVideo ? route('videos.show', $prevVideo) : null,
        'navNext' => $nextVideo ? route('videos.show', $nextVideo) : null,
        'ambient' => true,
        'showTopbar' => true,
    ])
</x-layouts.reel>

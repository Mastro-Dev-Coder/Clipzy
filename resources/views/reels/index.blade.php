@extends('components.layouts.reel')

@section('title', 'Reels · ' . \App\Models\AppSetting::get('site_name'))

@section('content')
    <section data-feed
        class="[&::-webkit-scrollbar]:hidden [scrollbar-width:none] h-full w-full snap-y snap-mandatory overflow-y-auto scroll-smooth"
        data-feed-url="{{ route('reels.index') }}">
        @forelse ($videos as $index => $video)
            @php
                $videoSlugs = $videos->pluck('slug')->values();
                $prevSlug = $index > 0 ? $videoSlugs[$index - 1] : null;
                $nextSlug = $index < $videoSlugs->count() - 1 ? $videoSlugs[$index + 1] : null;
            @endphp
            <article class="relative h-screen w-full snap-start" data-reel-article="{{ $video->slug }}">
                @include('reels.partials.feed-item', [
                    'video' => $video,
                    'navPrev' => $prevSlug ? route('reels.show', $prevSlug) : null,
                    'navNext' => $nextSlug ? route('reels.show', $nextSlug) : null,
                    'ambient' => false,
                    'showTopbar' => false,
                ])
            </article>
        @empty
            <div class="flex h-screen items-center justify-center">
                <p class="text-zinc-500 text-sm">{{ __('feed.reels_empty') }}</p>
            </div>
        @endforelse
    </section>

    @include('videos.partials.share-modal')
@endsection

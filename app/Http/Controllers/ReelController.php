<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Video;
use App\Services\FeedService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ReelController extends Controller
{
    public function __construct(private readonly FeedService $feedService) {}

    public function index(Request $request)
    {
        $videos = $this->feedService->paginated($request->user(), ['only_reels' => true]);

        return view('reels.index', compact('videos'));
    }

    public function show(Video $video)
    {
        abort_unless($video->is_reel, 404);
        abort_unless($video->is_approved || auth()->id() === $video->user_id || auth()->user()?->is_admin, 404);
        abort_if($video->visibility === 'private' && auth()->id() !== $video->user_id && !auth()->user()?->is_admin, 403);

        $viewer = auth()->user();
        $video->load([
            'user.followers',
            'sound',
            'reposts.user',
            'comments' => fn($query) => $query
                ->whereNull('parent_id')
                ->with(['user', 'parent.user', 'replies.user', 'replies.parent.user'])
                ->latest(),
        ]);
        $video->setAttribute('is_liked', $viewer ? $video->likes()->where('user_id', $viewer->id)->exists() : false);
        $video->setAttribute('is_saved', $viewer ? $video->saves()->where('user_id', $viewer->id)->exists() : false);
        $video->setAttribute('is_reposted', $viewer ? $video->reposts()->where('user_id', $viewer->id)->exists() : false);
        $video->setAttribute('is_following_creator', $viewer ? $viewer->following()->where('followed_id', $video->user_id)->exists() : false);
        $video->setAttribute('repost_overlay', app(\App\Services\RepostService::class)->overlay($video, $viewer));
        $video->comments->each(function ($comment) use ($viewer): void {
            $comment->setAttribute('is_liked', $viewer ? $comment->likes()->where('user_id', $viewer->id)->exists() : false);
            $comment->replies->each(function ($reply) use ($viewer): void {
                $reply->setAttribute('is_liked', $viewer ? $reply->likes()->where('user_id', $viewer->id)->exists() : false);
            });
        });

        $prevVideo = null;
        $nextVideo = null;

        // Navigazione coerente con l'ordine del feed: stessi filtri + stessa formula
        // di feed_score (FeedService) così "giu" porta sempre al reel sotto nel feed.
        $followingIds = $viewer?->following()->pluck('users.id')->all() ?? [];
        $likedSoundIds = $viewer?->likedVideos()->whereNotNull('sound_id')->pluck('videos.sound_id')->filter()->unique()->all() ?? [];
        $hiddenIds = $viewer?->hiddenVideos()->pluck('videos.id')->all() ?? [];

        $orderedSlugs = Video::query()
            ->published()
            ->where('is_reel', true)
            ->where(function (Builder $builder) use ($viewer): void {
                $builder->where('visibility', 'public');

                if ($viewer) {
                    $builder->orWhere(function (Builder $followersQuery) use ($viewer): void {
                        $followersQuery
                            ->where('visibility', 'followers')
                            ->whereIn('user_id', $viewer->following()->select('users.id'));
                    });
                }
            })
            ->when($hiddenIds, fn (Builder $builder) => $builder->whereNotIn('videos.id', $hiddenIds))
            ->select('videos.slug')
            ->selectRaw('
                (
                    (views_count * 1.0)
                    + (likes_count * 4.0)
                    + (comments_count * 6.0)
                    + (saves_count * 5.0)
                    + (shares_count * 7.0)
                    + 12
                    + (CASE WHEN user_id IN ('.($followingIds ? implode(',', $followingIds) : '0').') THEN 30 ELSE 0 END)
                    + (CASE WHEN sound_id IN ('.($likedSoundIds ? implode(',', $likedSoundIds) : '0').') THEN 14 ELSE 0 END)
                ) AS feed_score
            ')
            ->orderByDesc('feed_score')
            ->orderByDesc('published_at')
            ->pluck('slug')
            ->values();

        $currentIndex = $orderedSlugs->search($video->slug);

        if ($currentIndex !== false) {
            $prevSlug = $currentIndex > 0 ? $orderedSlugs[$currentIndex - 1] : null;
            $nextSlug = $currentIndex < $orderedSlugs->count() - 1 ? $orderedSlugs[$currentIndex + 1] : null;
            $prevVideo = $prevSlug ? Video::query()->where('slug', $prevSlug)->first() : null;
            $nextVideo = $nextSlug ? Video::query()->where('slug', $nextSlug)->first() : null;
        }

        return view('reels.show', compact('video', 'prevVideo', 'nextVideo'));
    }
}

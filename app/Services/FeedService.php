<?php

namespace App\Services;

use App\Models\User;
use App\Models\Video;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class FeedService
{
    public function paginated(?User $user, array $filters = []): LengthAwarePaginator
    {
        $perPage = $filters['per_page'] ?? config('clipzy.feed.per_page');
        $onlyReels = (bool) ($filters['only_reels'] ?? false);
        $onlyFollowing = (bool) ($filters['only_following'] ?? false);
        $orientation = $filters['orientation'] ?? null;
        $q = $filters['q'] ?? null;
        $random = (bool) ($filters['random'] ?? false);
        $randomRecent = (bool) ($filters['random_recent'] ?? false);

        $followingIds = $user?->following()->pluck('users.id')->all() ?? [];
        $likedSoundIds = $user?->likedVideos()->whereNotNull('sound_id')->pluck('videos.sound_id')->filter()->unique()->all() ?? [];
        $hiddenIds = $user?->hiddenVideos()->pluck('videos.id')->all() ?? [];

        $query = Video::query()
            ->with([
                'user',
                'sound',
                'reposts.user',
                'comments' => fn ($query) => $query
                    ->whereNull('parent_id')
                    ->with(['user', 'parent.user', 'replies.user', 'replies.parent.user'])
                    ->latest()
                    ->limit(6),
            ])
            ->published()
            ->where(function (Builder $builder) use ($user): void {
                $builder->where('visibility', 'public');

                if ($user) {
                    $builder->orWhere(function (Builder $followersQuery) use ($user): void {
                        $followersQuery
                            ->where('visibility', 'followers')
                            ->whereIn('user_id', $user->following()->select('users.id'));
                    });
                }
            })
            ->when($hiddenIds, fn (Builder $builder) => $builder->whereNotIn('videos.id', $hiddenIds))
            ->when($onlyReels, fn (Builder $builder) => $builder->where('is_reel', true))
            ->when($onlyFollowing && $user, fn (Builder $builder) => $builder->whereIn('user_id', $followingIds ?: [0]))
            ->when($orientation, fn (Builder $builder) => $builder->where('orientation', $orientation))
            ->when($q, function (Builder $builder) use ($q): void {
                $builder->where(function (Builder $search) use ($q): void {
                    $search
                        ->where('title', 'like', '%'.$q.'%')
                        ->orWhere('description', 'like', '%'.$q.'%');
                });
            })
            ->select('videos.*')
            ->when($random, fn (Builder $builder) => $builder->inRandomOrder())
            ->when($randomRecent, fn (Builder $builder) => $builder->orderByRaw('(0.35 + (0.65 / (1 + (TIMESTAMPDIFF(HOUR, published_at, NOW()) / 24)))) * RAND() DESC'))
            ->when(!$random && !$randomRecent, function (Builder $builder): void {
                $builder
                    ->orderByDesc('published_at');
            })
            ->paginate($perPage);

        $query->through(function (Video $video) use ($user) {
            $video->setAttribute('is_liked', $user ? $video->likes()->where('user_id', $user->id)->exists() : false);
            $video->setAttribute('is_saved', $user ? $video->saves()->where('user_id', $user->id)->exists() : false);
            $video->setAttribute('is_reposted', $user ? $video->reposts()->where('user_id', $user->id)->exists() : false);
            $video->setAttribute('is_following_creator', $user ? $user->following()->where('followed_id', $video->user_id)->exists() : false);
            $video->setAttribute('repost_overlay', app(RepostService::class)->overlay($video, $user));
            $video->comments->each(function ($comment) use ($user): void {
                $comment->setAttribute('is_liked', $user ? $comment->likes()->where('user_id', $user->id)->exists() : false);
                $comment->replies->each(function ($reply) use ($user): void {
                    $reply->setAttribute('is_liked', $user ? $reply->likes()->where('user_id', $user->id)->exists() : false);
                });
            });

            return $video;
        });

        return $query;
    }
}

<?php

namespace App\Services;

use App\Models\Story;
use App\Models\StoryInteraction;
use App\Models\StoryLike;
use App\Models\StorySlide;
use App\Models\StoryView;
use App\Models\User;
use App\Models\Video;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class StoryService
{
    public function stories(?User $user, bool $onlyFollowing = false): array
    {
        $followingIds = $user?->following()->pluck('users.id')->all() ?? [];

        $videos = Video::query()
            ->with([
                'user',
                'sound',
                'likes' => fn ($query) => $query->where('user_id', $user?->id),
            ])
            ->published()
            ->where(function (Builder $builder): void {
                $builder->where('media_type', 'video')->orWhereNull('media_type');
            })
            ->where('published_at', '>=', now()->subHours(24))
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
            ->when($onlyFollowing && $user, fn (Builder $builder) => $builder->whereIn('user_id', $followingIds ?: [0]))
            ->orderByDesc('published_at')
            ->limit(60)
            ->get();

        $stories = [];
        $minPublishedAt = [];

        $createdStories = $this->createdStories($user, $onlyFollowing, $followingIds);
        $createdCreatorIds = array_keys($createdStories['stories']);
        foreach ($createdStories['stories'] as $creatorId => $story) {
            $stories[$creatorId] = $story;
            $minPublishedAt[$creatorId] = $createdStories['minPublishedAt'][$creatorId];
        }

        foreach ($videos as $video) {
            $creator = $video->user;
            $creatorId = $creator->id;

            if (in_array($creatorId, $createdCreatorIds, true)) {
                continue;
            }

            $publishedAt = $video->published_at;
            if ($publishedAt) {
                $minPublishedAt[$creatorId] = isset($minPublishedAt[$creatorId]) && $minPublishedAt[$creatorId]->lt($publishedAt)
                    ? $minPublishedAt[$creatorId]
                    : $publishedAt;
            }

            if (! isset($stories[$creatorId])) {
                $stories[$creatorId] = [
                    'id' => 'story-'.$creatorId,
                    'viewed' => false,
                    'is_own' => $user !== null && $creatorId === $user->id,
                    'creator' => [
                        'id' => $creator->id,
                        'username' => $creator->username,
                        'name' => $creator->name,
                        'avatar_url' => $creator->avatar_url,
                        'initials' => $creator->initials(),
                    ],
                    'created_at' => ($video->published_at ?? $video->created_at)->toIso8601String(),
                    'slides' => [],
                ];
            }

            if (count($stories[$creatorId]['slides']) >= 6) {
                continue;
            }

            $stories[$creatorId]['slides'][] = $this->videoSlide($video);
        }

        $viewedByCreator = [];
        if ($user) {
            $viewedByCreator = StoryView::query()
                ->where('user_id', $user->id)
                ->get()
                ->keyBy('creator_id')
                ->all();
        }

        $result = array_slice(array_values($stories), 0, 12);

        foreach ($result as &$story) {
            $creatorId = (int) $story['creator']['id'];
            $view = $viewedByCreator[$creatorId] ?? null;
            $minPublished = $minPublishedAt[$creatorId] ?? null;
            $story['viewed'] = $view !== null
                && $minPublished !== null
                && $view->viewed_at->gte($minPublished);
        }
        unset($story);

        return $result;
    }

    /**
     * Single creator's active story, in the same shape as stories(), or null if none is visible.
     */
    public function creatorStory(?User $user, User $creator): ?array
    {
        $built = $this->createdStories($user, false, []);
        $creatorId = $creator->id;

        if (isset($built['stories'][$creatorId])) {
            $story = $built['stories'][$creatorId];
            $minPublished = $built['minPublishedAt'][$creatorId] ?? null;
            $story['viewed'] = false;

            if ($user) {
                $view = StoryView::query()
                    ->where('user_id', $user->id)
                    ->where('creator_id', $creatorId)
                    ->first();

                $story['viewed'] = $view !== null
                    && $minPublished !== null
                    && $view->viewed_at->gte($minPublished);
            }

            return $story;
        }

        return $this->videoStory($user, $creator);
    }

    /**
     * A video-based story for a single creator (their recent published videos),
     * or null when the creator has no visible video within the story window.
     */
    public function videoStory(?User $user, User $creator): ?array
    {
        $videos = Video::query()
            ->with([
                'user',
                'sound',
                'likes' => fn ($query) => $query->where('user_id', $user?->id),
            ])
            ->published()
            ->where(function (Builder $builder): void {
                $builder->where('media_type', 'video')->orWhereNull('media_type');
            })
            ->where('user_id', $creator->id)
            ->where('published_at', '>=', now()->subHours(24))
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
            ->orderByDesc('published_at')
            ->limit(6)
            ->get();

        if ($videos->isEmpty()) {
            return null;
        }

        $first = $videos->first();
        $story = [
            'id' => 'story-'.$creator->id,
            'viewed' => false,
            'is_own' => $user !== null && $creator->id === $user->id,
            'created_at' => ($first->published_at ?? $first->created_at)->toIso8601String(),
            'creator' => [
                'id' => $creator->id,
                'username' => $creator->username,
                'name' => $creator->name,
                'avatar_url' => $creator->avatar_url,
                'initials' => $creator->initials(),
            ],
            'slides' => $videos->map(fn (Video $video) => $this->videoSlide($video))->values()->all(),
        ];

        if ($user) {
            $view = StoryView::query()
                ->where('user_id', $user->id)
                ->where('creator_id', $creator->id)
                ->first();
            $minPublished = $first->published_at ?? $first->created_at;

            $story['viewed'] = $view !== null && $view->viewed_at->gte($minPublished);
        }

        return $story;
    }

    /**
     * A single created story by id, in the same shape as stories(). Used when a
     * chat story-reply card must open the exact story the user replied to (not
     * the creator's latest one). Returns null when not active or not visible.
     */
    public function storyById(int $storyId, ?User $user): ?array
    {
        $story = Story::query()
            ->with(['user', 'slides'])
            ->active()
            ->whereKey($storyId)
            ->first();

        if ($story === null || ! $this->isStoryVisible($story, $user)) {
            return null;
        }

        $payload = $this->createdStoryPayload($story, $user);

        if ($user) {
            $view = StoryView::query()
                ->where('user_id', $user->id)
                ->where('creator_id', $story->user_id)
                ->first();
            $payload['viewed'] = $view !== null && $view->viewed_at->gte($story->created_at);
        }

        return $payload;
    }

    /**
     * A single video-based story from a specific video by id. Used when a chat
     * video-story reply card must open the exact video the user replied to,
     * regardless of the recent-videos window.
     */
    public function videoStoryById(int $videoId, ?User $user): ?array
    {
        $video = Video::query()
            ->with([
                'user',
                'sound',
                'likes' => fn ($query) => $query->where('user_id', $user?->id),
            ])
            ->published()
            ->whereKey($videoId)
            ->first();

        if ($video === null || ! $this->isVideoVisible($video, $user)) {
            return null;
        }

        $creator = $video->user;
        $isOwn = $user !== null && $creator->id === $user->id;

        $story = [
            'id' => 'story-'.$creator->id,
            'viewed' => false,
            'is_own' => $isOwn,
            'created_at' => ($video->published_at ?? $video->created_at)->toIso8601String(),
            'creator' => [
                'id' => $creator->id,
                'username' => $creator->username,
                'name' => $creator->name,
                'avatar_url' => $creator->avatar_url,
                'initials' => $creator->initials(),
            ],
            'slides' => [$this->videoSlide($video)],
        ];

        if ($user) {
            $view = StoryView::query()
                ->where('user_id', $user->id)
                ->where('creator_id', $creator->id)
                ->first();
            $minPublished = $video->published_at ?? $video->created_at;
            $story['viewed'] = $view !== null && $view->viewed_at->gte($minPublished);
        }

        return $story;
    }

    /**
     * Build a single created story payload (slides, interactions, likes) for a
     * specific story, mirroring the shape produced by createdStories().
     */
    private function createdStoryPayload(Story $story, ?User $user): array
    {
        $creator = $story->user;
        $isOwn = $user !== null && $creator->id === $user->id;
        $slideIds = $story->slides->pluck('id')->all();

        $myInteractions = $this->interactionsForSlides($slideIds, $user);
        $allInteractions = $this->allInteractionsForSlides($slideIds);
        $likedSlideIds = StoryLike::query()
            ->whereIn('story_slide_id', $slideIds)
            ->where('user_id', $user?->id)
            ->pluck('story_slide_id');
        $slideLikeCounts = StoryLike::query()
            ->whereIn('story_slide_id', $slideIds)
            ->selectRaw('story_slide_id, count(*) as total')
            ->groupBy('story_slide_id')
            ->pluck('total', 'story_slide_id');

        return [
            'id' => 'story-'.$creator->id,
            'viewed' => false,
            'is_own' => $isOwn,
            'created_at' => $story->created_at->toIso8601String(),
            'creator' => [
                'id' => $creator->id,
                'username' => $creator->username,
                'name' => $creator->name,
                'avatar_url' => $creator->avatar_url,
                'initials' => $creator->initials(),
            ],
            'sound_title' => $story->sound_title,
            'sound_url' => $story->sound_stream_url,
            'slides' => $story->slides->map(fn ($slide) => [
                'id' => 'slide-'.$slide->id,
                'type' => $slide->media_type,
                'video_url' => $slide->media_type === 'video' ? $slide->media_url : null,
                'image_url' => $slide->media_type === 'image' ? $slide->media_url : null,
                'thumbnail_url' => $slide->media_type === 'image' ? $slide->media_url : $slide->thumbnail_url,
                'background' => $slide->background,
                'filter' => $slide->filter,
                'effect' => $slide->effect,
                'overlay' => $slide->overlay ?? [],
                'interactions' => $myInteractions[$slide->id] ?? [],
                'results' => $this->buildResults($slide, ($allInteractions[$slide->id] ?? collect())->groupBy('item_key')),
                'duration' => (float) ($slide->duration ?? 5),
                'sound_title' => null,
                'is_liked' => $user !== null && $likedSlideIds->contains($slide->id),
                'likes_count' => (int) ($slideLikeCounts[$slide->id] ?? 0),
                'likeable' => ! $isOwn,
            ])->values()->all(),
        ];
    }

    private function isStoryVisible(Story $story, ?User $user): bool
    {
        if ($story->visibility === 'public') {
            return true;
        }

        return $user !== null
            && $story->visibility === 'followers'
            && $user->following()->where('users.id', $story->user_id)->exists();
    }

    private function isVideoVisible(Video $video, ?User $user): bool
    {
        if ($video->visibility === 'public') {
            return true;
        }

        return $user !== null
            && $video->visibility === 'followers'
            && $user->following()->where('users.id', $video->user_id)->exists();
    }

    /**
     * A video-based story slide entry (recent published video shown in the ring).
     */
    private function videoSlide(Video $video): array
    {
        return [
            'id' => $video->id,
            'type' => 'video',
            'video_url' => $video->video_url,
            'thumbnail_url' => $video->thumbnail_url,
            'duration' => (float) ($video->duration ?? 15),
            'sound_title' => $video->sound?->title ?? 'Original sound',
            'is_liked' => $video->likes->isNotEmpty(),
            'likes_count' => (int) $video->likes_count,
            'likeable' => true,
            'overlay' => [],
            'interactions' => [],
            'results' => [],
        ];
    }

    private function createdStories(?User $user, bool $onlyFollowing, array $followingIds): array
    {
        $stories = [];
        $minPublishedAt = [];

        $query = Story::query()
            ->with(['user', 'slides'])
            ->active()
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
            ->when($onlyFollowing && $user, fn (Builder $builder) => $builder->whereIn('user_id', $followingIds ?: [0]))
            ->orderByDesc('created_at')
            ->limit(60)
            ->get();

        $slideIds = $query->flatMap(fn ($story) => $story->slides)->pluck('id')->all();
        $myInteractions = $this->interactionsForSlides($slideIds, $user);
        $allInteractions = $this->allInteractionsForSlides($slideIds);
        $likedSlideIds = StoryLike::query()
            ->whereIn('story_slide_id', $slideIds)
            ->where('user_id', $user?->id)
            ->pluck('story_slide_id');
        $slideLikeCounts = StoryLike::query()
            ->whereIn('story_slide_id', $slideIds)
            ->selectRaw('story_slide_id, count(*) as total')
            ->groupBy('story_slide_id')
            ->pluck('total', 'story_slide_id');

        foreach ($query as $story) {
            $creator = $story->user;
            $creatorId = $creator->id;

            if (isset($stories[$creatorId])) {
                continue;
            }

            $isOwn = $user !== null && $creatorId === $user->id;

            $stories[$creatorId] = [
                'id' => 'story-'.$creatorId,
                'viewed' => false,
                'is_own' => $isOwn,
                'created_at' => $story->created_at->toIso8601String(),
                'creator' => [
                    'id' => $creator->id,
                    'username' => $creator->username,
                    'name' => $creator->name,
                    'avatar_url' => $creator->avatar_url,
                    'initials' => $creator->initials(),
                ],
                'sound_title' => $story->sound_title,
                'sound_url' => $story->sound_stream_url,
                'slides' => $story->slides->map(fn ($slide) => [
                    'id' => 'slide-'.$slide->id,
                    'type' => $slide->media_type,
                    'video_url' => $slide->media_type === 'video' ? $slide->media_url : null,
                    'image_url' => $slide->media_type === 'image' ? $slide->media_url : null,
                    'thumbnail_url' => $slide->media_type === 'image' ? $slide->media_url : $slide->thumbnail_url,
                    'background' => $slide->background,
                    'filter' => $slide->filter,
                    'effect' => $slide->effect,
                    'overlay' => $slide->overlay ?? [],
                    'interactions' => $myInteractions[$slide->id] ?? [],
                    'results' => $this->buildResults($slide, ($allInteractions[$slide->id] ?? collect())->groupBy('item_key')),
                    'duration' => (float) ($slide->duration ?? 5),
                    'sound_title' => null,
                    'is_liked' => $user !== null && $likedSlideIds->contains($slide->id),
                    'likes_count' => (int) ($slideLikeCounts[$slide->id] ?? 0),
                    'likeable' => ! $isOwn,
                ])->values()->all(),
            ];

            $minPublishedAt[$creatorId] = $story->created_at;
        }

        return [
            'stories' => $stories,
            'minPublishedAt' => $minPublishedAt,
        ];
    }

    /**
     * Current user's interactions keyed by slide id => [item_key => payload].
     */
    public function interactionsForSlides(array $slideIds, ?User $user): array
    {
        if (! $user || ! $slideIds) {
            return [];
        }

        return StoryInteraction::query()
            ->whereIn('story_slide_id', $slideIds)
            ->where('user_id', $user->id)
            ->get()
            ->groupBy('story_slide_id')
            ->map(fn (Collection $rows) => $rows
                ->mapWithKeys(fn (StoryInteraction $row) => [
                    $row->item_key => ['kind' => $row->kind, 'value' => $row->value],
                ])
                ->all())
            ->all();
    }

    /**
     * All interactions (any user) keyed by slide id => [item_key => rows].
     */
    private function allInteractionsForSlides(array $slideIds): array
    {
        if (! $slideIds) {
            return [];
        }

        return StoryInteraction::query()
            ->whereIn('story_slide_id', $slideIds)
            ->get()
            ->groupBy('story_slide_id')
            ->all();
    }

    /**
     * Aggregated results for every interactive widget of a slide.
     *
     * @param  Collection<int, StoryInteraction>|Collection<int, Collection<int, StoryInteraction>>  $itemGroups
     */
    public function buildResults(StorySlide $slide, Collection $itemGroups): array
    {
        $results = [];

        foreach ($slide->overlay ?? [] as $item) {
            $key = (string) ($item['id'] ?? '');

            if ($key === '' || $key === '0') {
                continue;
            }

            $type = $item['type'] ?? null;
            $rows = $itemGroups[$key] ?? collect();

            if ($type === 'poll' || $type === 'quiz') {
                $count = count($item['options'] ?? []);
                $counts = array_fill(0, $count, 0);

                foreach ($rows as $row) {
                    $option = (int) ($row->value['option'] ?? -1);
                    if ($option >= 0 && $option < $count) {
                        $counts[$option]++;
                    }
                }

                $results[$key] = ['kind' => $type, 'counts' => $counts, 'total' => array_sum($counts)];
            } elseif ($type === 'slider') {
                $values = [];

                foreach ($rows as $row) {
                    if (isset($row->value['value']) && is_numeric($row->value['value'])) {
                        $values[] = (float) $row->value['value'];
                    }
                }

                $results[$key] = [
                    'kind' => 'slider',
                    'avg' => $values ? (int) round(array_sum($values) / count($values)) : null,
                    'total' => count($values),
                ];
            } elseif ($type === 'question') {
                $results[$key] = ['kind' => 'question', 'total' => count($rows)];
            }
        }

        return $results;
    }

    /**
     * Recompute aggregated results for a single widget item.
     */
    public function itemResults(StorySlide $slide, string $itemKey): array
    {
        $grouped = StoryInteraction::query()
            ->where('story_slide_id', $slide->id)
            ->get()
            ->groupBy('item_key');

        return $this->buildResults($slide, $grouped)[$itemKey] ?? [];
    }
}

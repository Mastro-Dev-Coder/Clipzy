<?php

namespace App\Support\Api;

use App\Models\Comment;
use App\Models\Sound;
use App\Models\User;
use App\Models\Video;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MobileResource
{
    public static function paginated(LengthAwarePaginator $paginator, callable $mapper): array
    {
        return [
            'data' => $paginator->getCollection()->map($mapper)->values()->all(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'has_more_pages' => $paginator->hasMorePages(),
            ],
        ];
    }

    public static function user(User $user, ?User $viewer = null): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $viewer && $viewer->is($user) ? $user->email : null,
            'avatar_url' => $user->avatar_url,
            'cover_url' => $user->cover_url,
            'bio' => $user->bio,
            'website_url' => $user->website_url,
            'role' => $user->role,
            'followers_count' => $user->followers_count ?? $user->followers()->count(),
            'following_count' => $user->following_count ?? $user->following()->count(),
            'videos_count' => $user->videos_count ?? $user->videos()->count(),
            'liked_videos_public' => (bool) $user->liked_videos_public,
            'monetization_enabled' => (bool) $user->monetization_enabled,
            'is_admin' => (bool) $user->is_admin,
            'is_following' => $viewer && ! $viewer->is($user)
                ? $viewer->following()->where('followed_id', $user->id)->exists()
                : false,
        ];
    }

    public static function sound(?Sound $sound): ?array
    {
        if (! $sound) {
            return null;
        }

        return [
            'id' => $sound->id,
            'title' => $sound->title,
            'slug' => $sound->slug,
            'creator_name' => $sound->creator_name,
            'audio_url' => $sound->audio_url,
            'duration' => $sound->duration,
            'uses_count' => $sound->uses_count,
        ];
    }

    public static function comment(Comment $comment, ?User $viewer = null): array
    {
        return [
            'id' => $comment->id,
            'body' => $comment->body,
            'likes_count' => $comment->likes_count,
            'created_at' => $comment->created_at?->toIso8601String(),
            'created_at_human' => $comment->created_at?->diffForHumans(),
            'user' => self::user($comment->user, $viewer),
            'parent' => $comment->parent && $comment->parent->relationLoaded('user')
                ? [
                    'id' => $comment->parent->id,
                    'username' => $comment->parent->user->username,
                ]
                : null,
            'is_liked' => (bool) ($comment->is_liked ?? ($viewer ? $comment->likes()->where('user_id', $viewer->id)->exists() : false)),
            'replies' => $comment->relationLoaded('replies')
                ? $comment->replies->map(fn (Comment $reply) => self::comment($reply, $viewer))->values()->all()
                : [],
        ];
    }

    public static function video(Video $video, ?User $viewer = null): array
    {
        return [
            'id' => $video->id,
            'slug' => $video->slug,
            'title' => $video->title,
            'description' => $video->description,
            'video_url' => $video->video_url,
            'thumbnail_url' => $video->thumbnail_url,
            'duration' => $video->duration,
            'width' => $video->width,
            'height' => $video->height,
            'orientation' => $video->orientation,
            'is_reel' => (bool) $video->is_reel,
            'visibility' => $video->visibility,
            'status' => $video->status,
            'published_at' => $video->published_at?->toIso8601String(),
            'views_count' => $video->views_count,
            'likes_count' => $video->likes_count,
            'comments_count' => $video->comments_count,
            'saves_count' => $video->saves_count,
            'shares_count' => $video->shares_count,
            'estimated_earnings' => $video->estimated_earnings,
            'creator' => $video->relationLoaded('user') ? self::user($video->user, $viewer) : null,
            'sound' => $video->relationLoaded('sound') ? self::sound($video->sound) : null,
            'comments' => $video->relationLoaded('comments')
                ? $video->comments->map(fn (Comment $comment) => self::comment($comment, $viewer))->values()->all()
                : [],
            'is_liked' => (bool) ($video->is_liked ?? ($viewer ? $video->likes()->where('user_id', $viewer->id)->exists() : false)),
            'is_saved' => (bool) ($video->is_saved ?? ($viewer ? $video->saves()->where('user_id', $viewer->id)->exists() : false)),
            'is_following_creator' => (bool) ($video->is_following_creator ?? ($viewer ? $viewer->following()->where('followed_id', $video->user_id)->exists() : false)),
        ];
    }
}

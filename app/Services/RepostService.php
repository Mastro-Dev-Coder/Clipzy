<?php

namespace App\Services;

use App\Models\User;
use App\Models\Video;
use Illuminate\Support\Collection;

class RepostService
{
    /**
     * Build the data shown in the repost chip overlaying the video (bottom-left).
     *
     * @return array{count:int, avatars:array<int,array{url:?string,initials:string,name:string}>, label:string}
     */
    public function overlay(Video $video, ?User $viewer): array
    {
        $reposts = $video->reposts ?? collect();
        $total = $reposts->count();

        if ($total === 0) {
            return ['count' => 0, 'avatars' => [], 'label' => ''];
        }

        $reposters = $reposts
            ->map(fn ($repost) => $repost->user)
            ->filter()
            ->values();

        $followedIds = $viewer ? $viewer->following()->pluck('users.id')->all() : [];
        $followerIds = $viewer ? $viewer->followers()->pluck('users.id')->all() : [];

        $priority = fn (User $user): int => in_array($user->id, $followedIds, true)
            ? 0
            : (in_array($user->id, $followerIds, true) ? 1 : 2);

        $sorted = $reposters->sortBy($priority)->values();

        $avatars = $sorted->take(4)->map(fn (User $user): array => [
            'url' => $user->avatar_url,
            'initials' => $user->initials(),
            'name' => $user->name ?: $user->username,
        ])->values()->all();

        $followedReposters = $reposters->filter(fn (User $user): bool => in_array($user->id, $followedIds, true))->values();

        if ($followedReposters->isNotEmpty()) {
            $names = $followedReposters->take(2)->map(fn (User $user): string => '@'.$user->username);
            $label = $names->implode(' e ');
            if ($followedReposters->count() > 2) {
                $label .= ' e altri '.($followedReposters->count() - 2);
            }
        } elseif ($total === 1) {
            $label = '@'.$reposters->first()->username;
        } else {
            $label = $total.' persone';
        }

        return [
            'count' => $total,
            'avatars' => $avatars,
            'label' => $label,
        ];
    }
}

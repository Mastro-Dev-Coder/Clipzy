<?php

namespace App\Livewire;

use App\Models\Repost;
use App\Models\RepostReply;
use App\Models\Video;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class VideoReposts extends Component
{
    public Video $video;

    public array $replyBody = [];

    public function mount(Video $video)
    {
        $this->video = $video;
    }

    public function render()
    {
        $viewer = Auth::user();
        $viewerId = $viewer?->id;

        $followedIds = $viewer ? $viewer->following()->pluck('users.id')->all() : [];
        $followerIds = $viewer ? $viewer->followers()->pluck('users.id')->all() : [];

        $reposts = $this->video->reposts()
            ->with(['user', 'likes', 'replies.user'])
            ->latest()
            ->get();

        $likedIds = \DB::table('repost_likes')
            ->whereIn('repost_id', $reposts->pluck('id'))
            ->when($viewerId, fn ($query) => $query->where('user_id', $viewerId))
            ->pluck('repost_id')
            ->all();

        $groups = ['friends' => [], 'following' => [], 'followers' => [], 'others' => []];

        foreach ($reposts as $repost) {
            $repost->setAttribute('is_liked', in_array($repost->id, $likedIds, true));

            $userId = $repost->user_id;
            $iFollow = in_array($userId, $followedIds, true);
            $followsMe = in_array($userId, $followerIds, true);

            $key = $iFollow && $followsMe
                ? 'friends'
                : ($iFollow ? 'following' : ($followsMe ? 'followers' : 'others'));

            $groups[$key][] = $repost;
        }

        return view('livewire.video-reposts', [
            'groups' => $groups,
        ]);
    }

    public function toggleLike(Repost $repost)
    {
        $user = Auth::user();

        if ($repost->likes()->where('user_id', $user->id)->exists()) {
            $repost->likes()->detach($user->id);
            $repost->decrement('likes_count');
        } else {
            $repost->likes()->attach($user->id);
            $repost->increment('likes_count');

            NotificationService::notify(
                $repost->user,
                $user,
                'repost_like',
                $repost->video,
                'notifications.repost_like|'.json_encode(['username' => $user->username], JSON_UNESCAPED_UNICODE)
            );
        }
    }

    public function addReply(Repost $repost)
    {
        $body = trim((string) ($this->replyBody[$repost->id] ?? ''));

        if ($body === '') {
            return;
        }

        $repost->replies()->create([
            'user_id' => Auth::id(),
            'body' => $body,
        ]);

        NotificationService::notify(
            $repost->user,
            Auth::user(),
            'repost_reply',
            $repost->video,
            'notifications.repost_reply|'.json_encode(['username' => Auth::user()->username], JSON_UNESCAPED_UNICODE)
        );

        unset($this->replyBody[$repost->id]);
    }

    public function deleteReply(RepostReply $reply)
    {
        abort_unless(Auth::id() === $reply->user_id, 403);

        $reply->delete();
    }

    #[On('repost-changed')]
    public function refresh(): void
    {
        // Il componente si ri-renderizza con lo stato più recente
        // dopo un toggle di ripubblicazione esterno.
    }
}

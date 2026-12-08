<?php

namespace App\Http\Controllers;

use App\Models\Repost;
use App\Models\Video;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class RepostController extends Controller
{
    public function toggle(Request $request, Video $video)
    {
        $repost = Repost::query()
            ->where('video_id', $video->id)
            ->where('user_id', $request->user()->id)
            ->first();

        if ($repost) {
            $repost->likes()->detach();
            $repost->replies()->delete();
            $repost->delete();
            $video->decrement('reposts_count');

            return $request->expectsJson()
                ? response()->json($this->payload($video, false))
                : back();
        }

        Repost::create([
            'video_id' => $video->id,
            'user_id' => $request->user()->id,
        ]);

        $video->increment('reposts_count');

        NotificationService::notify(
            $video->user,
            $request->user(),
            'repost',
            $video,
            'notifications.repost|'.json_encode(['username' => $request->user()->username], JSON_UNESCAPED_UNICODE)
        );

        return $request->expectsJson()
            ? response()->json($this->payload($video, true))
            : back();
    }

    private function payload(Video $video, bool $reposted): array
    {
        $fresh = $video->fresh();
        $overlay = app(\App\Services\RepostService::class)->overlay($fresh, auth()->user());

        return [
            'reposted' => $reposted,
            'count' => $overlay['count'],
            'overlay' => $overlay,
        ];
    }
}

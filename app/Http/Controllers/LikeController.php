<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\VideoLike;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Request $request, Video $video)
    {
        $like = VideoLike::query()
            ->where('video_id', $video->id)
            ->where('user_id', $request->user()->id)
            ->first();

        if ($like) {
            $like->delete();
            $video->decrement('likes_count');

            return $request->expectsJson()
                ? response()->json(['liked' => false, 'count' => $video->fresh()->likes_count])
                : back();
        }

        VideoLike::create([
            'video_id' => $video->id,
            'user_id' => $request->user()->id,
        ]);

        $video->increment('likes_count');

        NotificationService::notify(
            $video->user,
            $request->user(),
            'like',
            $video,
            'notifications.like|'.json_encode(['username' => $request->user()->username], JSON_UNESCAPED_UNICODE)
        );

        return $request->expectsJson()
            ? response()->json(['liked' => true, 'count' => $video->fresh()->likes_count])
            : back();
    }
}

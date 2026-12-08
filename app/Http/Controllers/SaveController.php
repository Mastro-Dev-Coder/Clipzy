<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\VideoSave;
use Illuminate\Http\Request;

class SaveController extends Controller
{
    public function toggle(Request $request, Video $video)
    {
        $save = VideoSave::query()
            ->where('video_id', $video->id)
            ->where('user_id', $request->user()->id)
            ->first();

        if ($save) {
            $save->delete();
            $video->decrement('saves_count');

            return $request->expectsJson()
                ? response()->json(['saved' => false, 'count' => $video->fresh()->saves_count])
                : back();
        }

        VideoSave::create([
            'video_id' => $video->id,
            'user_id' => $request->user()->id,
        ]);

        $video->increment('saves_count');

        return $request->expectsJson()
            ? response()->json(['saved' => true, 'count' => $video->fresh()->saves_count])
            : back();
    }
}

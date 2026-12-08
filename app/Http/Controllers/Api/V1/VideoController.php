<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Support\Api\MobileResource;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function show(Request $request, Video $video)
    {
        $video->load([
            'user',
            'sound',
            'comments' => fn ($query) => $query
                ->whereNull('parent_id')
                ->with(['user', 'parent.user', 'replies.user', 'replies.parent.user'])
                ->latest(),
        ]);

        return response()->json([
            'data' => MobileResource::video($video, $request->user()),
        ]);
    }

    public function comments(Request $request, Video $video)
    {
        $video->load([
            'comments' => fn ($query) => $query
                ->whereNull('parent_id')
                ->with(['user', 'parent.user', 'replies.user', 'replies.parent.user'])
                ->latest(),
        ]);

        return response()->json([
            'data' => $video->comments->map(fn ($comment) => MobileResource::comment($comment, $request->user()))->values()->all(),
        ]);
    }
}

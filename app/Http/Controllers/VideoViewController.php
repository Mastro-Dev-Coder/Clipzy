<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Services\CreatorEarningsService;
use Illuminate\Http\Request;

class VideoViewController extends Controller
{
    public function __construct(private readonly CreatorEarningsService $earningsService) {}

    public function store(Request $request, Video $video)
    {
        $key = 'video_viewed_'.$video->id;

        $shouldCount = ! $request->hasSession() || ! $request->session()->has($key);

        if ($shouldCount) {
            $video->increment('views_count');
            $this->earningsService->registerView($video->load('user'));

            if ($request->hasSession()) {
                $request->session()->put($key, true);
            }
        }

        return response()->json(['views_count' => $video->fresh()->views_count]);
    }
}

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Support\Api\MobileResource;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $trending = Video::query()
            ->with(['user', 'sound'])
            ->published()
            ->where('visibility', 'public')
            ->latest('published_at')
            ->limit(10)
            ->get();

        return response()->json([
            'data' => $trending->map(fn (Video $video) => MobileResource::video($video, $request->user()))->values()->all(),
        ]);
    }
}

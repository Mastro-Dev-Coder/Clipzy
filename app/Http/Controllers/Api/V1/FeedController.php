<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\FeedService;
use App\Support\Api\MobileResource;
use Illuminate\Http\Request;

class FeedController extends Controller
{
    public function __construct(private readonly FeedService $feedService) {}

    public function index(Request $request)
    {
        $videos = $this->feedService->paginated($request->user());

        return response()->json(
            MobileResource::paginated($videos, fn ($video) => MobileResource::video($video, $request->user()))
        );
    }
}

<?php

namespace App\Http\Controllers;

use App\Services\FeedService;
use Illuminate\Http\Request;

class FollowingController extends Controller
{
    public function __construct(private readonly FeedService $feedService) {}

    public function index(Request $request)
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        $videos = $this->feedService->paginated($request->user(), ['only_following' => true, 'random_recent' => true]);

        if ($request->expectsJson()) {
            return response()->json([
                'html' => view('videos.partials.feed-items', compact('videos'))->render(),
                'next_page' => $videos->nextPageUrl(),
            ]);
        }

        return view('feed.following', compact('videos'));
    }
}

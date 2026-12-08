<?php

namespace App\Http\Controllers;

use App\Services\FeedService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct(private readonly FeedService $feedService) {}

    public function index(Request $request)
    {
        $videos = $this->feedService->paginated($request->user(), ['random' => true]);

        if ($request->expectsJson()) {
            return response()->json([
                'html' => view('videos.partials.feed-items', compact('videos'))->render(),
                'next_page' => $videos->nextPageUrl(),
            ]);
        }

        return view('feed.index', [
            'videos' => $videos,
            'title' => 'Clipzy',
        ]);
    }
}

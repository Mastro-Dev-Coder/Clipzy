<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\Video;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::query()
            ->withCount('videos')
            ->orderByDesc('videos_count')
            ->paginate(60);

        return view('hashtags.index', compact('tags'));
    }

    public function show(Tag $tag)
    {
        $videos = Video::published()
            ->whereHas('tags', fn($q) => $q->where('tags.id', $tag->id))
            ->with(['user', 'tags'])
            ->latest('published_at')
            ->paginate(20);

        return view('hashtags.show', compact('tag', 'videos'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::query()->with('user')->latest()->paginate(25);

        return view('admin.videos.index', compact('videos'));
    }

    public function show(Video $video)
    {
        $video->load(['user', 'comments.user']);

        return view('admin.videos.show', compact('video'));
    }

    public function update(Request $request, Video $video)
    {
        $validated = $request->validate([
            'is_approved' => ['required', 'boolean'],
        ]);

        $video->update(['is_approved' => (bool) $validated['is_approved']]);

        return back()->with('success', __('messages.video_moderation_updated'));
    }
}

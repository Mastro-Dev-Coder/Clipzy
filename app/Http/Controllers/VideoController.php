<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateVideoRequest;
use App\Models\Sound;
use App\Models\Video;
use App\Services\VideoProcessingService;

class VideoController extends Controller
{
    public function __construct(private readonly VideoProcessingService $videoProcessingService) {}

    public function index()
    {
        $videos = Video::query()
            ->with(['user', 'sound'])
            ->published()
            ->where('visibility', 'public')
            ->latest('published_at')
            ->paginate(24);

        return view('videos.index', compact('videos'));
    }

    public function show(Video $video)
    {
        abort_unless($video->is_approved || auth()->id() === $video->user_id || auth()->user()?->is_admin, 404);
        abort_if($video->visibility === 'private' && auth()->id() !== $video->user_id && ! auth()->user()?->is_admin, 403);

        $viewer = auth()->user();
        $video->load([
            'user.followers',
            'sound',
            'reposts.user',
            'comments' => fn ($query) => $query
                ->whereNull('parent_id')
                ->with(['user', 'parent.user', 'replies.user', 'replies.parent.user'])
                ->latest(),
        ]);
        $video->setAttribute('is_liked', $viewer ? $video->likes()->where('user_id', $viewer->id)->exists() : false);
        $video->setAttribute('is_saved', $viewer ? $video->saves()->where('user_id', $viewer->id)->exists() : false);
        $video->setAttribute('is_reposted', $viewer ? $video->reposts()->where('user_id', $viewer->id)->exists() : false);
        $video->setAttribute('is_following_creator', $viewer ? $viewer->following()->where('followed_id', $video->user_id)->exists() : false);
        $video->setAttribute('repost_overlay', app(\App\Services\RepostService::class)->overlay($video, $viewer));
        $video->comments->each(function ($comment) use ($viewer): void {
            $comment->setAttribute('is_liked', $viewer ? $comment->likes()->where('user_id', $viewer->id)->exists() : false);
            $comment->replies->each(function ($reply) use ($viewer): void {
                $reply->setAttribute('is_liked', $viewer ? $reply->likes()->where('user_id', $viewer->id)->exists() : false);
            });
        });

        $prevVideo = null;
        $nextVideo = null;

        if ($video->published_at) {
            $prevVideo = Video::query()
                ->select('slug')
                ->where('published_at', '<', $video->published_at)
                ->where('visibility', 'public')
                ->where('is_approved', true)
                ->orderByDesc('published_at')
                ->first();

            $nextVideo = Video::query()
                ->select('slug')
                ->where('published_at', '>', $video->published_at)
                ->where('visibility', 'public')
                ->where('is_approved', true)
                ->orderBy('published_at')
                ->first();
        }

        return view('videos.show', compact('video', 'prevVideo', 'nextVideo'));
    }

    public function edit(Video $video)
    {
        $this->authorize('update', $video);

        return view('videos.edit', [
            'video' => $video,
            'sounds' => Sound::query()->orderByDesc('uses_count')->limit(30)->get(),
        ]);
    }

    public function update(UpdateVideoRequest $request, Video $video)
    {
        $this->authorize('update', $video);

        $video->update([
            'title' => $request->title,
            'description' => $request->description,
            'visibility' => $request->visibility,
            'sound_id' => $this->videoProcessingService->createOrAttachSound(
                $video->load('user'),
                $request->integer('sound_id') ?: null,
                $request->string('sound_title')->toString(),
            ),
            'monetization_enabled' => $request->boolean('monetization_enabled') && $request->user()->monetization_enabled,
        ]);

        return redirect()->route('videos.show', $video)->with('success', __('messages.video_updated'));
    }

    public function destroy(Video $video)
    {
        $this->authorize('delete', $video);
        $owner = $video->user;
        $video->delete();

        return redirect()->route('profile.show', $owner)->with('success', __('messages.video_deleted'));
    }
}

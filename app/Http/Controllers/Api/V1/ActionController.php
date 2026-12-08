<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\CommentController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\SaveController;
use App\Http\Controllers\ShareController;
use App\Http\Controllers\VideoViewController;
use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use App\Models\User;
use App\Models\Video;
use App\Support\Api\MobileResource;
use Illuminate\Http\Request;

class ActionController extends Controller
{
    public function like(Request $request, Video $video, LikeController $controller)
    {
        $request->headers->set('Accept', 'application/json');

        return $controller->toggle($request, $video);
    }

    public function save(Request $request, Video $video, SaveController $controller)
    {
        $request->headers->set('Accept', 'application/json');

        return $controller->toggle($request, $video);
    }

    public function comment(StoreCommentRequest $request, Video $video, CommentController $controller)
    {
        $request->headers->set('Accept', 'application/json');
        $response = $controller->store($request, $video);
        $payload = $response->getData(true);

        $comment = Comment::query()
            ->where('video_id', $video->id)
            ->latest('id')
            ->with(['user', 'parent.user', 'replies.user'])
            ->first();

        return response()->json([
            'ok' => true,
            'count' => $video->fresh()->comments_count,
            'comment' => $comment ? MobileResource::comment($comment, $request->user()) : null,
            'html' => $payload['html'] ?? null,
        ]);
    }

    public function follow(Request $request, User $user, FollowController $controller)
    {
        $request->headers->set('Accept', 'application/json');

        return $controller->toggle($request, $user);
    }

    public function share(Request $request, Video $video, ShareController $controller)
    {
        $request->headers->set('Accept', 'application/json');

        return $controller->store($request, $video);
    }

    public function view(Request $request, Video $video, VideoViewController $controller)
    {
        $request->headers->set('Accept', 'application/json');

        return $controller->store($request, $video);
    }

    public function likeComment(Request $request, Comment $comment, CommentController $controller)
    {
        $request->headers->set('Accept', 'application/json');

        return $controller->toggleLike($request, $comment);
    }
}

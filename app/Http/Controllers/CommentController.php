<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use App\Models\Video;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, Video $video)
    {
        $parentComment = null;

        if ($request->filled('parent_id')) {
            $parentComment = Comment::query()
                ->whereKey($request->integer('parent_id'))
                ->where('video_id', $video->id)
                ->firstOrFail();
        }

        $comment = Comment::create([
            'video_id' => $video->id,
            'user_id' => auth()->id(),
            'parent_id' => $parentComment?->id,
            'body' => $request->body ?? ($request->type !== 'text' ? '' : null),
            'type' => $request->input('type', 'text'),
            'gif_url' => $request->gif_url,
            'gif_width' => $request->gif_width,
        ]);

        $video->increment('comments_count');

        NotificationService::notify(
            $video->user,
            auth()->user(),
            'comment',
            $video,
            $comment->body
                ? 'notifications.comment_text|'.json_encode(['username' => $comment->user->username, 'text' => mb_substr($comment->body, 0, 60)], JSON_UNESCAPED_UNICODE)
                : 'notifications.comment|'.json_encode(['username' => $comment->user->username], JSON_UNESCAPED_UNICODE)
        );

        if ($parentComment) {
            NotificationService::notify(
                $parentComment->user,
                auth()->user(),
                'comment_reply',
                $video,
                'notifications.comment_reply|'.json_encode(['username' => $comment->user->username], JSON_UNESCAPED_UNICODE)
            );
        }

        $comment->load(['user', 'replies.user']);
        $comment->setAttribute('is_liked', false);

        if ($request->expectsJson()) {
            return response()->json([
                'count' => $video->fresh()->comments_count,
                'html' => view('videos.partials.comment-row', compact('comment'))->render(),
                'is_reply' => $parentComment !== null,
            ]);
        }

        return back()->with('success', __('messages.comment_posted'));
    }

    public function toggleLike(Request $request, Comment $comment)
    {
        $liked = $comment->likes()->where('user_id', $request->user()->id)->exists();

        if ($liked) {
            $comment->likes()->detach($request->user()->id);
            $comment->decrement('likes_count');
        } else {
            $comment->likes()->attach($request->user()->id);
            $comment->increment('likes_count');
        }

        return response()->json([
            'liked' => ! $liked,
            'count' => $comment->fresh()->likes_count,
        ]);
    }

    public function destroy(Comment $comment)
    {

        $totalDeleted = 1 + $comment->replies()->count();
        $comment->video->decrement('comments_count', $totalDeleted);
        $comment->delete();

        return back()->with('success', __('messages.comment_deleted'));
    }
}

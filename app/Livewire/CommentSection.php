<?php

namespace App\Livewire;

use App\Models\Comment;
use App\Models\Video;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CommentSection extends Component
{
    public Video $video;
    public int $commentCount = 0;

    public string $newCommentBody = '';
    public string $newCommentType = 'text';
    public ?string $newCommentGifUrl = null;
    public ?string $newCommentGifWidth = null;

    public ?int $replyToId = null;
    public string $replyBody = '';
    public string $replyType = 'text';
    public ?string $replyGifUrl = null;
    public ?string $replyGifWidth = null;

    public ?int $editingId = null;
    public string $editBody = '';
    public string $editType = 'text';
    public ?string $editGifUrl = null;
    public ?string $editGifWidth = null;

    /** Thread di risposte attualmente aperti. */
    public array $expandedReplies = [];

    /** True mentre l'utente sta scrivendo: evita re-render che disturbano la composizione. */
    public bool $composing = false;

    public bool $showGifPicker = false;

    protected $listeners = [
        'submitComment' => 'addComment',
    ];

    public function mount(Video $video)
    {
        $this->video = $video;
        $this->commentCount = $video->comments_count ?? 0;
    }

    /**
     * Tick del polling: aggiorna la lista (quasi real-time) solo quando
     * l'utente non sta scrivendo e non ha una GIF/sticker in sospeso,
     * altrimenti un render interleave cancellerebbe la selezione.
     */
    public function syncTick(): void
    {
        if ($this->composing
            || $this->editingId !== null
            || ($this->replyToId !== null && ($this->replyGifUrl !== null && $this->replyGifUrl !== '' || trim($this->replyBody) !== ''))
            || ($this->newCommentGifUrl !== null && $this->newCommentGifUrl !== '')
            || trim($this->newCommentBody) !== '') {
            $this->skipRender = true;
        }
    }

    public function toggleReplies($commentId): void
    {
        $commentId = (int) $commentId;

        $this->expandedReplies = in_array($commentId, $this->expandedReplies)
            ? array_values(array_diff($this->expandedReplies, [$commentId]))
            : array_values(array_merge($this->expandedReplies, [$commentId]));
    }

    private function expandReplies($commentId): void
    {
        $commentId = (int) $commentId;

        if (!in_array($commentId, $this->expandedReplies)) {
            $this->expandedReplies[] = $commentId;
        }
    }

    public function addComment()
    {
        $this->validate([
            'newCommentBody' => 'required_without:newCommentGifUrl|string|max:1000',
        ]);

        $body = $this->newCommentBody ?: ($this->newCommentType !== 'text' ? '' : null);

        Comment::create([
            'video_id' => $this->video->id,
            'user_id' => Auth::id(),
            'body' => $body,
            'type' => $this->newCommentType,
            'gif_url' => $this->newCommentGifUrl,
            'gif_width' => $this->newCommentGifWidth,
        ]);

        $this->video->increment('comments_count');
        $this->commentCount = $this->video->fresh()->comments_count;

        $this->resetNewComment();
        $this->dispatch('commentAdded');
        $this->dispatch('commentsMutated');
        $this->dispatch('comment-added');
    }

    public function addGifComment($gifUrl, $gifWidth = null)
    {
        Comment::create([
            'video_id' => $this->video->id,
            'user_id' => Auth::id(),
            'body' => '',
            'type' => 'gif',
            'gif_url' => $gifUrl,
            'gif_width' => $gifWidth,
        ]);

        $this->video->increment('comments_count');
        $this->commentCount = $this->video->fresh()->comments_count;

        $this->resetNewComment();
        $this->dispatch('commentAdded');
        $this->dispatch('commentsMutated');
    }

    public function addReply($parentId)
    {
        $this->validate([
            'replyBody' => 'required_without:replyGifUrl|string|max:1000',
        ]);

        $parent = Comment::query()
            ->where('video_id', $this->video->id)
            ->whereNull('parent_id')
            ->findOrFail($parentId);

        $body = $this->replyBody ?: ($this->replyType !== 'text' ? '' : null);

        Comment::create([
            'video_id' => $this->video->id,
            'user_id' => Auth::id(),
            'parent_id' => $parent->id,
            'body' => $body,
            'type' => $this->replyType,
            'gif_url' => $this->replyGifUrl,
            'gif_width' => $this->replyGifWidth,
        ]);

        $this->video->increment('comments_count');
        $this->commentCount = $this->video->fresh()->comments_count;

        $this->resetReply();
        $this->expandReplies($parent->id);
        $this->dispatch('commentsMutated');
        $this->dispatch('reply-posted', parent: $parent->id);
    }

    private function resetReply(): void
    {
        $this->replyToId = null;
        $this->replyBody = '';
        $this->replyType = 'text';
        $this->replyGifUrl = null;
        $this->replyGifWidth = null;
    }

    public function startReply($commentId)
    {
        $this->replyToId = (int) $commentId;
        $this->resetReplyState();
        $this->expandReplies($commentId);
        $this->dispatch('reply-opened', id: (int) $commentId);
    }

    private function resetReplyState(): void
    {
        $this->replyBody = '';
        $this->replyType = 'text';
        $this->replyGifUrl = null;
        $this->replyGifWidth = null;
    }

    public function cancelReply()
    {
        $this->resetReply();
    }

    public function startEdit($commentId)
    {
        $comment = Comment::findOrFail($commentId);
        if ($comment->user_id !== Auth::id()) return;
        $this->editingId = $commentId;
        $this->editBody = $comment->body;
        $this->editType = $comment->type ?? 'text';
        $this->editGifUrl = $comment->gif_url;
        $this->editGifWidth = $comment->gif_width;
    }

    public function cancelEdit()
    {
        $this->editingId = null;
        $this->editBody = '';
        $this->editType = 'text';
        $this->editGifUrl = null;
        $this->editGifWidth = null;
    }

    public function updateComment($commentId)
    {
        $comment = Comment::findOrFail($commentId);
        if ($comment->user_id !== Auth::id()) return;

        $this->validate(['editBody' => 'required_without:editGifUrl|string|max:1000']);

        $body = $this->editBody ?: ($this->editType !== 'text' ? '' : null);

        $comment->update([
            'body' => $body,
            'type' => $this->editType,
            'gif_url' => $this->editGifUrl,
            'gif_width' => $this->editGifWidth,
        ]);

        $this->cancelEdit();
        $this->dispatch('commentsMutated');
    }

    public function deleteComment($commentId)
    {
        $comment = Comment::with('replies')->findOrFail($commentId);
        if ($comment->user_id !== Auth::id()) return;

        $replyCount = $comment->replies->count();

        $comment->replies()->delete();
        $comment->delete();

        $totalDeleted = 1 + $replyCount;
        $video = $comment->video;
        $video->decrement('comments_count', min($totalDeleted, $video->comments_count));

        $this->commentCount = $video->fresh()->comments_count;
        $this->dispatch('commentsMutated');
    }

    public function toggleLike($commentId)
    {
        $comment = Comment::findOrFail($commentId);
        $user = Auth::user();
        $liked = $comment->likes()->where('user_id', $user->id)->exists();

        if ($liked) {
            $comment->likes()->detach($user->id);
            $comment->decrement('likes_count');
        } else {
            $comment->likes()->attach($user->id);
            $comment->increment('likes_count');
        }
        $this->dispatch('commentsMutated');
    }

    private function resetNewComment()
    {
        $this->newCommentBody = '';
        $this->newCommentType = 'text';
        $this->newCommentGifUrl = null;
        $this->newCommentGifWidth = null;
    }

    public function render()
    {
        $userId = Auth::id();

        $comments = Comment::query()
            ->where('video_id', $this->video->id)
            ->whereNull('parent_id')
            ->with(['user', 'replies.user', 'video.user'])
            ->latest()
            ->take(15)
            ->get();

        $commentIds = $comments->pluck('id')->merge($comments->flatMap(fn($c) => $c->replies->pluck('id')))->unique();

        $likedByUser = \DB::table('comment_likes')
            ->whereIn('comment_id', $commentIds)
            ->where('user_id', $userId)
            ->pluck('comment_id')
            ->toArray();

        $authorId = $this->video->user_id;
        $likedByAuthor = \DB::table('comment_likes')
            ->whereIn('comment_id', $commentIds)
            ->where('user_id', $authorId)
            ->pluck('comment_id')
            ->toArray();

        $comments->each(function ($comment) use ($likedByUser, $likedByAuthor) {
            $comment->setAttribute('is_liked', in_array($comment->id, $likedByUser));
            $comment->setAttribute('author_liked', in_array($comment->id, $likedByAuthor));
            $comment->replies->each(function ($reply) use ($likedByUser, $likedByAuthor) {
                $reply->setAttribute('is_liked', in_array($reply->id, $likedByUser));
                $reply->setAttribute('author_liked', in_array($reply->id, $likedByAuthor));
            });
        });

        return view('livewire.comment-section', [
            'comments' => $comments,
        ]);
    }
}

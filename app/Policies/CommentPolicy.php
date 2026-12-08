<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    public function delete(User $user, Comment $comment): bool
    {
        return $user->is_admin
            || $comment->user_id === $user->id
            || $comment->video->user_id === $user->id;
    }
}

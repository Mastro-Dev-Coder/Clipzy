<?php

namespace App\Listeners;

use App\Models\Notification;
use App\Models\User;

class CreateNotificationOnComment
{
    public function handle($event)
    {
        $comment = $event->comment ?? $event->model;
        $user = $event->user ?? auth()->user();

        if ($comment->video->user_id === $user->id) {
            return; // Don't notify self
        }

        $recipient = User::find($comment->video->user_id);

        if (! $recipient?->wantsNotification('comment')) {
            return;
        }

        Notification::create([
            'user_id' => $comment->video->user_id,
            'actor_id' => $user->id,
            'type' => 'comment',
            'notifiable_type' => 'App\Models\Comment',
            'notifiable_id' => $comment->id,
            'message' => "{$user->username} ha commentato il tuo video",
        ]);
    }
}

<?php

namespace App\Listeners;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CreateNotificationOnVideoLike
{
    public function handle($event)
    {
        $video = $event->video ?? $event->model;
        $user = $event->user ?? auth()->user();

        if ($video->user_id === $user->id) {
            return; // Don't notify self
        }

        $recipient = User::find($video->user_id);

        if (! $recipient?->wantsNotification('like')) {
            return;
        }

        Notification::create([
            'user_id' => $video->user_id,
            'actor_id' => $user->id,
            'type' => 'like',
            'notifiable_type' => 'App\Models\Video',
            'notifiable_id' => $video->id,
            'message' => "{$user->username} ha messo like al tuo video",
        ]);
    }
}

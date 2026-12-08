<?php

namespace App\Listeners;

use App\Models\Notification;
use App\Models\User;

class CreateNotificationOnFollow
{
    public function handle($event)
    {
        $followedUser = $event->model;
        $follower = auth()->user();

        if (! $followedUser->wantsNotification('follow')) {
            return;
        }

        Notification::create([
            'user_id' => $followedUser->id,
            'actor_id' => $follower->id,
            'type' => 'follow',
            'notifiable_type' => 'App\Models\User',
            'notifiable_id' => $followedUser->id,
            'message' => "{$follower->username} ha iniziato a seguirti",
        ]);
    }
}

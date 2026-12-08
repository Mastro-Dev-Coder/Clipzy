<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class NotificationService
{
    public static function notify(
        ?User $recipient,
        ?User $actor,
        string $type,
        ?Model $notifiable,
        string $message
    ): void {
        if (! $recipient || ! $actor || $recipient->id === $actor->id) {
            return;
        }

        if (! $recipient->wantsNotification($type)) {
            return;
        }

        Notification::create([
            'user_id' => $recipient->id,
            'actor_id' => $actor->id,
            'type' => $type,
            'notifiable_type' => $notifiable ? $notifiable->getMorphClass() : null,
            'notifiable_id' => $notifiable?->getKey(),
            'message' => $message,
            'is_read' => false,
        ]);
    }
}

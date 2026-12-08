<?php

namespace App\Support;

class NotificationIcons
{
    public static function config(string $type): array
    {
        return match ($type) {
            'follow' => ['icon' => 'user-plus', 'bg' => '#1877F2'],
            'like', 'repost_like' => ['icon' => 'heart', 'bg' => '#F23F5C'],
            'comment' => ['icon' => 'chat-round-dots', 'bg' => '#22C55E'],
            'comment_reply', 'repost_reply' => ['icon' => 'chat-round-dots', 'bg' => '#14B8A6'],
            'message' => ['icon' => 'chat-round', 'bg' => '#8B5CF6'],
            'repost' => ['icon' => 'repeat', 'bg' => '#F59E0B'],
            default => ['icon' => 'bell', 'bg' => '#71717A'],
        };
    }
}

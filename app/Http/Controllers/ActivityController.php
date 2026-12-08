<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Video;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $allowed = ['follow', 'like', 'comment', 'message', 'repost'];
        $type = $request->query('type', 'all');
        $type = in_array($type, $allowed) ? $type : 'all';

        $query = $user->notifications()->with(['actor', 'notifiable'])->latest();

        if ($type !== 'all') {
            $query->whereIn('type', match ($type) {
                'comment' => ['comment', 'comment_reply'],
                'repost' => ['repost', 'repost_like', 'repost_reply'],
                default => [$type],
            });
        }

        $notifications = $query->paginate(20)->withQueryString();

        $counts = [
            'all' => $user->notifications()->count(),
            'follow' => $user->notifications()->where('type', 'follow')->count(),
            'like' => $user->notifications()->where('type', 'like')->count(),
            'comment' => $user->notifications()->whereIn('type', ['comment', 'comment_reply'])->count(),
            'message' => $user->notifications()->where('type', 'message')->count(),
            'repost' => $user->notifications()->whereIn('type', ['repost', 'repost_like', 'repost_reply'])->count(),
        ];

        return view('activity.index', [
            'notifications' => $notifications,
            'type' => $type,
            'counts' => $counts,
            'unreadCount' => $user->notifications()->where('is_read', false)->count(),
        ]);
    }

    public function markAllRead(Request $request)
    {
        $request->user()->notifications()
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return back();
    }

    public static function urlFor(Notification $notification): string
    {
        $notifiable = $notification->notifiable;

        try {
            return match ($notification->type) {
                'follow' => $notification->actor
                    ? route('profile.show', $notification->actor)
                    : '#',
                'message' => $notification->actor
                    ? route('messages.show', $notification->actor)
                    : '#',
                'like', 'comment', 'comment_reply', 'repost', 'repost_like', 'repost_reply' => $notifiable instanceof Video
                    ? route('videos.show', $notifiable)
                    : '#',
                default => '#',
            };
        } catch (\Throwable) {
            return '#';
        }
    }
}

<?php

namespace App\Livewire\Actions;

use App\Models\Notification;
use App\Models\Video;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class NotificationBell extends Component
{
    public $notifications = [];
    public $unreadCount = 0;
    public bool $open = false;

    public function mount()
    {
        $this->loadNotifications();
    }

    public function loadNotifications()
    {
        $authUser = Auth::user();

        if (! $authUser) {
            $this->notifications = [];
            $this->unreadCount = 0;

            return;
        }

        $items = $authUser->notifications()
            ->with(['actor'])
            ->latest()
            ->limit(12)
            ->get();

        $this->notifications = $items
            ->map(fn (Notification $notification): array => [
                'id' => $notification->id,
                'type' => $notification->type,
                'message' => $notification->displayMessage(),
                'is_read' => $notification->is_read,
                'human_time' => $notification->created_at
                    ? $notification->created_at->diffForHumans()
                    : '',
                'actor' => [
                    'id' => $notification->actor?->id,
                    'username' => $notification->actor?->username ?? __('notifications.system'),
                    'avatar_url' => $notification->actor?->avatar_url,
                    'initials' => $notification->actor?->initials() ?? 'S',
                ],
                'url' => $this->urlFor($notification),
            ])
            ->all();

        $this->unreadCount = $authUser->notifications()
            ->where('is_read', false)
            ->count();
    }

    public function toggle()
    {
        $this->open = ! $this->open;

        if ($this->open) {
            $this->loadNotifications();
        }
    }

    public function close()
    {
        $this->open = false;
    }

    public function markAsRead($notificationId)
    {
        $notification = Notification::findOrFail($notificationId);

        if ($notification->user_id === Auth::id()) {
            $notification->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

            $this->loadNotifications();
        }
    }

    public function markAllAsRead()
    {
        Auth::user()->notifications()
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        $this->loadNotifications();
    }

    public function openNotification($notificationId)
    {
        $notification = Notification::whereKey($notificationId)
            ->where('user_id', Auth::id())
            ->first();

        if ($notification && ! $notification->is_read) {
            $notification->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        $url = $notification ? $this->urlFor($notification) : '#';

        $this->close();

        return redirect()->to($url !== '#' ? $url : route('feed.index'));
    }

    private function urlFor(Notification $notification): string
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

    public function render()
    {
        return view('livewire.actions.notification-bell');
    }
}

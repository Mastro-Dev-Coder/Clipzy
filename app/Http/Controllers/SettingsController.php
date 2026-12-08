<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        return view('settings.index');
    }

    public function notifications()
    {
        $user = auth()->user();

        return view('settings.notifications', [
            'prefs' => array_merge(
                User::defaultNotificationPreferences(),
                $user->preferences['notifications'] ?? [],
            ),
        ]);
    }

    public function updateNotifications(Request $request)
    {
        $prefs = [];

        foreach (array_keys(User::defaultNotificationPreferences()) as $type) {
            $prefs[$type] = $request->boolean('notifications_'.$type);
        }

        $user = $request->user();
        $user->preferences = array_merge($user->preferences ?? [], ['notifications' => $prefs]);
        $user->save();

        return redirect()->route('settings.notifications')->with('success', __('messages.notifications_updated'));
    }

    public function content()
    {
        $user = auth()->user();

        return view('settings.content', [
            'likedVideosPublic' => (bool) $user->liked_videos_public,
            'allowMessages' => (bool) ($user->preferences['content']['allow_messages'] ?? true),
        ]);
    }

    public function updateContent(Request $request)
    {
        $user = $request->user();
        $user->liked_videos_public = $request->boolean('liked_videos_public');
        $user->preferences = array_merge($user->preferences ?? [], [
            'content' => [
                'allow_messages' => $request->boolean('allow_messages'),
            ],
        ]);
        $user->save();

        return redirect()->route('settings.content')->with('success', __('messages.content_prefs_updated'));
    }

    public function account()
    {
        return view('settings.account');
    }
}

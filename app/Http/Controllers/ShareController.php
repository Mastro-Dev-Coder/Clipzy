<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;

class ShareController extends Controller
{
    public function store(Request $request, Video $video)
    {
        $video->increment('shares_count');

        return $request->expectsJson()
            ? response()->json(['shared' => true, 'count' => $video->fresh()->shares_count])
            : back();
    }

    public function recipients(Request $request)
    {
        $viewer = $request->user();

        $ids = collect()
            ->merge($viewer->following()->pluck('users.id'))
            ->merge($viewer->followers()->pluck('users.id'))
            ->merge(
                Message::query()
                    ->where(fn ($q) => $q->where('sender_id', $viewer->id)->orWhere('recipient_id', $viewer->id))
                    ->get()
                    ->flatMap(fn (Message $message) => [$message->sender_id, $message->recipient_id])
            )
            ->unique()
            ->reject(fn ($id) => (int) $id === (int) $viewer->id)
            ->values();

        $users = User::query()
            ->whereIn('id', $ids)
            ->orderBy('name')
            ->orderBy('username')
            ->get();

        return response()->json([
            'users' => $users->map(fn (User $user) => [
                'id' => $user->id,
                'username' => $user->username,
                'name' => $user->name ?: $user->username,
                'avatar_url' => $user->avatar_url,
                'initials' => $user->initials(),
            ])->values(),
        ]);
    }
}

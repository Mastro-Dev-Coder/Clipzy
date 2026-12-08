<?php

namespace App\Http\Controllers;

use App\Models\Follow;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function toggle(Request $request, User $user)
    {
        abort_if($request->user()->is($user), 422, 'You cannot follow yourself.');

        $follow = Follow::query()
            ->where('follower_id', $request->user()->id)
            ->where('followed_id', $user->id)
            ->first();

        if ($follow) {
            $follow->delete();

            return $request->expectsJson()
                ? response()->json(['following' => false, 'count' => $user->followers()->count()])
                : back();
        }

        Follow::create([
            'follower_id' => $request->user()->id,
            'followed_id' => $user->id,
        ]);

        NotificationService::notify(
            $user,
            $request->user(),
            'follow',
            $user,
            'notifications.follow|'.json_encode(['username' => $request->user()->username], JSON_UNESCAPED_UNICODE)
        );

        return $request->expectsJson()
            ? response()->json(['following' => true, 'count' => $user->followers()->count()])
            : back();
    }
}

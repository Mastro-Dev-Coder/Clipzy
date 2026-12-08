<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Api\MobileResource;
use Illuminate\Http\Request;

class CreatorController extends Controller
{
    public function index(Request $request)
    {
        $creators = User::query()
            ->withCount(['followers', 'following', 'videos'])
            ->whereIn('role', ['creator', 'admin'])
            ->paginate(15);

        return response()->json(
            MobileResource::paginated(
                $creators,
                fn (User $user) => MobileResource::user($user, $request->user())
            )
        );
    }

    public function show(Request $request, User $user)
    {
        $user->loadCount(['followers', 'following', 'videos']);
        $videos = $user->videos()->with(['user', 'sound'])->published()->paginate(12);

        return response()->json([
            'data' => MobileResource::user($user, $request->user()),
            'videos' => MobileResource::paginated(
                $videos,
                fn ($video) => MobileResource::video($video, $request->user())
            ),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Sound;
use App\Models\User;
use App\Models\Video;
use App\Support\Api\MobileResource;
use App\Support\SoundTable;
use Illuminate\Http\Request;

class ExploreController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();

        return response()->json([
            'videos' => Video::query()->with(['user', 'sound'])->published()->where('visibility', 'public')
                ->when($q, fn ($query) => $query->where('title', 'like', '%'.$q.'%'))
                ->limit(12)->get()->map(fn (Video $video) => MobileResource::video($video, $request->user()))->values()->all(),
            'creators' => User::query()->withCount(['followers', 'following', 'videos'])
                ->when($q, fn ($query) => $query->where('username', 'like', '%'.$q.'%'))
                ->limit(12)->get()->map(fn (User $user) => MobileResource::user($user, $request->user()))->values()->all(),
            'sounds' => SoundTable::exists()
                ? Sound::query()
                    ->when($q, fn ($query) => $query->where('title', 'like', '%'.$q.'%'))
                    ->limit(12)->get()->map(fn (Sound $sound) => MobileResource::sound($sound))->values()->all()
                : [],
        ]);
    }
}

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Sound;
use App\Support\Api\MobileResource;
use App\Support\SoundTable;
use Illuminate\Http\Request;

class SoundController extends Controller
{
    public function index()
    {
        abort_unless(SoundTable::exists(), 404);

        $sounds = Sound::query()->orderByDesc('uses_count')->paginate(20);

        return response()->json(
            MobileResource::paginated($sounds, fn (Sound $sound) => MobileResource::sound($sound))
        );
    }

    public function show(Request $request, Sound $sound)
    {
        abort_unless(SoundTable::exists(), 404);

        $videos = $sound->videos()->with(['user', 'sound'])->published()->paginate(20);

        return response()->json([
            'data' => MobileResource::sound($sound),
            'videos' => MobileResource::paginated(
                $videos,
                fn ($video) => MobileResource::video($video, $request->user())
            ),
        ]);
    }
}

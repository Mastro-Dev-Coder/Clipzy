<?php

namespace App\Http\Controllers;

use App\Models\Sound;
use App\Support\SoundTable;
use Illuminate\Http\Request;

class SoundController extends Controller
{
    public function index()
    {
        abort_unless(SoundTable::exists(), 404);

        $sounds = Sound::query()->orderByDesc('uses_count')->paginate(24);

        return view('sounds.index', compact('sounds'));
    }

    public function show(Request $request, Sound $sound)
    {
        abort_unless(SoundTable::exists(), 404);

        $videos = $sound->videos()->with('user')->published()->paginate(12);
        $isSaved = $request->user()?->savedSounds()->where('sound_id', $sound->id)->exists() ?? false;

        $creatorUser = null;
        if ($sound->creator_name) {
            $creatorUser = \App\Models\User::where('username', $sound->creator_name)->first(['id', 'username', 'name', 'avatar_path']);
        }

        return view('sounds.show', compact('sound', 'videos', 'isSaved', 'creatorUser'));
    }

    public function toggleSave(Request $request, Sound $sound)
    {
        abort_unless(SoundTable::exists(), 404);

        $user = $request->user();
        if (! $user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $saved = $user->savedSounds()->toggle($sound->id);

        return response()->json([
            'saved' => count($saved['attached']) > 0,
        ]);
    }

    public function search(Request $request)
    {
        abort_unless(SoundTable::exists(), 404);

        $q = trim((string) $request->get('q'));

        $sounds = Sound::query()
            ->when($q !== '', fn ($query) => $query->where('title', 'like', "%{$q}%"))
            ->orderByDesc('uses_count')
            ->limit(20)
            ->get(['id', 'title', 'creator_name', 'uses_count', 'audio_path', 'slug']);

        return response()->json([
            'data' => $sounds->map(fn (Sound $sound) => [
                'id' => $sound->id,
                'title' => $sound->title,
                'creator_name' => $sound->creator_name ?: 'Original creator',
                'uses_count' => $sound->uses_count ?? 0,
                'audio_url' => $sound->audio_url,
                'slug' => $sound->slug,
            ]),
        ]);
    }
}

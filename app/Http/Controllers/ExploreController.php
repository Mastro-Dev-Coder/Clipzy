<?php

namespace App\Http\Controllers;

use App\Models\Live;
use App\Models\Sound;
use App\Models\User;
use App\Models\Video;
use App\Support\SoundTable;
use Illuminate\Http\Request;

class ExploreController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $tab = $request->get('tab', 'trending');

        $videos = Video::query()
            ->with('user')
            ->published()
            ->where('visibility', 'public')
            ->when($q, function ($query) use ($q) {
                $query->where(function ($search) use ($q) {
                    $search->where('title', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%");
                });
            })
            ->when($tab === 'recent', fn ($query) => $query->latest('published_at'))
            ->when($tab === 'horizontal', fn ($query) => $query->where('orientation', 'horizontal'))
            ->when($tab === 'reels', fn ($query) => $query->where('is_reel', true))
            ->when($tab === 'trending', fn ($query) => $query->orderByDesc('views_count')->orderByDesc('likes_count'))
            ->paginate(18);

        $users = User::query()
            ->when($q, function ($query) use ($q) {
                $query->where(function ($search) use ($q) {
                    $search->where('name', 'like', "%{$q}%")
                        ->orWhere('username', 'like', "%{$q}%");
                });
            })
            ->limit(12)
            ->get();

        $liveNow = Live::query()
            ->live()
            ->with('user')
            ->latest('started_at')
            ->limit(5)
            ->get();

        $sounds = SoundTable::exists()
            ? Sound::query()
                ->when($q, fn ($query) => $query->where('title', 'like', "%{$q}%"))
                ->when($tab === 'sounds', fn ($query) => $query->orderByDesc('uses_count'))
                ->limit(12)
                ->get()
            : collect();

        return view('explore.index', compact('videos', 'users', 'sounds', 'liveNow', 'q', 'tab'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;

class PreferenceController extends Controller
{
    public function hide(Request $request, Video $video)
    {
        $user = $request->user();
        $user->hiddenVideos()->syncWithoutDetaching([$video->id]);

        return $request->expectsJson()
            ? response()->json(['hidden' => true])
            : back();
    }

    public function hideByType(Request $request, Video $video)
    {
        $user = $request->user();

        $relatedIds = $this->relatedVideoIds($video);

        if ($relatedIds->isEmpty()) {
            $relatedIds->push($video->id);
        }

        $user->hiddenVideos()->syncWithoutDetaching($relatedIds->all());

        return $request->expectsJson()
            ? response()->json(['hidden' => true, 'count' => $relatedIds->count()])
            : back();
    }

    private function relatedVideoIds(Video $video): \Illuminate\Support\Collection
    {
        $query = Video::query()->published()->whereKeyNot($video->id);

        $video->loadMissing('tags');

        if ($video->sound_id) {
            $query->where('sound_id', $video->sound_id);
        } elseif ($video->tags->isNotEmpty()) {
            $query->whereHas('tags', fn ($q) => $q->whereIn('tags.id', $video->tags->pluck('id')));
        } else {
            $query->where('user_id', $video->user_id);
        }

        return $query->limit(50)->pluck('id');
    }
}

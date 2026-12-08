<?php

namespace App\Http\Controllers;

use App\Models\Live;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LiveController extends Controller
{
    public function index(Request $request)
    {
        $activeLives = Live::query()
            ->live()
            ->with('user')
            ->latest('started_at')
            ->paginate(12);

        $endedLives = Live::query()
            ->where('status', 'ended')
            ->with('user')
            ->latest('ended_at')
            ->limit(8)
            ->get();

        if ($activeLives->isEmpty() && $endedLives->isEmpty() && $request->user()) {
            return redirect()->route('live.create');
        }

        return view('live.index', compact('activeLives', 'endedLives'));
    }

    public function create()
    {
        return view('live.create');
    }

    public function show(Request $request, Live $live)
    {
        $live->load('user');
        $live->setAttribute('is_following_creator', $request->user() ? $request->user()->following()->where('followed_id', $live->user_id)->exists() : false);
        return view('live.show', compact('live'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $live = Live::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status' => 'live',
            'started_at' => now(),
            'stream_key' => Str::random(32),
            'viewers_count' => 0,
            'likes_count' => 0,
            'shares_count' => 0,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'stream_id' => $live->id,
                'live' => $live->load('user'),
                'redirect' => route('live.show', $live),
            ]);
        }

        return redirect()->route('live.show', $live);
    }

    public function end(Request $request, Live $live)
    {
        abort_if($live->user_id !== $request->user()->id && !$request->user()->is_admin, 403);

        $live->update([
            'status' => 'ended',
            'ended_at' => now(),
            'duration' => now()->diffInSeconds($live->started_at),
        ]);

        return redirect()->route('live.index')->with('success', __('messages.live_ended'));
    }

    public function signal(Request $request, Live $live)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:offer,answer,ice'],
            'data' => ['required', 'string'],
            'viewer_id' => ['nullable', 'string', 'max:64'],
        ]);

        $cacheKey = 'live_signal_' . $live->id . '_' . $validated['type'];
        $viewerId = $validated['viewer_id'] ?? 'broadcaster';

        if ($validated['type'] === 'ice') {
            $iceKey = $cacheKey . '_' . $viewerId;
            $candidates = cache()->get($iceKey, []);
            $candidates[] = $validated['data'];
            cache()->put($iceKey, $candidates, now()->addMinutes(30));
            return response()->json(['status' => 'ok']);
        }

        if ($validated['type'] === 'answer') {
            $answers = cache()->get($cacheKey, []);
            $answers[$viewerId] = $validated['data'];
            cache()->put($cacheKey, $answers, now()->addMinutes(30));
            return response()->json(['status' => 'ok']);
        }

        cache()->put($cacheKey, $validated['data'], now()->addMinutes(30));
        return response()->json(['status' => 'ok']);
    }

    public function getSignal(Request $request, Live $live)
    {
        $type = $request->query('type', 'offer');
        $viewerId = $request->query('viewer_id', 'broadcaster');

        $cacheKey = 'live_signal_' . $live->id . '_' . $type;

        if ($type === 'answer') {
            $answers = cache()->get($cacheKey, []);
            if ($request->query('all')) {
                return response()->json($answers);
            }
            return response()->json($answers[$viewerId] ?? null);
        }

        if ($type === 'ice') {
            $iceKey = $cacheKey . '_' . $viewerId;
            return response()->json(cache()->get($iceKey, []));
        }

        return response()->json(cache()->get($cacheKey));
    }

    public function heartbeat(Request $request, Live $live)
    {
        $live->increment('viewers_count', 0);
        cache()->put('live_heartbeat_' . $live->id, now(), now()->addSeconds(30));
        return response()->json(['status' => 'ok', 'viewers' => $live->viewers_count]);
    }

    public function like(Request $request, Live $live)
    {
        $live->increment('likes_count');
        return response()->json(['status' => 'ok', 'likes' => $live->likes_count]);
    }
}

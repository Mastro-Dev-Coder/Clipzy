<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadVideoRequest;
use App\Jobs\ProcessUploadedVideoJob;
use App\Models\Sound;
use App\Models\Tag;
use App\Models\Video;
use App\Services\ItunesMusicService;
use App\Services\VideoProcessingService;
use App\Support\SoundTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class UploadController extends Controller
{
    public function __construct(
        private readonly VideoProcessingService $videoProcessingService,
        private readonly ItunesMusicService $itunes,
    ) {}

    public function create()
    {
        $user = auth()->user();

        try {
            $trending = $this->itunes->trending(20);
        } catch (\Throwable) {
            $trending = [];
        }

        $librarySounds = SoundTable::exists()
            ? Sound::query()->orderByDesc('uses_count')->limit(30)->get()
            : collect();

        $savedSoundIds = $user
            ? $user->savedSounds()->pluck('sound_saves.sound_id')->toArray()
            : [];

        $recentSoundIds = $user
            ? Video::query()
                ->where('user_id', $user->id)
                ->whereNotNull('sound_id')
                ->latest('published_at')
                ->limit(10)
                ->pluck('sound_id')
            : collect();

        return view('videos.upload', [
            'sounds' => $librarySounds,
            'viralSounds' => SoundTable::exists()
                ? Sound::query()->whereNotNull('audio_path')->orderByDesc('uses_count')->limit(8)->get()
                : collect(),
            'savedSoundIds' => $savedSoundIds,
            'trendingSounds' => $trending,
            'savedSounds' => $user
                ? Sound::whereIn('id', $savedSoundIds)->latest()->get()
                : collect(),
            'recentSounds' => $recentSoundIds->isNotEmpty()
                ? Sound::whereIn('id', $recentSoundIds)->latest()->get()
                : collect(),
        ]);
    }

    public function musicTracks(Request $request)
    {
        $type = $request->query('type', 'trending');
        $page = max(0, (int) $request->query('page', 1) - 1);
        $limit = min(50, max(1, (int) $request->query('limit', 20)));
        $offset = $page * $limit;

        try {
            $tracks = match ($type) {
                'search' => ($q = $request->query('q', '')) ? $this->itunes->search($q, $limit, $offset) : [],
                'italy' => $this->itunes->italian($limit, $offset),
                default => $this->itunes->trending($limit, $offset),
            };
        } catch (\Throwable) {
            $tracks = [];
        }

        return response()->json([
            'data' => $tracks,
            'page' => $page + 1,
            'hasMore' => count($tracks) >= $limit,
        ]);
    }

    public function proxyStream(Request $request)
    {
        $url = $request->query('url');
        if (!$url) abort(400);

        $response = Http::timeout(30)->withOptions([
            'stream' => true,
        ])->get($url);

        if (!$response->successful()) abort(502);

        return response()->stream(function () use ($response) {
            $body = $response->getBody();
            while (!$body->eof()) {
                echo $body->read(4096);
                flush();
            }
        }, 200, [
            'Content-Type' => $response->header('Content-Type') ?: 'audio/mpeg',
            'Content-Length' => $response->header('Content-Length'),
            'Accept-Ranges' => 'bytes',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    public function store(UploadVideoRequest $request)
    {
        $isReel = $request->boolean('is_reel');
        $mediaType = $request->input('media_type', 'video');

        if ($isReel && $mediaType !== 'video') {
            $mediaItems = [];
            foreach ($request->file('media_items') as $item) {
                $mediaItems[] = $item->store('reels/photos', 'public');
            }

            $firstPath = $mediaItems[0];

            $video = Video::create([
                'user_id' => auth()->id(),
                'title' => $request->title ?: 'Untitled reel',
                'slug' => Str::slug($request->title ?: 'reel') . '-' . Str::random(8),
                'description' => $request->description,
                'visibility' => $request->visibility,
                'video_path' => $firstPath,
                'thumbnail_path' => $firstPath,
                'media_type' => $mediaType,
                'media_items' => $mediaType === 'carousel' ? $mediaItems : null,
                'original_filename' => $request->file('media_items')[0]->getClientOriginalName(),
                'file_size' => $request->file('media_items')[0]->getSize(),
                'status' => 'published',
                'is_approved' => true,
                'published_at' => now(),
                'is_reel' => true,
                'duration' => 5,
                'orientation' => 'vertical',
            ]);

            $this->syncTags($video, $request->input('tags'));

            return $this->respondRedirect('reels.show', $video, __('messages.reel_published'));
        }

        $file = $request->file($isReel ? 'media' : 'video');
        $path = $file->store('temp/videos', 'local');

        $video = Video::create([
            'user_id' => auth()->id(),
            'title' => $request->title ?: 'Untitled video',
            'slug' => Str::slug($request->title ?: 'video') . '-' . Str::random(8),
            'description' => $request->description,
            'visibility' => $request->visibility,
            'video_path' => $path,
            'media_type' => 'video',
            'original_filename' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'status' => 'processing',
            'monetization_enabled' => $request->boolean('monetization_enabled') && $request->user()->monetization_enabled,
            'is_reel' => $isReel,
        ]);

        $video->update([
            'sound_id' => $this->videoProcessingService->createOrAttachSound(
                $video->load('user'),
                $request->integer('sound_id') ?: null,
                $request->string('sound_title')->toString(),
                true,
            ),
            'sound_stream_url' => $request->string('sound_stream_url')->toString() ?: null,
            'original_volume' => $request->input('original_volume') !== null
                ? (int) $request->input('original_volume')
                : null,
            'sound_volume' => $request->input('sound_volume') !== null
                ? (int) $request->input('sound_volume')
                : null,
        ]);

        $this->syncTags($video, $request->input('tags'));

        if ($this->shouldProcessInline()) {
            try {
                $this->videoProcessingService->process($video->fresh('user'));
            } catch (Throwable $throwable) {
                $video->update([
                    'status' => 'failed',
                    'ai_metadata' => array_merge($video->ai_metadata ?? [], [
                        'processing_error' => $throwable->getMessage(),
                    ]),
                ]);

                return $this->respondRedirect(
                    $video->fresh()->is_reel ? 'reels.show' : 'videos.show',
                    $video,
                    __('messages.video_processing_failed').': '.$throwable->getMessage(),
                    true,
                );
            }

            return $this->respondRedirect(
                $video->fresh()->is_reel ? 'reels.show' : 'videos.show',
                $video->fresh(),
                __('messages.video_processed'),
            );
        }

        ProcessUploadedVideoJob::dispatch($video);

        return $this->respondRedirect(
            $isReel ? 'reels.show' : 'videos.show',
            $video,
            __('messages.video_queued'),
        );
    }

    private function syncTags(Video $video, ?string $tagsInput): void
    {
        if (!$tagsInput || !trim($tagsInput)) {
            return;
        }

        preg_match_all('/#?[\p{L}\p{N}_]+/u', $tagsInput, $matches);
        $hashtags = array_filter($matches[0] ?? [], fn($t) => trim($t) !== '');

        $tagIds = [];
        foreach ($hashtags as $hashtag) {
            $tag = Tag::fromHashtag($hashtag);
            $tagIds[] = $tag->id;
        }

        $video->tags()->sync($tagIds);
    }

    private function shouldProcessInline(): bool
    {
        $mode = config('clipzy.upload.processing_mode', 'auto');

        return match ($mode) {
            'inline' => true,
            'queue' => false,
            default => true,
        };
    }

    private function respondRedirect(string $routeName, Video $video, string $message, bool $error = false): Response
    {
        if (request()->expectsJson() || request()->ajax()) {
            return response()->json($error
                ? ['error' => $message]
                : ['redirect' => route($routeName, $video), 'message' => $message]);
        }

        return $error
            ? redirect()->route($routeName, $video)->withErrors($message)
            : redirect()->route($routeName, $video)->with('success', $message);
    }
}

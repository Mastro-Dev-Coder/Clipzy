<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Sound;
use App\Models\Story;
use App\Models\StoryInteraction;
use App\Models\StoryLike;
use App\Models\StorySlide;
use App\Models\StoryView;
use App\Models\User;
use App\Models\Video;
use App\Services\ItunesMusicService;
use App\Services\NotificationService;
use App\Services\StoryService;
use App\Support\SoundTable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\Process\Process;

class StoryController extends Controller
{
    public function __construct(
        private readonly StoryService $stories,
        private readonly ItunesMusicService $itunes,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $onlyFollowing = $request->query('scope') === 'following';

        return response()->json([
            'stories' => $this->stories->stories($request->user(), $onlyFollowing),
        ]);
    }

    public function show(User $creator, Request $request): JsonResponse
    {
        // A chat story-reply card opens the exact story/video the user replied to.
        $storyId = (int) $request->query('story_id', 0);
        $videoId = (int) $request->query('video_id', 0);

        if ($storyId > 0) {
            $story = $this->stories->storyById($storyId, $request->user());

            return response()->json([
                'stories' => $story ? [$story] : [],
            ]);
        }

        if ($videoId > 0) {
            $story = $this->stories->videoStoryById($videoId, $request->user());

            return response()->json([
                'stories' => $story ? [$story] : [],
            ]);
        }

        // A video-story reply opens the creator's video story even when they
        // now have an active created story (which normally wins the ring).
        if ($request->query('type') === 'video') {
            $story = $this->stories->videoStory($request->user(), $creator);

            return response()->json([
                'stories' => $story ? [$story] : [],
            ]);
        }

        $story = $this->stories->creatorStory($request->user(), $creator);

        return response()->json([
            'stories' => $story ? [$story] : [],
        ]);
    }

    public function markViewed(User $creator, Request $request): JsonResponse
    {
        $user = $request->user();

        StoryView::updateOrCreate(
            ['user_id' => $user->id, 'creator_id' => $creator->id],
            ['viewed_at' => now()]
        );

        return response()->json(['ok' => true]);
    }

    public function interact(Request $request, string $slide): JsonResponse
    {
        $validated = $request->validate([
            'item_key' => ['required', 'string', 'max:120'],
            'kind' => ['required', 'in:poll,quiz,slider,question'],
            'value' => ['required', 'array'],
        ]);

        $slideId = (int) str_replace('slide-', '', $slide);
        $storySlide = StorySlide::findOrFail($slideId);

        $item = collect($storySlide->overlay ?? [])
            ->first(fn (array $overlay) => (string) ($overlay['id'] ?? '') === $validated['item_key']);

        if (! $item) {
            return response()->json(['error' => __('messages.widget_not_found')], 422);
        }

        $value = $validated['value'];

        if ($validated['kind'] === 'poll' || $validated['kind'] === 'quiz') {
            $options = $item['options'] ?? [];
            $option = (int) ($value['option'] ?? -1);

            if ($option < 0 || $option >= count($options)) {
                return response()->json(['error' => __('messages.invalid_option')], 422);
            }

            $value = ['option' => $option];
        } elseif ($validated['kind'] === 'slider') {
            $value = ['value' => max(0, min(100, (int) ($value['value'] ?? 0)))];
        } elseif ($validated['kind'] === 'question') {
            $text = trim((string) ($value['text'] ?? ''));

            if ($text === '') {
                return response()->json(['error' => __('messages.empty_reply')], 422);
            }

            $value = ['text' => mb_substr($text, 0, 500)];
        }

        StoryInteraction::updateOrCreate(
            [
                'story_slide_id' => $storySlide->id,
                'user_id' => $request->user()->id,
                'item_key' => $validated['item_key'],
            ],
            ['kind' => $validated['kind'], 'value' => $value]
        );

        return response()->json([
            'ok' => true,
            'interaction' => [
                'item_key' => $validated['item_key'],
                'kind' => $validated['kind'],
                'value' => $value,
            ],
            'results' => $this->stories->itemResults($storySlide, $validated['item_key']),
        ]);
    }

    public function like(Request $request, string $slide): JsonResponse
    {
        $slideId = (int) str_replace('slide-', '', $slide);
        $storySlide = StorySlide::findOrFail($slideId);
        $user = $request->user();

        if ($storySlide->story?->user_id === $user->id) {
            return response()->json(['error' => __('messages.cannot_like_own_story')], 403);
        }

        $like = StoryLike::query()
            ->where('story_slide_id', $storySlide->id)
            ->where('user_id', $user->id)
            ->first();

        if ($like) {
            $like->delete();

            return response()->json([
                'liked' => false,
                'count' => $storySlide->likes()->count(),
            ]);
        }

        StoryLike::create([
            'story_slide_id' => $storySlide->id,
            'user_id' => $user->id,
        ]);

        NotificationService::notify(
            $storySlide->story?->user,
            $user,
            'like',
            $storySlide,
            'notifications.story_like|'.json_encode(['username' => $user->username], JSON_UNESCAPED_UNICODE)
        );

        return response()->json([
            'liked' => true,
            'count' => $storySlide->likes()->count(),
        ]);
    }

    public function reply(Request $request, string $slide): JsonResponse
    {
        $validated = $request->validate([
            'body' => ['required_without:gif_url', 'nullable', 'string', 'max:500'],
            'gif_url' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = $request->user();
        $isGif = ! empty($validated['gif_url']);

        $isStorySlide = str_starts_with($slide, 'slide-');

        if ($isStorySlide) {
            $storySlide = StorySlide::findOrFail((int) str_replace('slide-', '', $slide));
            $recipient = $storySlide->story?->user;

            if ($recipient === null || $recipient->id === $user->id) {
                return response()->json(['error' => __('messages.invalid_reply')], 422);
            }

            $data = [
                'type' => 'story',
                'story_id' => $storySlide->story_id,
            ];
        } else {
            // Video/reel-based story: reply keeps a reference to the video so the
            // chat can render the story preview (image/video/text slide) above the reply.
            $video = Video::findOrFail((int) $slide);
            $recipient = $video->user;

            if ($recipient === null || $recipient->id === $user->id) {
                return response()->json(['error' => __('messages.invalid_reply')], 422);
            }

            $data = [
                'type' => 'story',
                'reel_id' => $video->id,
            ];
        }

        $message = Message::create(array_merge($data, [
            'sender_id' => $user->id,
            'recipient_id' => $recipient->id,
            'gif_url' => $isGif ? $validated['gif_url'] : null,
            'body' => $validated['body'] ?? '',
        ]));

        NotificationService::notify(
            $recipient,
            $user,
            'message',
            $message,
            $isGif
                ? 'notifications.story_reply_gif|'.json_encode(['username' => $user->username], JSON_UNESCAPED_UNICODE)
                : 'notifications.story_reply|'.json_encode(['username' => $user->username], JSON_UNESCAPED_UNICODE)
        );

        return response()->json(['ok' => true, 'id' => $message->id]);
    }

    public function create(): View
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
            ? \App\Models\Video::query()
                ->where('user_id', $user->id)
                ->whereNotNull('sound_id')
                ->latest('published_at')
                ->limit(10)
                ->pluck('sound_id')
            : collect();

        return view('stories.create', [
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

    public function uploadMedia(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file'],
        ]);

        $file = $request->file('file');
        $mime = strtolower((string) $file->getMimeType());
        $isImage = str_starts_with($mime, 'image/');
        $isVideo = str_starts_with($mime, 'video/');

        if (! $isImage && ! $isVideo) {
            return response()->json(['error' => __('messages.file_type_unsupported')], 422);
        }

        $directory = $isImage ? 'stories/photos' : 'stories/videos';
        $path = $file->store($directory, 'public');

        $duration = $isImage ? 5 : $this->probeDuration($path);

        return response()->json([
            'ok' => true,
            'path' => $path,
            'media_type' => $isImage ? 'image' : 'video',
            'duration' => $duration,
            'url' => asset('storage/'.$path),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'visibility' => ['nullable', 'in:public,followers,private'],
            'sound_id' => ['nullable', 'integer'],
            'sound_title' => ['nullable', 'string', 'max:120'],
            'sound_stream_url' => ['nullable', 'string', 'max:1000'],
            'slides' => ['required', 'array', 'min:1', 'max:20'],
            'slides.*.media_type' => ['required', 'in:video,image,text'],
            'slides.*.media_path' => ['nullable', 'string', 'max:500'],
            'slides.*.duration' => ['nullable', 'numeric', 'min:1', 'max:60'],
            'slides.*.filter' => ['nullable', 'string', 'max:40'],
            'slides.*.effect' => ['nullable', 'string', 'max:40'],
            'slides.*.background' => ['nullable', 'string', 'max:500'],
            'slides.*.overlay' => ['nullable', 'array'],
        ]);

        $story = Story::create([
            'user_id' => $request->user()->id,
            'visibility' => $validated['visibility'] ?? 'public',
            'expires_at' => now()->addHours(24),
            'sound_id' => $validated['sound_id'] ?? null,
            'sound_title' => $validated['sound_title'] ?? null,
            'sound_stream_url' => $validated['sound_stream_url'] ?? null,
        ]);

        foreach (array_values($validated['slides']) as $index => $slide) {
            $mediaType = $slide['media_type'];

            if (($mediaType === 'video' || $mediaType === 'image') && isset($slide['media_path'])) {
                if (! Storage::disk('public')->exists($slide['media_path'])) {
                    return response()->json(['error' => __('messages.media_not_found')], 422);
                }
            }

            StorySlide::create([
                'story_id' => $story->id,
                'position' => $index,
                'media_type' => $mediaType,
                'media_path' => $slide['media_path'] ?? null,
                'thumbnail_path' => ($mediaType === 'image' && isset($slide['media_path']))
                    ? $slide['media_path']
                    : null,
                'duration' => (float) ($slide['duration'] ?? ($mediaType === 'video' ? 15 : 5)),
                'filter' => $slide['filter'] ?? 'none',
                'effect' => $slide['effect'] ?? 'none',
                'background' => $slide['background'] ?? null,
                'overlay' => $slide['overlay'] ?? [],
            ]);
        }

        return response()->json(['ok' => true, 'id' => $story->id]);
    }

    private function probeDuration(string $path): float
    {
        $fullPath = Storage::disk('public')->path($path);

        if (! is_file($fullPath)) {
            return 15;
        }

        try {
            $process = new Process([
                config('services.ffmpeg.ffprobe'),
                '-v',
                'error',
                '-show_entries',
                'format=duration',
                '-of',
                'json',
                $fullPath,
            ]);
            $process->run();

            if (! $process->isSuccessful()) {
                return 15;
            }

            $payload = json_decode($process->getOutput(), true);
            $duration = (float) ($payload['format']['duration'] ?? 0);

            return $duration > 0 ? $duration : 15;
        } catch (\Throwable) {
            return 15;
        }
    }
}

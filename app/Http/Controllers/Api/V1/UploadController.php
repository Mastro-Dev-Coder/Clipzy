<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\UploadVideoRequest;
use App\Jobs\ProcessUploadedVideoJob;
use App\Models\Video;
use App\Services\VideoProcessingService;
use App\Support\Api\MobileResource;
use Illuminate\Support\Str;
use Throwable;

class UploadController extends Controller
{
    public function __construct(private readonly VideoProcessingService $videoProcessingService) {}

    public function store(UploadVideoRequest $request)
    {
        $file = $request->file('video');
        $path = $file->store('temp/videos', 'local');

        $video = Video::create([
            'user_id' => $request->user()->id,
            'title' => $request->title ?: 'Untitled video',
            'slug' => Str::slug($request->title ?: 'video').'-'.Str::random(8),
            'description' => $request->description,
            'visibility' => $request->visibility,
            'video_path' => $path,
            'original_filename' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'status' => 'processing',
            'monetization_enabled' => $request->boolean('monetization_enabled') && $request->user()->monetization_enabled,
        ]);

        $video->update([
            'sound_id' => $this->videoProcessingService->createOrAttachSound(
                $video->load('user'),
                $request->integer('sound_id') ?: null,
                $request->string('sound_title')->toString(),
            ),
            'sound_stream_url' => $request->string('sound_stream_url')->toString() ?: null,
            'original_volume' => $request->input('original_volume') !== null
                ? (int) $request->input('original_volume')
                : null,
            'sound_volume' => $request->input('sound_volume') !== null
                ? (int) $request->input('sound_volume')
                : null,
        ]);

        if ($this->shouldProcessInline()) {
            try {
                $this->videoProcessingService->process($video->fresh('user', 'sound'));

                return response()->json([
                    'message' => 'Video caricato ed elaborato con successo.',
                    'data' => MobileResource::video($video->fresh()->load(['user', 'sound']), $request->user()),
                ], 201);
            } catch (Throwable $throwable) {
                $video->update([
                    'status' => 'failed',
                    'ai_metadata' => array_merge($video->ai_metadata ?? [], [
                        'processing_error' => $throwable->getMessage(),
                    ]),
                ]);

                return response()->json([
                    'message' => 'Elaborazione video fallita.',
                    'error' => $throwable->getMessage(),
                ], 422);
            }
        }

        ProcessUploadedVideoJob::dispatch($video);

        return response()->json([
            'message' => 'Video caricato e inviato alla coda di elaborazione.',
            'data' => MobileResource::video($video->fresh()->load(['user', 'sound']), $request->user()),
        ], 202);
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
}

<?php

namespace App\Jobs;

use App\Models\Video;
use App\Services\VideoProcessingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessUploadedVideoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 3600;

    public function __construct(public Video $video)
    {
        $this->onQueue(config('clipzy.upload.queue', 'default'));
    }

    public function handle(VideoProcessingService $videoProcessingService): void
    {
        try {
            $videoProcessingService->process($this->video->fresh('user'));
        } catch (\Throwable $throwable) {
            $this->video->update([
                'status' => 'failed',
                'ai_metadata' => array_merge($this->video->ai_metadata ?? [], [
                    'processing_error' => $throwable->getMessage(),
                ]),
            ]);

            throw $throwable;
        }
    }
}

<?php

namespace App\Console\Commands;

use App\Models\Story;
use App\Models\StorySlide;
use App\Models\Message;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PruneExpiredStories extends Command
{
    protected $signature = 'stories:prune-expired';
    protected $description = 'Delete stories that expired (24h) and their media files';

    public function handle(): int
    {
        $expired = Story::query()
            ->where(function ($query) {
                $query->whereNotNull('expires_at')->where('expires_at', '<', now())
                    ->orWhereNull('expires_at')->where('created_at', '<', now()->subHours(24));
            })
            ->get();

        $pruned = 0;
        $deletedFiles = 0;

        foreach ($expired as $story) {
            $slides = StorySlide::query()->where('story_id', $story->id)->get(['id', 'media_path', 'thumbnail_path']);

            foreach ($slides as $slide) {
                foreach ([$slide->media_path, $slide->thumbnail_path] as $path) {
                    if ($path && Storage::disk('public')->exists($path)) {
                        Storage::disk('public')->delete($path);
                        $deletedFiles++;
                    }
                }
            }

            // Keep stories referenced by chat messages so the conversation can
            // render an explicit "expired" card instead of losing the context.
            if (Message::query()->where('story_id', $story->id)->exists()) {
                $story->update(['expires_at' => $story->expires_at ?? now()->subSecond()]);
                $story->slides()->delete();
            } else {
                $story->delete();
            }
            $pruned++;
        }

        $this->info("Pruned {$pruned} expired stories (removed {$deletedFiles} media files).");

        return Command::SUCCESS;
    }
}

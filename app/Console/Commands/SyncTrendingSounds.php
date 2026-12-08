<?php

namespace App\Console\Commands;

use App\Models\Sound;
use App\Services\SoundTrendingService;
use Illuminate\Console\Command;

class SyncTrendingSounds extends Command
{
    protected $signature = 'sounds:sync-trending {--country= : Two-letter country code (us, it, gb, etc.)}';
    protected $description = 'Sync trending sounds from Apple Music / Last.fm';

    public function handle(SoundTrendingService $service): int
    {
        $country = $this->option('country');

        $this->info('Fetching trending sounds...');

        $tracks = $country
            ? $service->fetchFromItunes($country, 20)
            : $service->fetchGlobal(20);

        if ($country !== 'it' && $country !== null) {
            $italianTracks = $service->fetchItalian(10);
            $tracks = array_merge($tracks, $italianTracks);
        }

        $created = 0;
        foreach ($tracks as $track) {
            if (empty($track['title'])) continue;

            try {
                Sound::updateOrCreate(
                    ['slug' => \Illuminate\Support\Str::slug($track['title'] . '-' . ($track['artist'] ?? 'unknown'))],
                    [
                        'title' => $track['title'],
                        'creator_name' => $track['artist'] ?? 'Unknown',
                        'is_trending' => true,
                    ]
                );
                $created++;
            } catch (\Throwable) {
                // skip duplicates
            }
        }

        $this->info("Synced {$created} trending sounds.");
        return Command::SUCCESS;
    }
}

<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ItunesMusicService
{
    private string $searchApi = 'https://itunes.apple.com/search';

    private string $lookupApi = 'https://itunes.apple.com/lookup';

    private string $rssApi = 'https://itunes.apple.com';

    public function trending(int $limit = 20, int $offset = 0): array
    {
        return $this->topSongs('us', $limit, $offset);
    }

    public function italian(int $limit = 20, int $offset = 0): array
    {
        return $this->topSongs('it', $limit, $offset);
    }

    public function search(string $query, int $limit = 20, int $offset = 0): array
    {
        $cacheKey = 'itunes_search_' . md5($query) . '_' . $limit . '_' . $offset;

        return Cache::remember($cacheKey, 1800, function () use ($query, $limit, $offset) {
            try {
                $response = Http::timeout(10)->get($this->searchApi, [
                    'term' => $query,
                    'media' => 'music',
                    'entity' => 'song',
                    'country' => 'IT',
                    'limit' => $limit,
                    'offset' => $offset,
                ]);

                if (!$response->successful()) return [];

                $results = $response->json('results', []);

                return array_map(fn ($track) => $this->normalizeTrack($track), $results);
            } catch (\Throwable $e) {
                logger()->error('iTunes search failed: ' . $e->getMessage());

                return [];
            }
        });
    }

    private function topSongs(string $country, int $limit, int $offset): array
    {
        $cacheKey = 'itunes_chart_' . $country . '_' . $limit . '_' . $offset;

        return Cache::remember($cacheKey, 1800, function () use ($country, $limit, $offset) {
            try {
                $feed = Http::timeout(10)->get(
                    $this->rssApi . "/{$country}/rss/topsongs/limit=200/json"
                )->json('feed.entry', []);

                $entries = array_slice($feed, $offset, $limit);
                if (empty($entries)) return [];

                $ids = collect($entries)
                    ->map(fn ($entry) => $entry['id']['attributes']['im:id'] ?? null)
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();

                $lookup = $this->lookupByIds($ids);

                return array_map(fn ($entry) => $this->normalizeRssEntry($entry, $lookup), $entries);
            } catch (\Throwable $e) {
                logger()->error("iTunes chart ({$country}) failed: " . $e->getMessage());

                return [];
            }
        });
    }

    private function lookupByIds(array $ids): array
    {
        if (empty($ids)) return [];

        try {
            $response = Http::timeout(10)->get($this->lookupApi, [
                'id' => implode(',', $ids),
                'entity' => 'song',
            ]);

            if (!$response->successful()) return [];

            return collect($response->json('results', []))
                ->filter(fn ($result) => ($result['wrapperType'] ?? null) === 'track')
                ->keyBy('trackId')
                ->all();
        } catch (\Throwable) {
            return [];
        }
    }

    private function normalizeTrack(array $track): array
    {
        return [
            'id' => 'itunes_' . ($track['trackId'] ?? $track['id'] ?? ''),
            'title' => $track['trackName'] ?? $track['name'] ?? 'Unknown',
            'artist' => $track['artistName'] ?? 'Unknown',
            'handle' => $track['artistName'] ?? '',
            'artwork' => $track['artworkUrl60'] ?? $track['artworkUrl100'] ?? $this->artworkLg($track),
            'artwork_lg' => $this->artworkLg($track),
            'duration' => (int) round(($track['trackTimeMillis'] ?? 0) / 1000),
            'genre' => $track['primaryGenreName'] ?? '',
            'plays' => $track['trackCount'] ?? 0,
            'favorites' => 0,
            'stream_url' => $track['previewUrl'] ?? null,
            'permalink' => $track['trackViewUrl'] ?? $track['collectionViewUrl'] ?? null,
        ];
    }

    private function normalizeRssEntry(array $entry, array $lookup): array
    {
        $trackId = $entry['id']['attributes']['im:id'] ?? null;
        $detail = $lookup[$trackId] ?? [];

        return [
            'id' => 'itunes_' . $trackId,
            'title' => $entry['im:name']['label'] ?? 'Unknown',
            'artist' => $entry['im:artist']['label'] ?? 'Unknown',
            'handle' => $entry['im:artist']['label'] ?? '',
            'artwork' => $entry['im:image'][2]['label'] ?? null,
            'artwork_lg' => $this->artworkLg($detail),
            'duration' => (int) round(($detail['trackTimeMillis'] ?? 0) / 1000),
            'genre' => $detail['primaryGenreName'] ?? '',
            'plays' => 0,
            'favorites' => 0,
            'stream_url' => $detail['previewUrl'] ?? null,
            'permalink' => $entry['link']['attributes']['href'] ?? null,
        ];
    }

    private function artworkLg(array $track): ?string
    {
        $url = $track['artworkUrl100'] ?? $track['artworkUrl60'] ?? null;
        if (!$url) return null;

        return str_replace('100x100bb', '512x512bb', $url);
    }
}

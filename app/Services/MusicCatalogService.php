<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class MusicCatalogService
{
    private string $base = 'https://discoveryprovider.audius.co/v1';

    public function trending(int $limit = 20, ?string $genre = null): array
    {
        $cacheKey = 'audius_trending_' . ($genre ?? 'all') . '_' . $limit;

        return Cache::remember($cacheKey, 3600, function () use ($limit, $genre) {
            try {
                $url = $this->base . '/tracks/trending?limit=' . $limit;
                if ($genre) $url .= '&genre=' . urlencode($genre);

                $response = Http::timeout(8)->get($url);
                if (!$response->successful()) return [];

                return $this->normalizeTracks($response->json()['data'] ?? []);
            } catch (\Throwable) {
                return [];
            }
        });
    }

    public function search(string $query, int $limit = 20): array
    {
        try {
            $url = $this->base . '/tracks/search?query=' . urlencode($query) . '&limit=' . $limit;
            $response = Http::timeout(8)->get($url);
            if (!$response->successful()) return [];

            return $this->normalizeTracks($response->json()['data'] ?? []);
        } catch (\Throwable) {
            return [];
        }
    }

    public function fetchItalian(int $limit = 15): array
    {
        $italianQueries = ['italian', 'italia', 'italiano', 'italy'];
        $all = [];

        foreach ($italianQueries as $q) {
            $results = $this->search($q, 5);
            $all = array_merge($all, $results);
            if (count($all) >= $limit) break;
        }

        $seen = [];
        return array_values(array_filter($all, function ($t) use (&$seen) {
            $key = $t['title'] . $t['artist'];
            if (in_array($key, $seen)) return false;
            $seen[] = $key;
            return true;
        }));
    }

    public function getTrack(string $id): ?array
    {
        try {
            $response = Http::timeout(8)->get($this->base . '/tracks/' . $id);
            if (!$response->successful()) return null;

            $tracks = $this->normalizeTracks([$response->json()['data'] ?? []]);
            return $tracks[0] ?? null;
        } catch (\Throwable) {
            return null;
        }
    }

    private function normalizeTracks(array $tracks): array
    {
        return array_map(fn($t) => [
            'id' => $t['id'] ?? null,
            'title' => $t['title'] ?? 'Unknown',
            'artist' => $t['user']['name'] ?? 'Unknown',
            'handle' => $t['user']['handle'] ?? '',
            'artwork' => $t['artwork']['150x150'] ?? null,
            'artwork_lg' => $t['artwork']['480x480'] ?? null,
            'duration' => $t['duration'] ?? 0,
            'genre' => $t['genre'] ?? '',
            'plays' => $t['play_count'] ?? 0,
            'favorites' => $t['favorite_count'] ?? 0,
            'stream_url' => $t['stream']['url'] ?? null,
            'permalink' => $t['permalink'] ?? null,
        ], $tracks);
    }
}

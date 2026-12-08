<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class SoundTrendingService
{
    public function fetchGlobal(int $limit = 20): array
    {
        return $this->fetchFromItunes('us', $limit);
    }

    public function fetchItalian(int $limit = 20): array
    {
        return $this->fetchFromItunes('it', $limit);
    }

    public function fetchFromItunes(string $country, int $limit = 20): array
    {
        try {
            $url = "https://rss.applemarketingtools.com/api/v2/{$country}/music/most-played/{$limit}/songs.json";
            $response = Http::timeout(8)->get($url);

            if (!$response->successful()) {
                return $this->fallback($country);
            }

            $data = $response->json();
            $results = $data['feed']['results'] ?? [];

            return array_map(fn($item) => [
                'title' => $item['name'] ?? '',
                'artist' => $item['artistName'] ?? 'Unknown',
                'artwork' => $item['artworkUrl100'] ?? null,
                'url' => $item['url'] ?? null,
            ], $results);
        } catch (\Throwable) {
            return $this->fallback($country);
        }
    }

    public function fetchFromLastfm(string $country = '', int $limit = 20): array
    {
        $key = config('services.lastfm.key');
        if (!$key) {
            return [];
        }

        try {
            $method = $country
                ? "geo.gettoptracks&country=" . urlencode($country)
                : "chart.gettoptracks";

            $url = "https://ws.audioscrobbler.com/2.0/?method={$method}&api_key={$key}&format=json&limit={$limit}";
            $response = Http::timeout(8)->get($url);

            if (!$response->successful()) {
                return [];
            }

            $tracks = $country
                ? ($response->json()['tracks']['track'] ?? [])
                : ($response->json()['tracks']['track'] ?? []);

            return array_map(fn($item) => [
                'title' => $item['name'] ?? '',
                'artist' => $item['artist']['name'] ?? 'Unknown',
                'artwork' => $this->getLastfmImage($item['image'] ?? []),
                'url' => $item['url'] ?? null,
            ], $tracks);
        } catch (\Throwable) {
            return [];
        }
    }

    private function getLastfmImage(array $images): ?string
    {
        $sizes = ['extralarge', 'large', 'medium', 'small'];
        foreach ($sizes as $size) {
            foreach ($images as $img) {
                if (($img['size'] ?? '') === $size && !empty($img['#text'])) {
                    return $img['#text'];
                }
            }
        }
        return null;
    }

    private function fallback(string $country): array
    {
        $global = [
            ['title' => 'Espresso', 'artist' => 'Sabrina Carpenter', 'artwork' => null, 'url' => null],
            ['title' => 'Too Sweet', 'artist' => 'Hozier', 'artwork' => null, 'url' => null],
            ['title' => 'Beautiful Things', 'artist' => 'Benson Boone', 'artwork' => null, 'url' => null],
            ['title' => 'We Can\'t Be Friends', 'artist' => 'Ariana Grande', 'artwork' => null, 'url' => null],
            ['title' => 'Lose Control', 'artist' => 'Teddy Swims', 'artwork' => null, 'url' => null],
            ['title' => 'I Had Some Help', 'artist' => 'Post Malone ft. Morgan Wallen', 'artwork' => null, 'url' => null],
            ['title' => 'Not Like Us', 'artist' => 'Kendrick Lamar', 'artwork' => null, 'url' => null],
            ['title' => 'A Bar Song (Tipsy)', 'artist' => 'Shaboozey', 'artwork' => null, 'url' => null],
            ['title' => 'Good Luck, Babe!', 'artist' => 'Chappell Roan', 'artwork' => null, 'url' => null],
            ['title' => 'Million Dollar Baby', 'artist' => 'Tommy Richman', 'artwork' => null, 'url' => null],
            ['title' => 'Fortnight', 'artist' => 'Taylor Swift ft. Post Malone', 'artwork' => null, 'url' => null],
            ['title' => 'Birds of a Feather', 'artist' => 'Billie Eilish', 'artwork' => null, 'url' => null],
            ['title' => 'Please Please Please', 'artist' => 'Sabrina Carpenter', 'artwork' => null, 'url' => null],
            ['title' => 'Greedy', 'artist' => 'Tate McRae', 'artwork' => null, 'url' => null],
            ['title' => 'Lovin On Me', 'artist' => 'Jack Harlow', 'artwork' => null, 'url' => null],
            ['title' => 'Stick Season', 'artist' => 'Noah Kahan', 'artwork' => null, 'url' => null],
            ['title' => 'Cruel Summer', 'artist' => 'Taylor Swift', 'artwork' => null, 'url' => null],
            ['title' => 'Water', 'artist' => 'Tyla', 'artwork' => null, 'url' => null],
            ['title' => 'Paint The Town Red', 'artist' => 'Doja Cat', 'artwork' => null, 'url' => null],
            ['title' => 'vampire', 'artist' => 'Olivia Rodrigo', 'artwork' => null, 'url' => null],
        ];

        $italian = [
            ['title' => 'Tuta Gold', 'artist' => 'Mahmood', 'artwork' => null, 'url' => null],
            ['title' => 'Sesso e Samba', 'artist' => 'Tony Effe ft. Gaia', 'artwork' => null, 'url' => null],
            ['title' => 'Amore e Capoeira', 'artist' => 'Takagi & Ketra ft. Giusy Ferreri & Sean Kingston', 'artwork' => null, 'url' => null],
            ['title' => 'Monster', 'artist' => 'Elettra Lamborghini', 'artwork' => null, 'url' => null],
            ['title' => 'Disco Paradise', 'artist' => 'Fedez, Annalisa, Articolo 31', 'artwork' => null, 'url' => null],
            ['title' => 'Italodisco', 'artist' => 'The Kolors', 'artwork' => null, 'url' => null],
            ['title' => 'Furore', 'artist' => 'Paola & Chiara', 'artwork' => null, 'url' => null],
            ['title' => 'Cenere', 'artist' => 'Lazza', 'artwork' => null, 'url' => null],
            ['title' => 'Duemilaminuti', 'artist' => 'Mara Sattei', 'artwork' => null, 'url' => null],
            ['title' => 'Bellissima', 'artist' => 'Annalisa', 'artwork' => null, 'url' => null],
            ['title' => 'Cocaine', 'artist' => 'N/A', 'artwork' => null, 'url' => null],
            ['title' => 'I love you baby', 'artist' => 'Paky', 'artwork' => null, 'url' => null],
            ['title' => 'Ricordi', 'artist' => 'Pinguini Tattici Nucleari', 'artwork' => null, 'url' => null],
            ['title' => 'Marte', 'artist' => 'The Kolors', 'artwork' => null, 'url' => null],
            ['title' => 'Tango', 'artist' => 'Tananai', 'artwork' => null, 'url' => null],
            ['title' => 'Fantasmi', 'artist' => 'Arisa', 'artwork' => null, 'url' => null],
            ['title' => 'Una Notte in Italia', 'artist' => 'Arisa', 'artwork' => null, 'url' => null],
            ['title' => 'Dove e Quando', 'artist' => 'Benji & Fede', 'artwork' => null, 'url' => null],
            ['title' => 'Stavo Pensando a Te', 'artist' => 'Achille Lauro', 'artwork' => null, 'url' => null],
            ['title' => 'La Noia', 'artist' => 'Angelina Mango', 'artwork' => null, 'url' => null],
        ];

        return $country === 'it' ? $italian : $global;
    }
}

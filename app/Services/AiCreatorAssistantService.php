<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiCreatorAssistantService
{
    public function generate(string $prompt): array
    {
        $provider = config('clipzy.ai.provider', 'fake');

        return match ($provider) {
            'openai' => $this->generateWithOpenAi($prompt),
            'ollama' => $this->generateWithOllama($prompt),
            default => $this->generateFallback($prompt),
        };
    }

    private function generateFallback(string $prompt): array
    {
        $keywords = collect(explode(' ', Str::lower(strip_tags($prompt))))
            ->filter(fn (string $token) => Str::length($token) > 3)
            ->take(5)
            ->map(fn (string $token) => '#'.Str::camel($token))
            ->values()
            ->all();

        $clean = Str::of($prompt)->squish()->limit(80, '');
        $lead = Str::headline(Str::limit($clean, 50, ''));

        return [
            'provider' => 'fake',
            'title' => $lead.' in 30 seconds',
            'description' => 'Clip short-form built around: '.$clean.'. Open strong in the first second, keep fast cuts, and close with a simple CTA.',
            'hashtags' => implode(' ', array_unique(array_merge($keywords, ['#clipzy', '#creator', '#viralvideo']))),
            'hook' => 'Aspetta: questa idea sembra semplice, ma il finale cambia tutto.',
            'retention_tips' => [
                'Apri con il risultato finale o la promessa piu forte entro 1 secondo.',
                'Usa tagli rapidi ogni 2-3 secondi per evitare cali di attenzione.',
                'Inserisci un payoff chiaro nell ultimo 20% del video.',
            ],
            'raw' => ['mode' => 'fallback'],
        ];
    }

    private function generateWithOpenAi(string $prompt): array
    {
        $response = Http::withToken(config('services.openai.key'))
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model'),
                'messages' => [
                    ['role' => 'system', 'content' => 'You create concise creator content briefs in JSON with title, description, hashtags, hook, retention_tips.'],
                    ['role' => 'user', 'content' => $prompt],
                ],
                'response_format' => ['type' => 'json_object'],
            ])
            ->throw()
            ->json();

        $content = json_decode($response['choices'][0]['message']['content'] ?? '{}', true);

        return [
            'provider' => 'openai',
            'title' => $content['title'] ?? null,
            'description' => $content['description'] ?? null,
            'hashtags' => $content['hashtags'] ?? null,
            'hook' => $content['hook'] ?? null,
            'retention_tips' => $content['retention_tips'] ?? [],
            'raw' => $response,
        ];
    }

    private function generateWithOllama(string $prompt): array
    {
        $response = Http::timeout(30)
            ->post(rtrim(config('services.ollama.url'), '/').'/api/generate', [
                'model' => config('services.ollama.model'),
                'prompt' => "Return JSON with title, description, hashtags, hook, retention_tips for: {$prompt}",
                'stream' => false,
            ])
            ->throw()
            ->json();

        $content = json_decode($response['response'] ?? '{}', true);

        return [
            'provider' => 'ollama',
            'title' => $content['title'] ?? null,
            'description' => $content['description'] ?? null,
            'hashtags' => $content['hashtags'] ?? null,
            'hook' => $content['hook'] ?? null,
            'retention_tips' => $content['retention_tips'] ?? [],
            'raw' => $response,
        ];
    }
}

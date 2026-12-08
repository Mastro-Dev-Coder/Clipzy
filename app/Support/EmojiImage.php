<?php

namespace App\Support;

/**
 * Renders emoji as colorful images (emoji-datasource CDN) so replies in the
 * chat always look the same regardless of the OS/browser font.
 */
class EmojiImage
{
    private const EMOJI_IMG_BASE = 'https://cdn.jsdelivr.net/npm/emoji-datasource-facebook@16.0.0/img/facebook/64';

    private static ?array $unifiedMap = null;

    /**
     * Returns a colorful <img> when the body is a single emoji, null otherwise.
     */
    public static function html(?string $body, string $class = ''): ?string
    {
        $body = trim((string) $body);

        if ($body === '') {
            return null;
        }

        $unified = self::unifiedFor($body);

        if ($unified === null) {
            return null;
        }

        $alt = htmlspecialchars($body, ENT_QUOTES, 'UTF-8');
        $classAttr = $class !== '' ? ' class="'.htmlspecialchars($class, ENT_QUOTES, 'UTF-8').'"' : '';

        return sprintf(
            '<img src="%s/%s.png" alt="%s" loading="lazy" draggable="false"%s>',
            self::EMOJI_IMG_BASE,
            $unified,
            $alt,
            $classAttr
        );
    }

    private static function unifiedFor(string $native): ?string
    {
        if (self::$unifiedMap === null) {
            self::$unifiedMap = self::buildMap();
        }

        if (isset(self::$unifiedMap[$native])) {
            return self::$unifiedMap[$native];
        }

        // Normalise away trailing variation selectors (U+FE0F) and ZWJ-free bare forms.
        $normalised = preg_replace('/\x{FE0F}/u', '', $native);

        if ($normalised !== $native && isset(self::$unifiedMap[$normalised])) {
            return self::$unifiedMap[$normalised];
        }

        return null;
    }

    /**
     * Reverse map native emoji -> unified codepoint from the bundled emoji-mart
     * data (same source used by the story viewer), with a small hardcoded
     * fallback for the quick-reply set when the file is not available.
     */
    private static function buildMap(): array
    {
        $path = base_path('node_modules/@emoji-mart/data/sets/15/facebook.json');

        if (is_file($path)) {
            $data = json_decode((string) file_get_contents($path), true);

            if (is_array($data['emojis'] ?? null)) {
                $map = [];

                foreach ($data['emojis'] as $entry) {
                    foreach ($entry['skins'] ?? [] as $skin) {
                        if (! empty($skin['native']) && ! empty($skin['unified'])) {
                            $map[$skin['native']] = $skin['unified'];
                        }
                    }
                }

                if ($map !== []) {
                    return $map;
                }
            }
        }

        return [
            '❤️' => '2764-fe0f',
            '👍' => '1f44d',
            '😂' => '1f602',
            '😮' => '1f62e',
            '😢' => '1f622',
            '🔥' => '1f525',
            '👏' => '1f44f',
            '🙌' => '1f64c',
        ];
    }
}

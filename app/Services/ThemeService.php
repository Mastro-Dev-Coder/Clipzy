<?php

namespace App\Services;

use App\Models\AppSetting;

class ThemeService
{
    public const PRESETS = [
        'rosso' => ['label' => 'Rosso (default)', 'primary' => '#fe2c55', 'secondary' => '#ff7a59'],
        'azzurro' => ['label' => 'Azzurro', 'primary' => '#25f4ee', 'secondary' => '#4cc9f0'],
        'viola' => ['label' => 'Viola', 'primary' => '#a855f7', 'secondary' => '#d946ef'],
        'verde' => ['label' => 'Verde', 'primary' => '#22c55e', 'secondary' => '#34d399'],
        'arancio' => ['label' => 'Arancio', 'primary' => '#f97316', 'secondary' => '#fb923c'],
        'rosa' => ['label' => 'Rosa', 'primary' => '#ec4899', 'secondary' => '#f472b6'],
        'ciano' => ['label' => 'Ciano', 'primary' => '#06b6d4', 'secondary' => '#22d3ee'],
    ];

    public static function currentPreset(): string
    {
        $preset = AppSetting::get('theme_preset', 'rosso');

        return isset(self::PRESETS[$preset]) ? $preset : 'rosso';
    }

    public static function colors(): array
    {
        $preset = self::currentPreset();
        $presetColors = self::PRESETS[$preset];

        $primary = AppSetting::get('theme_primary') ?: $presetColors['primary'];
        $secondary = AppSetting::get('theme_secondary') ?: $presetColors['secondary'];

        return [
            'preset' => $preset,
            'primary' => $primary,
            'secondary' => $secondary,
            'primary_rgb' => self::hexToRgb($primary),
            'secondary_rgb' => self::hexToRgb($secondary),
        ];
    }

    public static function hexToRgb(?string $hex): string
    {
        $hex = ltrim((string) $hex, '#');

        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }

        if (strlen($hex) !== 6) {
            return '254, 44, 85';
        }

        return hexdec(substr($hex, 0, 2)).', '.hexdec(substr($hex, 2, 2)).', '.hexdec(substr($hex, 4, 2));
    }

    public static function gradientCss(): string
    {
        $colors = self::colors();

        return "linear-gradient(135deg, {$colors['primary']} 0%, {$colors['secondary']} 100%)";
    }
}

<?php

namespace App\Services;

use App\Models\Setting;

class SettingsService
{
    public function get(string $key, mixed $default = null): mixed
    {
        $setting = Setting::query()->where('key', $key)->first();

        if (! $setting) {
            return $default;
        }

        return match ($setting->type) {
            'integer' => (int) $setting->value,
            'float' => (float) $setting->value,
            'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOL),
            'json' => json_decode((string) $setting->value, true, 512, JSON_THROW_ON_ERROR),
            default => $setting->value,
        };
    }

    public function set(string $key, mixed $value, string $type = 'string'): Setting
    {
        return Setting::query()->updateOrCreate(
            ['key' => $key],
            [
                'type' => $type,
                'value' => $type === 'json' ? json_encode($value, JSON_THROW_ON_ERROR) : (string) $value,
            ],
        );
    }

    public function rpm(): float
    {
        return (float) $this->get('rpm', config('clipzy.monetization.rpm'));
    }

    public function payoutMinimum(): float
    {
        return (float) $this->get('payout_minimum', config('clipzy.monetization.minimum_payout'));
    }

    public function maxUploadSize(): int
    {
        return (int) $this->get('max_upload_size', config('clipzy.upload.max_size_kb'));
    }
}

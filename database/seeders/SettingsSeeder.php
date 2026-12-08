<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['site_name', 'Clipzy', 'string'],
            ['site_logo', null, 'string'],
            ['site_favicon', null, 'string'],
            ['seo_title', 'Clipzy - La piattaforma di video brevi', 'string'],
            ['seo_description', 'Clipzy è la piattaforma social per video brevi. Scopri creator, condividi momenti e divertiti con la community.', 'string'],
            ['seo_keywords', 'clipzy, video brevi, social, creator, tiktok, video', 'string'],
            ['sounds_enabled', true, 'boolean'],
            ['maintenance_mode', false, 'boolean'],
            ['contact_email', 'admin@clipzy.test', 'string'],
            ['max_upload_size', 512000, 'integer'],
            ['rpm', 2.75, 'float'],
            ['payout_minimum', 50, 'float'],
            ['default_timezone', 'Europe/Rome', 'string'],
            ['default_language', 'it', 'string'],
        ];

        foreach ($settings as [$key, $value, $type]) {
            if (AppSetting::get($key) === null) {
                AppSetting::set($key, $value, $type);
            }
        }

        $this->command->info('✅ Impostazioni admin create.');
    }
}

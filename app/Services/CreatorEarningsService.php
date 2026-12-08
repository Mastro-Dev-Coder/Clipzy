<?php

namespace App\Services;

use App\Models\CreatorEarning;
use App\Models\Video;
use Illuminate\Support\Facades\DB;

class CreatorEarningsService
{
    public function __construct(private readonly SettingsService $settings) {}

    public function registerView(Video $video): void
    {
        if (! $video->monetization_enabled || ! $video->user->monetization_enabled) {
            return;
        }

        $validRatio = (float) config('clipzy.monetization.valid_view_ratio');
        $rpm = $this->settings->rpm();
        $validViews = 1;
        $amount = ($validRatio / 1000) * $rpm;

        DB::transaction(function () use ($video, $rpm, $validViews, $amount): void {
            $earning = CreatorEarning::query()->firstOrCreate(
                [
                    'user_id' => $video->user_id,
                    'video_id' => $video->id,
                    'earning_date' => now()->toDateString(),
                ],
                [
                    'rpm' => $rpm,
                ],
            );

            $earning->increment('valid_views', $validViews);
            $earning->increment('amount', $amount);

            $video->increment('estimated_earnings', $amount);
            $video->user()->increment('available_balance', $amount);
        });
    }
}

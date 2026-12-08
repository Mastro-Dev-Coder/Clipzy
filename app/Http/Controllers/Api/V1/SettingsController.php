<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\SettingsService;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function __construct(private readonly SettingsService $settings) {}

    public function index(Request $request)
    {
        return response()->json([
            'rpm' => $this->settings->rpm(),
            'payout_minimum' => $this->settings->payoutMinimum(),
            'max_upload_size' => $this->settings->maxUploadSize(),
            'app_name' => \App\Models\AppSetting::get('site_name'),
            'app_version' => config('app.version', '1.0.0'),
        ]);
    }
}

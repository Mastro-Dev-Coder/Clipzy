<?php

return [
    'feed' => [
        'per_page' => 8,
        'explore_per_page' => 18,
    ],

    'upload' => [
        'max_size_kb' => (int) env('CLIPZY_MAX_UPLOAD_SIZE', 512000),
        'processing_mode' => env('CLIPZY_UPLOAD_PROCESSING_MODE', 'inline'),
        'queue' => env('CLIPZY_VIDEO_QUEUE', 'default'),
    ],

    'monetization' => [
        'rpm' => (float) env('CLIPZY_CREATOR_RPM', 2.75),
        'minimum_payout' => (float) env('CLIPZY_PAYOUT_MINIMUM', 50),
        'valid_view_ratio' => (float) env('CLIPZY_VALID_VIEW_RATIO', 0.82),
    ],

    'ai' => [
        'provider' => env('AI_PROVIDER', 'fake'),
    ],

    'auth' => [
        'remember_lifetime' => (int) env('CLIPZY_REMEMBER_LIFETIME', 43200),
    ],
];

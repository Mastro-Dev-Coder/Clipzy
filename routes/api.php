<?php

use App\Http\Controllers\Api\V1\ActionController;
use App\Http\Controllers\Api\V1\AiController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CreatorController;
use App\Http\Controllers\Api\V1\ExploreController;
use App\Http\Controllers\Api\V1\FeedController;
use App\Http\Controllers\Api\V1\HomeController;
use App\Http\Controllers\Api\V1\MeController;
use App\Http\Controllers\Api\V1\MonetizationApiController;
use App\Http\Controllers\Api\V1\SettingsController;
use App\Http\Controllers\Api\V1\SoundController;
use App\Http\Controllers\Api\V1\UploadController;
use App\Http\Controllers\Api\V1\VideoController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::get('/', function () {
        $all = collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($route) => Str::startsWith($route->uri(), 'api/v1/') && $route->uri() !== 'api/v1/')
            ->map(function ($route) {
                $methods = collect($route->methods())
                    ->reject(fn ($method) => $method === 'HEAD')
                    ->values()
                    ->all();

                $requiresAuth = collect($route->gatherMiddleware())
                    ->contains(fn ($mw) => $mw === 'auth:sanctum' || str_contains($mw, 'auth:sanctum'));

                return [
                    'methods' => $methods,
                    'path' => '/' . $route->uri(),
                    'name' => $route->getName(),
                    'action' => $route->getActionName(),
                    'auth' => $requiresAuth ? 'required' : 'public',
                ];
            })
            ->sortBy('path')
            ->values();

        return response()->json([
            'name' => 'Clipzy API v1',
            'status' => 'ok',
            'docs_url' => url('/api-docs'),
            'base_url' => url('/api/v1'),
            'routes_count' => $all->count(),
            'public_count' => $all->where('auth', 'public')->count(),
            'authenticated_count' => $all->where('auth', 'required')->count(),
            'endpoints' => [
                'public' => $all->where('auth', 'public')->values()->all(),
                'authenticated' => $all->where('auth', 'required')->values()->all(),
            ],
        ]);
    })->name('index');

    Route::post('/auth/register', [AuthController::class, 'register'])->name('auth.register');
    Route::post('/auth/login', [AuthController::class, 'login'])->name('auth.login');

    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/feed', [FeedController::class, 'index'])->name('feed');
    Route::get('/videos/{video:slug}', [VideoController::class, 'show'])->name('videos.show');
    Route::get('/videos/{video:slug}/comments', [VideoController::class, 'comments'])->name('videos.comments.index');
    Route::get('/explore', [ExploreController::class, 'index'])->name('explore');
    Route::get('/creators', [CreatorController::class, 'index'])->name('creators.index');
    Route::get('/creators/{user:username}', [CreatorController::class, 'show'])->name('creators.show');
    Route::get('/sounds', [SoundController::class, 'index'])->name('sounds.index');
    Route::get('/sounds/{sound:slug}', [SoundController::class, 'show'])->name('sounds.show');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/videos/{video}/share', [ActionController::class, 'share'])->name('videos.share');
    Route::post('/videos/{video}/view', [ActionController::class, 'view'])->name('videos.view');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
        Route::get('/me', [MeController::class, 'show'])->name('me.show');
        Route::put('/me/profile', [MeController::class, 'update'])->name('me.update');

        Route::get('/ai/generations', [AiController::class, 'index'])->name('ai.generations.index');
        Route::post('/ai/generate', [AiController::class, 'generate'])->name('ai.generate');

        Route::get('/monetization/dashboard', [MonetizationApiController::class, 'dashboard'])->name('monetization.dashboard');
        Route::get('/monetization/earnings', [MonetizationApiController::class, 'earnings'])->name('monetization.earnings');
        Route::get('/monetization/payouts', [MonetizationApiController::class, 'payouts'])->name('monetization.payouts');
        Route::post('/monetization/payouts/request', [MonetizationApiController::class, 'requestPayout'])->name('monetization.payouts.request');
        Route::get('/monetization/settings', [MonetizationApiController::class, 'settings'])->name('monetization.settings');
        Route::put('/monetization/settings', [MonetizationApiController::class, 'updateSettings'])->name('monetization.settings.update');

        Route::post('/creators/{user}/follow', [ActionController::class, 'follow'])->name('creators.follow');
        Route::post('/videos/upload', [UploadController::class, 'store'])->name('videos.upload');
        Route::post('/videos/{video}/like', [ActionController::class, 'like'])->name('videos.like');
        Route::post('/videos/{video}/save', [ActionController::class, 'save'])->name('videos.save');
        Route::post('/videos/{video}/comments', [ActionController::class, 'comment'])->name('videos.comments');
        Route::post('/comments/{comment}/like', [ActionController::class, 'likeComment'])->name('comments.like');
    });
});

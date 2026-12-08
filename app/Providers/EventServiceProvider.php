<?php

namespace App\Providers;

use App\Listeners\CreateNotificationOnVideoLike;
use App\Listeners\CreateNotificationOnComment;
use App\Listeners\CreateNotificationOnFollow;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        // 'App\Events\VideoLiked' => [
        //     CreateNotificationOnVideoLike::class,
        // ],
        // 'App\Events\VideoCommented' => [
        //     CreateNotificationOnComment::class,
        // ],
        // 'App\Events\UserFollowed' => [
        //     CreateNotificationOnFollow::class,
        // ],
    ];

    public function boot()
    {
        //
    }

    public function shouldDiscoverEvents()
    {
        return false;
    }
}

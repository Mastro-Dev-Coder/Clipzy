<?php

namespace App\Support;

use Illuminate\Support\Facades\Schema;

class SoundTable
{
    public static function exists(): bool
    {
        static $exists;

        return $exists ??= Schema::hasTable('sounds');
    }
}

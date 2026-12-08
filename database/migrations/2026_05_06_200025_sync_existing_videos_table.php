<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('videos')) {
            return;
        }

        Schema::table('videos', function (Blueprint $table) {
            if (! Schema::hasColumn('videos', 'sound_id')) {
                $table->unsignedBigInteger('sound_id')->nullable()->after('is_reel');
            }

            if (! Schema::hasColumn('videos', 'is_approved')) {
                $table->boolean('is_approved')->default(true)->after('status');
            }

            if (! Schema::hasColumn('videos', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('is_approved');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('videos')) {
            return;
        }

        Schema::table('videos', function (Blueprint $table) {
            if (Schema::hasColumn('videos', 'published_at')) {
                $table->dropColumn('published_at');
            }

            if (Schema::hasColumn('videos', 'is_approved')) {
                $table->dropColumn('is_approved');
            }

            if (Schema::hasColumn('videos', 'sound_id')) {
                $table->dropColumn('sound_id');
            }
        });
    }
};

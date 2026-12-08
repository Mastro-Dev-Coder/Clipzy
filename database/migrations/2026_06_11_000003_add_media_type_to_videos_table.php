<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            if (!Schema::hasColumn('videos', 'media_type')) {
                $table->string('media_type')->default('video')->after('orientation');
            }
            if (!Schema::hasColumn('videos', 'media_items')) {
                $table->json('media_items')->nullable()->after('thumbnail_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->dropColumn(['media_type', 'media_items']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            if (!Schema::hasColumn('messages', 'gif_url')) {
                $table->string('gif_url')->nullable()->after('media_path');
            }
            if (!Schema::hasColumn('messages', 'reel_id')) {
                $table->foreignId('reel_id')->nullable()->constrained('videos')->nullOnDelete()->after('gif_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropForeign(['reel_id']);
            $table->dropColumn(['gif_url', 'reel_id']);
        });
    }
};

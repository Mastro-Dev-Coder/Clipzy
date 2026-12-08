<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->unsignedInteger('original_volume')->nullable()->after('sound_id');
            $table->unsignedInteger('sound_volume')->nullable()->after('original_volume');
            $table->string('sound_stream_url', 2048)->nullable()->after('sound_volume');
        });
    }

    public function down(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->dropColumn(['original_volume', 'sound_volume', 'sound_stream_url']);
        });
    }
};

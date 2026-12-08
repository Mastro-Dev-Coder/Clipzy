<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stories', function (Blueprint $table) {
            $table->unsignedBigInteger('sound_id')->nullable()->index()->after('expires_at');
            $table->string('sound_title')->nullable()->after('sound_id');
            $table->string('sound_stream_url', 1000)->nullable()->after('sound_title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stories', function (Blueprint $table) {
            $table->dropColumn(['sound_id', 'sound_title', 'sound_stream_url']);
        });
    }
};

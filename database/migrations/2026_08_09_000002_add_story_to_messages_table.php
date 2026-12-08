<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            if (!Schema::hasColumn('messages', 'story_id')) {
                $table->foreignId('story_id')->nullable()->constrained('stories')->nullOnDelete()->after('reel_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            if (Schema::hasColumn('messages', 'story_id')) {
                $table->dropForeign(['story_id']);
                $table->dropColumn('story_id');
            }
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('videos', 'reposts_count')) {
            Schema::table('videos', function (Blueprint $table) {
                $table->unsignedBigInteger('reposts_count')->default(0)->after('shares_count');
            });
        }

        if (! Schema::hasTable('video_reposts')) {
            Schema::create('video_reposts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('video_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->unsignedBigInteger('likes_count')->default(0);
                $table->timestamps();

                $table->unique(['video_id', 'user_id']);
                $table->index(['video_id', 'created_at']);
            });
        }

        if (! Schema::hasTable('repost_likes')) {
            Schema::create('repost_likes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('repost_id')->constrained('video_reposts')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->timestamps();

                $table->unique(['repost_id', 'user_id']);
            });
        }

        if (! Schema::hasTable('repost_replies')) {
            Schema::create('repost_replies', function (Blueprint $table) {
                $table->id();
                $table->foreignId('repost_id')->constrained('video_reposts')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->text('body');
                $table->timestamps();

                $table->index(['repost_id', 'created_at']);
            });
        }

        if (! Schema::hasTable('video_hides')) {
            Schema::create('video_hides', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('video_id')->constrained()->cascadeOnDelete();
                $table->timestamps();

                $table->unique(['user_id', 'video_id']);
                $table->index(['user_id', 'video_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('video_hides');
        Schema::dropIfExists('repost_replies');
        Schema::dropIfExists('repost_likes');
        Schema::dropIfExists('video_reposts');

        if (Schema::hasColumn('videos', 'reposts_count')) {
            Schema::table('videos', function (Blueprint $table) {
                $table->dropColumn('reposts_count');
            });
        }
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('videos')) {
            return;
        }

        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('title')->nullable();
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            $table->string('video_path');
            $table->string('thumbnail_path')->nullable();

            $table->string('original_filename')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->unsignedInteger('duration')->nullable();

            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->decimal('aspect_ratio', 8, 4)->nullable();

            $table->enum('orientation', ['vertical', 'horizontal', 'square'])->default('vertical');
            $table->boolean('is_reel')->default(true);

            $table->unsignedBigInteger('sound_id')->nullable();

            $table->enum('visibility', ['public', 'private', 'followers'])->default('public');
            $table->enum('status', ['processing', 'published', 'failed'])->default('processing');
            $table->boolean('is_approved')->default(true);
            $table->timestamp('published_at')->nullable();

            $table->unsignedBigInteger('views_count')->default(0);
            $table->unsignedBigInteger('likes_count')->default(0);
            $table->unsignedBigInteger('comments_count')->default(0);
            $table->unsignedBigInteger('saves_count')->default(0);
            $table->unsignedBigInteger('shares_count')->default(0);

            $table->boolean('monetization_enabled')->default(false);
            $table->decimal('estimated_earnings', 10, 4)->default(0);

            $table->json('ai_metadata')->nullable();

            $table->timestamps();

            $table->index(['status', 'visibility', 'is_approved', 'created_at']);
            $table->index(['is_reel', 'status', 'is_approved']);
            $table->index('sound_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};

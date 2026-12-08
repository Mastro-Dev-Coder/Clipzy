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
        Schema::create('stories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('visibility')->default('public');
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('story_slides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('story_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('position')->default(0);
            $table->string('media_type')->default('text');
            $table->string('media_path')->nullable();
            $table->string('thumbnail_path')->nullable();
            $table->float('duration')->unsigned()->default(5);
            $table->string('filter')->default('none');
            $table->string('effect')->default('none');
            $table->string('background')->nullable();
            $table->json('overlay')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('story_slides');
        Schema::dropIfExists('stories');
    }
};

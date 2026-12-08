<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sounds')) {
            return;
        }

        Schema::create('sounds', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('creator_name')->nullable();
            $table->string('audio_path')->nullable();
            $table->unsignedInteger('duration')->nullable();
            $table->unsignedBigInteger('uses_count')->default(0);
            $table->timestamps();

            $table->index(['uses_count', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sounds');
    }
};

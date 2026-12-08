<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->string('type')->default('string');
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('creator_earnings')) {
            Schema::create('creator_earnings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('video_id')->nullable()->constrained()->nullOnDelete();
                $table->date('earning_date');
                $table->unsignedBigInteger('valid_views')->default(0);
                $table->decimal('rpm', 8, 4)->default(0);
                $table->decimal('amount', 12, 4)->default(0);
                $table->timestamps();

                $table->index(['user_id', 'earning_date']);
            });
        }

        if (! Schema::hasTable('creator_payouts')) {
            Schema::create('creator_payouts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->decimal('amount', 12, 4);
                $table->enum('status', ['pending', 'approved', 'paid', 'rejected'])->default('pending');
                $table->text('notes')->nullable();
                $table->timestamp('requested_at')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('ai_generations')) {
            Schema::create('ai_generations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('provider')->default('fake');
                $table->text('prompt');
                $table->string('generated_title')->nullable();
                $table->text('generated_description')->nullable();
                $table->text('generated_hashtags')->nullable();
                $table->string('generated_hook')->nullable();
                $table->json('retention_tips')->nullable();
                $table->json('raw_response')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_generations');
        Schema::dropIfExists('creator_payouts');
        Schema::dropIfExists('creator_earnings');
        Schema::dropIfExists('settings');
    }
};

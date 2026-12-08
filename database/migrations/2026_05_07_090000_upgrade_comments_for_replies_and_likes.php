<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('comments')) {
            Schema::table('comments', function (Blueprint $table) {
                if (! Schema::hasColumn('comments', 'parent_id')) {
                    $table->foreignId('parent_id')->nullable()->after('user_id')->constrained('comments')->nullOnDelete();
                }

                if (! Schema::hasColumn('comments', 'likes_count')) {
                    $table->unsignedBigInteger('likes_count')->default(0)->after('body');
                }
            });
        }

        if (! Schema::hasTable('comment_likes')) {
            Schema::create('comment_likes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('comment_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->timestamps();

                $table->unique(['comment_id', 'user_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('comment_likes');

        if (Schema::hasTable('comments')) {
            Schema::table('comments', function (Blueprint $table) {
                if (Schema::hasColumn('comments', 'parent_id')) {
                    $table->dropConstrainedForeignId('parent_id');
                }

                if (Schema::hasColumn('comments', 'likes_count')) {
                    $table->dropColumn('likes_count');
                }
            });
        }
    }
};

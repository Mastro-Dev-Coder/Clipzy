<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('messages', 'sticker_url')) {
            Schema::table('messages', function (Blueprint $table): void {
                $table->string('sticker_url', 500)->nullable()->after('gif_url');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('messages', 'sticker_url')) {
            Schema::table('messages', function (Blueprint $table): void {
                $table->dropColumn('sticker_url');
            });
        }
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->string('type', 20)->default('text')->after('body');
            $table->string('gif_url', 500)->nullable()->after('type');
            $table->string('gif_width', 10)->nullable()->after('gif_url');
        });
    }

    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropColumn(['type', 'gif_url', 'gif_width']);
        });
    }
};

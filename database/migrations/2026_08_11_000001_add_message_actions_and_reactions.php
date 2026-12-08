<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->unsignedBigInteger('reply_to_id')->nullable()->after('body');
            $table->timestamp('edited_at')->nullable()->after('reply_to_id');
            $table->timestamp('hidden_for_sender_at')->nullable()->after('edited_at');
            $table->timestamp('hidden_for_recipient_at')->nullable()->after('hidden_for_sender_at');
            $table->timestamp('deleted_for_everyone_at')->nullable()->after('hidden_for_recipient_at');

            $table->foreign('reply_to_id')->references('id')->on('messages')->nullOnDelete();
        });

        Schema::create('message_reactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('message_id');
            $table->unsignedBigInteger('user_id');
            $table->string('emoji', 24);
            $table->timestamp('created_at')->nullable();

            $table->unique(['message_id', 'user_id', 'emoji']);
            $table->foreign('message_id')->references('id')->on('messages')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('conversation_themes', function (Blueprint $table) {
            $table->timestamp('cleared_for_everyone_at')->nullable()->after('updated_by');
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropForeign(['reply_to_id']);
            $table->dropColumn(['reply_to_id', 'edited_at', 'hidden_for_sender_at', 'hidden_for_recipient_at', 'deleted_for_everyone_at']);
        });

        Schema::dropIfExists('message_reactions');

        Schema::table('conversation_themes', function (Blueprint $table) {
            $table->dropColumn('cleared_for_everyone_at');
        });
    }
};

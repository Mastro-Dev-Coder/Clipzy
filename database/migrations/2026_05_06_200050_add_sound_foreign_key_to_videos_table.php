<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('videos') || ! Schema::hasTable('sounds') || ! Schema::hasColumn('videos', 'sound_id')) {
            return;
        }

        if ($this->foreignKeyExists('videos', 'videos_sound_id_foreign')) {
            return;
        }

        Schema::table('videos', function (Blueprint $table) {
            $table->foreign('sound_id')->references('id')->on('sounds')->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('videos') || ! $this->foreignKeyExists('videos', 'videos_sound_id_foreign')) {
            return;
        }

        Schema::table('videos', function (Blueprint $table) {
            $table->dropForeign(['sound_id']);
        });
    }

    private function foreignKeyExists(string $table, string $constraint): bool
    {
        $connection = DB::connection();
        $driver = $connection->getDriverName();

        if ($driver === 'mysql') {
            $result = $connection->selectOne(
                'select constraint_name from information_schema.table_constraints where table_schema = ? and table_name = ? and constraint_name = ? and constraint_type = ? limit 1',
                [$connection->getDatabaseName(), $table, $constraint, 'FOREIGN KEY'],
            );

            return $result !== null;
        }

        return false;
    }
};

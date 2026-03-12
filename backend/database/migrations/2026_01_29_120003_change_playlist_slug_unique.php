<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();
        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE rk_tube_playlists DROP CONSTRAINT IF EXISTS rk_tube_playlists_category_id_slug_unique');
            DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS rk_tube_playlists_slug_unique ON rk_tube_playlists (slug)');
        } else {
            Schema::table('rk_tube_playlists', function (Blueprint $table) {
                $table->dropUnique(['category_id', 'slug']);
                $table->unique('slug');
            });
        }
    }

    public function down(): void
    {
        Schema::table('rk_tube_playlists', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->unique(['category_id', 'slug']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rk_tube_playlist_video', function (Blueprint $table) {
            $table->id();
            $table->foreignId('playlist_id')->constrained('rk_tube_playlists')->onDelete('cascade');
            $table->foreignId('video_id')->constrained('rk_tube_videos')->onDelete('cascade');
            $table->unsignedInteger('sort_order')->default(0)->comment('Порядок видео в плейлисте');
            $table->timestamps();

            $table->unique(['playlist_id', 'video_id']);
            $table->index(['playlist_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rk_tube_playlist_video');
    }
};

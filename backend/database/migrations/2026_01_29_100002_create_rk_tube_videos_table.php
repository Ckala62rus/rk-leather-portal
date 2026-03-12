<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rk_tube_videos', function (Blueprint $table) {
            $table->id();
            $table->string('title')->comment('Заголовок видео');
            $table->text('description')->nullable()->comment('Краткое описание');
            $table->foreignId('category_id')->nullable()->constrained('rk_tube_categories')->onDelete('set null');
            $table->unsignedInteger('sort_order')->default(0)->comment('Порядок сортировки');
            $table->timestamps();

            $table->index('category_id');
            $table->index('sort_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rk_tube_videos');
    }
};

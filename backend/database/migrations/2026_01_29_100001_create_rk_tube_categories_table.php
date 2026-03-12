<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rk_tube_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Название категории');
            $table->string('slug')->unique()->comment('URL-дружественное имя');
            $table->text('description')->nullable()->comment('Описание категории');
            $table->unsignedInteger('sort_order')->default(0)->comment('Порядок сортировки');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rk_tube_categories');
    }
};

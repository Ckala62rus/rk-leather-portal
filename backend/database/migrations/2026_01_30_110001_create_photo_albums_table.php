<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photo_albums', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Название альбома');
            $table->string('slug')->unique()->comment('URL-дружественное имя');
            $table->text('description')->nullable()->comment('Описание');
            $table->date('date')->nullable()->comment('Дата мероприятия');
            $table->unsignedInteger('sort_order')->default(0)->comment('Порядок сортировки');
            $table->timestamps();

            $table->index('sort_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photo_albums');
    }
};

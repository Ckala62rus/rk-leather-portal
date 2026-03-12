<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('useful_links', function (Blueprint $table) {
            $table->id();
            $table->string('title')->comment('Название ссылки');
            $table->string('url')->comment('URL ссылки');
            $table->string('icon')->nullable()->comment('Иконка (Bootstrap Icons класс)');
            $table->string('group')->nullable()->comment('Группа ссылок (для выпадающих меню)');
            $table->integer('sort_order')->default(0)->comment('Порядок сортировки');
            $table->boolean('is_active')->default(true)->comment('Активна ли ссылка');
            $table->timestamps();
            
            $table->index('group');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('useful_links');
    }
};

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
        Schema::create('director_messages', function (Blueprint $table) {
            $table->id();
            $table->string('topic')->comment('Тема сообщения');
            $table->text('message')->comment('Текст сообщения');
            $table->string('name')->nullable()->comment('Имя отправителя (необязательно)');
            $table->string('phone')->nullable()->comment('Телефон (необязательно)');
            $table->string('email')->nullable()->comment('Email (необязательно)');
            $table->string('ip_address', 45)->nullable()->comment('IP адрес отправителя');
            $table->boolean('is_read')->default(false)->comment('Прочитано ли сообщение');
            $table->timestamp('read_at')->nullable()->comment('Дата прочтения');
            $table->timestamps();
            
            $table->index('is_read');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('director_messages');
    }
};

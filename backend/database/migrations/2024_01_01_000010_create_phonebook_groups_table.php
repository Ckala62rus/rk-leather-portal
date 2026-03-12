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
        Schema::create('phonebook_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Название группы');
            $table->string('phone')->comment('Групповой номер');
            $table->text('description')->nullable()->comment('Описание группы');
            $table->integer('sort_order')->default(0)->comment('Порядок сортировки');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phonebook_groups');
    }
};

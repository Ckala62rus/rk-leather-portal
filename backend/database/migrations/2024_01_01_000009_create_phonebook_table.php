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
        Schema::create('phonebook', function (Blueprint $table) {
            $table->id();
            $table->string('full_name')->comment('ФИО сотрудника');
            $table->string('position')->nullable()->comment('Должность');
            $table->string('department')->nullable()->comment('Отдел');
            $table->string('phone')->nullable()->comment('Внутренний телефон');
            $table->string('mobile')->nullable()->comment('Мобильный телефон');
            $table->string('email')->nullable()->comment('Электронная почта');
            $table->integer('sort_order')->default(0)->comment('Порядок сортировки');
            $table->timestamps();
            
            $table->index('department');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phonebook');
    }
};

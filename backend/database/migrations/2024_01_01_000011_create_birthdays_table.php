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
        Schema::create('birthdays', function (Blueprint $table) {
            $table->id();
            $table->string('full_name')->comment('ФИО сотрудника');
            $table->date('birthday')->comment('Дата рождения');
            $table->string('department')->nullable()->comment('Отдел');
            $table->boolean('is_from_api')->default(false)->comment('Получено ли из внешнего API');
            $table->timestamps();
            
            $table->index('birthday');
            $table->index('is_from_api');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('birthdays');
    }
};

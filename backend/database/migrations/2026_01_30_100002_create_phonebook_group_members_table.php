<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('phonebook_group_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained('phonebook_groups')->onDelete('cascade');
            $table->foreignId('phonebook_id')->constrained('phonebook')->onDelete('cascade');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['group_id', 'phonebook_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('phonebook_group_members');
    }
};

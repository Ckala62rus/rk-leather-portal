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
        Schema::table('news', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('title');
            $table->string('tags')->nullable()->after('slug');
            $table->timestamp('published_at')->nullable()->after('is_published');
            $table->boolean('is_important')->default(false)->after('published_at');
            $table->boolean('is_pinned')->default(false)->after('is_important');
            $table->boolean('allow_comments')->default(true)->after('is_pinned');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn([
                'slug',
                'tags',
                'published_at',
                'is_important',
                'is_pinned',
                'allow_comments',
            ]);
        });
    }
};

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
        Schema::table('posts', function (Blueprint $table) {
            // Semua kolom baru dibuat nullable dulu
            $table->foreignId('category_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->string('slug')->nullable()->after('title');
            $table->string('image')->nullable()->after('content');
            $table->enum('status', ['draft', 'publish'])->default('draft')->after('image');
            $table->timestamp('published_at')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn(['category_id', 'slug', 'image', 'status', 'published_at']);
        });
    }
};

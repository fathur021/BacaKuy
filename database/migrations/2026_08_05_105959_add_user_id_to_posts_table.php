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
            // >>> [TAMBAH] kolom user_id = penanda pemilik post
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            // <<< [TAMBAH]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            // >>> [TAMBAH]
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
            // <<< [TAMBAH]
        });
    }
};

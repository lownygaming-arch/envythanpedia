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
        // Tambahan informasi untuk tabel games
        Schema::table('games', function (Blueprint $table) {
            $table->string('category', 50)->nullable();
            $table->string('initial', 20)->nullable();
            $table->boolean('is_hot')->default(false);
            $table->json('account_fields')->nullable();
        });

        // Tambahan kategori untuk tabel game_products
        Schema::table('game_products', function (Blueprint $table) {
            $table->string('category', 100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('game_products', function (Blueprint $table) {
            $table->dropColumn('category');
        });

        Schema::table('games', function (Blueprint $table) {
            $table->dropColumn([
                'category',
                'initial',
                'is_hot',
                'account_fields',
            ]);
        });
    }
};

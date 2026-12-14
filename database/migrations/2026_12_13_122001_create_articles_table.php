<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();

            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->string('category', 100)->default('ARTIKEL GAME');

            $table->string('excerpt', 500)->nullable();
            $table->longText('content');

            $table->string('image')->nullable();

            $table->string('source_name')->nullable();
            $table->string('source_url', 2048)->nullable();

            $table->timestamp('published_at')->nullable();
            $table->boolean('is_published')->default(false);

            $table->timestamps();

            $table->index([
                'is_published',
                'published_at'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};

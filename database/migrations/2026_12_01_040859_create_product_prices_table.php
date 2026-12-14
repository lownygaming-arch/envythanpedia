
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_prices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('game_product_id')
                ->constrained('game_products')
                ->cascadeOnDelete();

            $table->char('country_code', 2);
            $table->char('currency_code', 3);

            $table->decimal('price', 15, 2);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(
                ['game_product_id', 'country_code'],
                'product_country_price_unique'
            );

            $table->index(['country_code', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_prices');
    }
};
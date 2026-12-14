<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('invoice_number')->unique();
            $table->string('customer_name', 100);
            $table->string('customer_email', 150);
            $table->string('customer_phone', 20);

            $table->decimal('total_amount', 12, 2);

            $table->enum('payment_status', [
                'pending', 'paid', 'failed', 'expired'
            ])->default('pending');

            $table->enum('fulfillment_status', [
                'processing', 'success', 'failed'
            ])->default('processing');

            $table->text('notes')->nullable();
            $table->timestamp('expires_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

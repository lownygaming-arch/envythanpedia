<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->json('account_data')->nullable();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('customer_confirmed_at')->nullable();
            $table->timestamp('whatsapp_invoice_sent_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'customer_confirmed_at',
                'whatsapp_invoice_sent_at',
            ]);
        });

        Schema::table('order_details', function (Blueprint $table) {
            $table->dropColumn('account_data');
        });
    }
};

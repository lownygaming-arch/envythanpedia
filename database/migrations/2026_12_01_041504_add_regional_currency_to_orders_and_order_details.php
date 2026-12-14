<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'country_code')) {
                $table->char('country_code', 2)
                    ->default('id');
            }

            if (!Schema::hasColumn('orders', 'currency_code')) {
                $table->char('currency_code', 3)
                    ->default('IDR');
            }
        });

        Schema::table('order_details', function (Blueprint $table) {
            if (!Schema::hasColumn('order_details', 'currency_code')) {
                $table->char('currency_code', 3)
                    ->default('IDR');
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            if (Schema::hasColumn('order_details', 'currency_code')) {
                $table->dropColumn('currency_code');
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            $columns = [];

            if (Schema::hasColumn('orders', 'country_code')) {
                $columns[] = 'country_code';
            }

            if (Schema::hasColumn('orders', 'currency_code')) {
                $columns[] = 'currency_code';
            }

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};

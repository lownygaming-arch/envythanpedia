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
                $table->string('country_code', 10)->nullable();
            }

            if (!Schema::hasColumn('orders', 'currency_code')) {
                $table->string('currency_code', 10)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'country_code')) {
                $table->dropColumn('country_code');
            }

            if (Schema::hasColumn('orders', 'currency_code')) {
                $table->dropColumn('currency_code');
            }
        });
    }
};
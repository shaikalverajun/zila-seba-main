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
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'eps_merchant_transaction_id')) {
                $table->string('eps_merchant_transaction_id')->nullable()->unique();
            }
            if (!Schema::hasColumn('orders', 'eps_transaction_id')) {
                $table->string('eps_transaction_id')->nullable();
            }
            if (!Schema::hasColumn('orders', 'eps_payment_details')) {
                $table->json('eps_payment_details')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('orders', 'eps_merchant_transaction_id')) {
                $cols[] = 'eps_merchant_transaction_id';
            }
            if (Schema::hasColumn('orders', 'eps_transaction_id')) {
                $cols[] = 'eps_transaction_id';
            }
            if (Schema::hasColumn('orders', 'eps_payment_details')) {
                $cols[] = 'eps_payment_details';
            }
            
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};

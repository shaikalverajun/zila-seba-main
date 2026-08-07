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
        Schema::table('merchants', function (Blueprint $table) {
            $table->string('owner_name')->after('shop_name')->nullable();
            $table->string('owner_email')->after('shop_email')->nullable();
            $table->foreignId('product_category_id')->after('district_id')->nullable()->constrained('product_categories')->nullOnDelete();
            $table->string('payment_method')->after('nagad_number')->nullable();
            $table->string('payment_account_name')->after('payment_method')->nullable();
            $table->string('payment_account_number')->after('payment_account_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('merchants', function (Blueprint $table) {
            $table->dropForeign(['product_category_id']);
            $table->dropColumn([
                'owner_name',
                'owner_email',
                'product_category_id',
                'payment_method',
                'payment_account_name',
                'payment_account_number',
            ]);
        });
    }
};

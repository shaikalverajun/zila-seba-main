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
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'in_stock')) {
                $table->boolean('in_stock')->default(true)->after('is_featured');
            }
            if (!Schema::hasColumn('products', 'fast_delivery')) {
                $table->boolean('fast_delivery')->default(false)->after('in_stock');
            }
            if (!Schema::hasColumn('products', 'delivery_time')) {
                $table->string('delivery_time')->nullable()->after('fast_delivery');
            }
            if (!Schema::hasColumn('products', 'free_delivery')) {
                $table->boolean('free_delivery')->default(false)->after('delivery_time');
            }
            if (!Schema::hasColumn('products', 'delivery_days')) {
                $table->string('delivery_days')->nullable()->after('free_delivery'); // e.g. "2-3 days"
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['in_stock', 'fast_delivery', 'delivery_time', 'free_delivery', 'delivery_days']);
        });
    }
};

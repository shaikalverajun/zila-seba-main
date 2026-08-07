<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_verified_merchant')->default(false);
            $table->string('shop_name')->nullable();
            $table->text('shop_description')->nullable();
            $table->string('shop_logo')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_verified_merchant', 'shop_name', 'shop_description', 'shop_logo']);
        });
    }
};

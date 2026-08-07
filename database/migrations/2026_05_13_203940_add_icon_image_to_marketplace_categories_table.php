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
        Schema::table('marketplace_categories', function (Blueprint $table) {
            if (!Schema::hasColumn('marketplace_categories', 'icon_image')) {
                $table->string('icon_image')->nullable()->after('icon');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('marketplace_categories', function (Blueprint $table) {
            //
        });
    }
};

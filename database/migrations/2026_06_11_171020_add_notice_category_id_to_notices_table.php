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
        Schema::table('notices', function (Blueprint $table) {
            $table->foreignId('notice_category_id')->nullable()->constrained('notice_categories')->nullOnDelete();
            if (Schema::hasColumn('notices', 'category')) {
                $table->dropColumn('category');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notices', function (Blueprint $table) {
            $table->string('category')->nullable();
            if (Schema::hasColumn('notices', 'notice_category_id')) {
                $table->dropForeign(['notice_category_id']);
                $table->dropColumn('notice_category_id');
            }
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'division_id')) {
                $table->foreignId('division_id')->nullable()->constrained('divisions')->onDelete('set null');
            }
            if (!Schema::hasColumn('products', 'district_id')) {
                $table->foreignId('district_id')->nullable()->constrained('districts')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('products', 'division_id')) {
                $cols[] = 'division_id';
            }
            if (Schema::hasColumn('products', 'district_id')) {
                $cols[] = 'district_id';
            }

            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};

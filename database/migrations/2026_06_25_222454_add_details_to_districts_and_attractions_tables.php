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
        if (Schema::hasTable('districts')) {
            Schema::table('districts', function (Blueprint $table) {
                if (!Schema::hasColumn('districts', 'description')) $table->text('description')->nullable();
                if (!Schema::hasColumn('districts', 'area')) $table->string('area')->nullable();
                if (!Schema::hasColumn('districts', 'population')) $table->string('population')->nullable();
                if (!Schema::hasColumn('districts', 'zip')) $table->string('zip')->nullable();
                if (!Schema::hasColumn('districts', 'established')) $table->string('established')->nullable();
                if (!Schema::hasColumn('districts', 'dc')) $table->string('dc')->nullable();
                if (!Schema::hasColumn('districts', 'dc_phone')) $table->string('dc_phone')->nullable();
                if (!Schema::hasColumn('districts', 'sp_phone')) $table->string('sp_phone')->nullable();
                if (!Schema::hasColumn('districts', 'cs_phone')) $table->string('cs_phone')->nullable();
                if (!Schema::hasColumn('districts', 'fire_phone')) $table->string('fire_phone')->nullable();
                if (!Schema::hasColumn('districts', 'culture_text')) $table->text('culture_text')->nullable();
                if (!Schema::hasColumn('districts', 'culture_image')) $table->string('culture_image')->nullable();
                if (!Schema::hasColumn('districts', 'images')) $table->json('images')->nullable();
                if (!Schema::hasColumn('districts', 'foods')) $table->json('foods')->nullable();
            });
        }

        if (Schema::hasTable('attractions')) {
            Schema::table('attractions', function (Blueprint $table) {
                if (!Schema::hasColumn('attractions', 'image')) $table->string('image')->nullable();
                if (!Schema::hasColumn('attractions', 'location')) $table->string('location')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('districts', function (Blueprint $table) {
            $table->dropColumn([
                'description',
                'area',
                'population',
                'zip',
                'established',
                'dc',
                'dc_phone',
                'sp_phone',
                'cs_phone',
                'fire_phone',
                'culture_text',
                'culture_image',
                'images',
                'foods'
            ]);
        });

        Schema::table('attractions', function (Blueprint $table) {
            $table->dropColumn(['image', 'location']);
        });
    }
};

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
        Schema::table('job_posts', function (Blueprint $table) {
            $table->integer('vacancy_count')->nullable();
            $table->text('skills_required')->nullable();
            $table->string('working_hours')->nullable();
            $table->string('office_address')->nullable();
            $table->text('map_location')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_posts', function (Blueprint $table) {
            $table->dropColumn([
                'vacancy_count',
                'skills_required',
                'working_hours',
                'office_address',
                'map_location',
            ]);
        });
    }
};

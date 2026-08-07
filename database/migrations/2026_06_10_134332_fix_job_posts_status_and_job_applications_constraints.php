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
            $table->string('status')->default('pending')->change();
        });

        Schema::table('job_applications', function (Blueprint $table) {
            $table->unique(['user_id', 'job_post_id'], 'user_job_post_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            $table->dropUnique('user_job_post_unique');
        });

        // Reverting the status change completely is difficult without dropping data or risking errors if values don't match the old enum.
        // For safety, we can leave it as a string on down(), or attempt to revert if we strictly ensure data compliance.
    }
};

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
        Schema::table('service_entries', function (Blueprint $table) {
            $table->string('email')->nullable();
            $table->integer('experience_years')->nullable();
            $table->json('covered_districts')->nullable();
            $table->string('nid_number')->nullable();
            $table->boolean('has_emergency_service')->default(false);
            $table->boolean('is_24_7')->default(false);
            $table->string('status')->default('pending');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_entries', function (Blueprint $table) {
            $table->dropColumn([
                'email',
                'experience_years',
                'covered_districts',
                'nid_number',
                'has_emergency_service',
                'is_24_7',
                'status',
            ]);
        });
    }
};

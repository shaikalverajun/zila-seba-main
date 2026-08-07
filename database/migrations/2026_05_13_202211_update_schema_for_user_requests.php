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
        // Banner updates
        if (Schema::hasTable('banners')) {
            Schema::table('banners', function (Blueprint $table) {
                if (!Schema::hasColumn('banners', 'starts_at')) $table->timestamp('starts_at')->nullable()->after('expires_at');
                if (!Schema::hasColumn('banners', 'division_id')) $table->foreignId('division_id')->nullable()->after('id')->constrained()->nullOnDelete();
                if (!Schema::hasColumn('banners', 'upazila_id')) $table->foreignId('upazila_id')->nullable()->after('district_id')->constrained()->nullOnDelete();
            });
        }

        // Blood Request updates
        if (Schema::hasTable('blood_requests')) {
            Schema::table('blood_requests', function (Blueprint $table) {
                if (!Schema::hasColumn('blood_requests', 'required_date')) $table->date('required_date')->nullable()->after('urgency');
                if (!Schema::hasColumn('blood_requests', 'required_time')) $table->time('required_time')->nullable()->after('required_date');
                if (!Schema::hasColumn('blood_requests', 'blood_image')) $table->string('blood_image')->nullable()->after('status');
                if (!Schema::hasColumn('blood_requests', 'division_id')) $table->foreignId('division_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
                if (!Schema::hasColumn('blood_requests', 'district_id')) $table->foreignId('district_id')->nullable()->after('division_id')->constrained()->nullOnDelete();
            });
        }

        // Donor updates
        if (Schema::hasTable('donors')) {
            Schema::table('donors', function (Blueprint $table) {
                if (!Schema::hasColumn('donors', 'gender')) $table->string('gender')->nullable()->after('blood_group');
                if (!Schema::hasColumn('donors', 'age')) $table->integer('age')->nullable()->after('gender');
                if (!Schema::hasColumn('donors', 'secondary_phone')) $table->string('secondary_phone')->nullable()->after('is_phone_hidden');
                if (!Schema::hasColumn('donors', 'division_id')) $table->foreignId('division_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
                if (!Schema::hasColumn('donors', 'district_id')) $table->foreignId('district_id')->nullable()->after('division_id')->constrained()->nullOnDelete();
            });
        }

        // Doctor updates
        if (Schema::hasTable('doctors')) {
            Schema::table('doctors', function (Blueprint $table) {
                if (!Schema::hasColumn('doctors', 'location_address')) $table->string('location_address')->nullable()->after('image');
                if (!Schema::hasColumn('doctors', 'latitude')) $table->decimal('latitude', 10, 8)->nullable()->after('location_address');
                if (!Schema::hasColumn('doctors', 'longitude')) $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
                if (!Schema::hasColumn('doctors', 'division_id')) $table->foreignId('division_id')->nullable()->after('id')->constrained()->nullOnDelete();
                if (!Schema::hasColumn('doctors', 'district_id')) $table->foreignId('district_id')->nullable()->after('division_id')->constrained()->nullOnDelete();
                if (!Schema::hasColumn('doctors', 'upazila_id')) $table->foreignId('upazila_id')->nullable()->after('district_id')->constrained()->nullOnDelete();
            });
        }

        // Job updates
        if (Schema::hasTable('job_categories')) {
            Schema::table('job_categories', function (Blueprint $table) {
                if (!Schema::hasColumn('job_categories', 'image')) $table->string('image')->nullable()->after('icon');
            });
        }

        if (Schema::hasTable('job_posts')) {
            Schema::table('job_posts', function (Blueprint $table) {
                if (!Schema::hasColumn('job_posts', 'apply_link')) $table->string('apply_link')->nullable()->after('application_deadline');
                if (!Schema::hasColumn('job_posts', 'requires_cv')) $table->boolean('requires_cv')->default(false)->after('apply_link');
                if (!Schema::hasColumn('job_posts', 'contact_email')) $table->string('contact_email')->nullable()->after('requires_cv');
                if (!Schema::hasColumn('job_posts', 'contact_phone')) $table->string('contact_phone')->nullable()->after('contact_email');
                if (!Schema::hasColumn('job_posts', 'division_id')) $table->foreignId('division_id')->nullable()->after('upazila_id')->constrained()->nullOnDelete();
            });
        }

        // Marketplace updates
        if (Schema::hasTable('marketplace_posts')) {
            Schema::table('marketplace_posts', function (Blueprint $table) {
                if (!Schema::hasColumn('marketplace_posts', 'division_id')) $table->foreignId('division_id')->nullable()->after('category_id')->constrained()->nullOnDelete();
                if (!Schema::hasColumn('marketplace_posts', 'district_id')) $table->foreignId('district_id')->nullable()->after('division_id')->constrained()->nullOnDelete();
            });
        }

        // Medical Facility updates
        if (Schema::hasTable('medical_facilities')) {
            Schema::table('medical_facilities', function (Blueprint $table) {
                if (!Schema::hasColumn('medical_facilities', 'division_id')) $table->foreignId('division_id')->nullable()->after('id')->constrained()->nullOnDelete();
                if (!Schema::hasColumn('medical_facilities', 'district_id')) $table->foreignId('district_id')->nullable()->after('division_id')->constrained()->nullOnDelete();
            });
        }

        // Notice updates
        if (Schema::hasTable('notices')) {
            Schema::table('notices', function (Blueprint $table) {
                if (!Schema::hasColumn('notices', 'division_id')) $table->foreignId('division_id')->nullable()->after('id')->constrained()->nullOnDelete();
                if (!Schema::hasColumn('notices', 'upazila_id')) $table->foreignId('upazila_id')->nullable()->after('district_id')->constrained()->nullOnDelete();
            });
        }

        // Service updates
        if (Schema::hasTable('service_entries')) {
            Schema::table('service_entries', function (Blueprint $table) {
                if (!Schema::hasColumn('service_entries', 'division_id')) $table->foreignId('division_id')->nullable()->after('category_id')->constrained()->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};

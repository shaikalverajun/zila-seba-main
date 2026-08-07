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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->unique()->after('email');
            $table->foreignId('district_id')->nullable()->constrained()->nullOnDelete()->after('phone');
            $table->foreignId('upazila_id')->nullable()->constrained()->nullOnDelete()->after('district_id');
            $table->string('user_type')->default('user')->after('upazila_id'); // admin, moderator, merchant, user
            $table->string('profile_image')->nullable()->after('user_type');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['district_id']);
            $table->dropForeign(['upazila_id']);
            $table->dropColumn(['phone', 'district_id', 'upazila_id', 'user_type', 'profile_image']);
        });
    }
};

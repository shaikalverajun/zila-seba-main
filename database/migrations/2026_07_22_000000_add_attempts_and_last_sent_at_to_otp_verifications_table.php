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
        Schema::table('otp_verifications', function (Blueprint $table) {
            if (!Schema::hasColumn('otp_verifications', 'attempts')) {
                $table->integer('attempts')->default(0)->after('code');
            }
            if (!Schema::hasColumn('otp_verifications', 'last_sent_at')) {
                $table->timestamp('last_sent_at')->nullable()->after('expires_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('otp_verifications', function (Blueprint $table) {
            if (Schema::hasColumn('otp_verifications', 'attempts')) {
                $table->dropColumn('attempts');
            }
            if (Schema::hasColumn('otp_verifications', 'last_sent_at')) {
                $table->dropColumn('last_sent_at');
            }
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('withdraw_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('withdraw_requests', 'transaction_id')) {
                $table->string('transaction_id')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('withdraw_requests', 'admin_note')) {
                $table->text('admin_note')->nullable()->after('transaction_id');
            }
            if (!Schema::hasColumn('withdraw_requests', 'processing_until')) {
                $table->timestamp('processing_until')->nullable()->after('admin_note');
            }
            if (!Schema::hasColumn('withdraw_requests', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('processing_until');
            }
            if (!Schema::hasColumn('withdraw_requests', 'rejected_at')) {
                $table->timestamp('rejected_at')->nullable()->after('approved_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('withdraw_requests', function (Blueprint $table) {
            $cols = ['transaction_id', 'admin_note', 'processing_until', 'approved_at', 'rejected_at'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('withdraw_requests', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};

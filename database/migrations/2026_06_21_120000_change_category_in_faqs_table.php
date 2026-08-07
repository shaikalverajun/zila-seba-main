<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('faqs', function (Blueprint $table) {
            $table->string('category')->default('general')->change();
        });

        // Update existing bKash related FAQs to 'payments'
        DB::table('faqs')
            ->where('question', 'like', '%বিকাশ%')
            ->orWhere('question', 'like', '%bKash%')
            ->orWhere('answer', 'like', '%বিকাশ%')
            ->orWhere('answer', 'like', '%bKash%')
            ->update(['category' => 'payments']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Set the ones changed back to general if they don't fit enum
        DB::table('faqs')
            ->whereNotIn('category', ['general', 'marketplace', 'blood', 'merchant'])
            ->update(['category' => 'general']);

        Schema::table('faqs', function (Blueprint $table) {
            $table->enum('category', ['general', 'marketplace', 'blood', 'merchant'])->default('general')->change();
        });
    }
};

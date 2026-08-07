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
        Schema::create('merchant_guideline_versions', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('version');
            $table->text('changelog')->nullable();
            $table->json('guidelines_snapshot');
            $table->boolean('require_reacceptance')->default(false);
            $table->timestamps();
        });

        Schema::create('merchant_guideline_acceptances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('status')->default('accepted');
            $table->unsignedInteger('version');
            $table->date('accepted_date');
            $table->time('accepted_time');
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('merchant_guideline_acceptances');
        Schema::dropIfExists('merchant_guideline_versions');
    }
};

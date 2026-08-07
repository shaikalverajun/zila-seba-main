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
        Schema::create('marketplace_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_bn')->nullable();
            $table->string('icon')->nullable();
            $table->timestamps();
        });

        Schema::create('marketplace_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('marketplace_categories')->cascadeOnDelete();
            $table->foreignId('upazila_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->decimal('price', 12, 2);
            $table->enum('type', ['buy', 'sell', 'rent']);
            $table->boolean('is_negotiable')->default(false);
            $table->enum('status', ['pending', 'active', 'sold', 'expired'])->default('pending');
            $table->unsignedBigInteger('views_count')->default(0);
            $table->timestamps();
        });

        Schema::create('marketplace_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('marketplace_post_id')->constrained()->cascadeOnDelete();
            $table->string('image_path');
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketplace_images');
        Schema::dropIfExists('marketplace_posts');
        Schema::dropIfExists('marketplace_categories');
    }
};

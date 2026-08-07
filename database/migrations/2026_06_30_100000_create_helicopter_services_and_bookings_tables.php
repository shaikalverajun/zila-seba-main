<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Helicopters Fleet Table
        Schema::create('helicopters', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('image')->nullable();
            $table->string('capacity');
            $table->string('speed');
            $table->string('range');
            $table->string('price');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Helicopter Services Table
        Schema::create('helicopter_services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. Helicopter Bookings Table
        Schema::create('helicopter_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('trip_type');
            $table->string('pickup_location')->nullable();
            $table->string('destination')->nullable();
            $table->string('current_location')->nullable();
            $table->string('travel_date')->nullable();
            $table->string('travel_time')->nullable();
            $table->integer('passengers')->default(1);
            $table->string('helicopter_type');
            $table->string('purpose');
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('mobile');
            $table->text('special_request')->nullable();
            $table->string('status')->default('pending'); // pending, confirmed, cancelled, completed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('helicopter_bookings');
        Schema::dropIfExists('helicopter_services');
        Schema::dropIfExists('helicopters');
    }
};

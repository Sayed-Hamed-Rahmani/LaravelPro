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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('listing_type', ['rent', 'sale'])->default('rent');
            $table->enum('availability_status', ['available', 'rented', 'sold'])->default('available');
            $table->boolean('is_active')->default(true);
            $table->string('district')->nullable();
            $table->string('address');
            $table->decimal('price', 14, 2)->default(0);
            $table->decimal('deposit_amount', 14, 2)->nullable();
            $table->unsignedInteger('bedrooms')->default(1);
            $table->unsignedInteger('bathrooms')->default(1);
            $table->unsignedInteger('area_sq_m')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('description')->nullable();
            $table->string('owner_name');
            $table->string('owner_phone');
            $table->string('owner_whatsapp')->nullable();
            $table->string('image_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};

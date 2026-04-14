<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('floor_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('house_type_id')->constrained()->cascadeOnDelete();
            $table->string('variant_name');
            $table->string('image_path', 500);
            $table->json('rooms')->nullable();
            $table->unsignedInteger('sqft_min')->nullable();
            $table->unsignedInteger('sqft_max')->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->index('house_type_id', 'idx_floor_plans_house_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('floor_plans');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('house_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('thumbnail', 500)->nullable();
            $table->unsignedInteger('min_sqft')->default(600);
            $table->unsignedInteger('max_sqft')->default(5000);
            $table->unsignedTinyInteger('default_rooms')->default(3);
            $table->unsignedTinyInteger('default_bathrooms')->default(2);
            $table->unsignedTinyInteger('floors')->default(1);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'sort_order'], 'idx_house_types_active_sort');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('house_types');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_formulas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained();
            $table->foreignId('house_type_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('quantity_per_sqft', 10, 4);
            $table->string('notes', 500)->nullable();
            $table->timestamps();

            $table->unique(['material_id', 'house_type_id'], 'uq_material_formula');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_formulas');
    }
};

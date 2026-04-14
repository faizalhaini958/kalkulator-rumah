<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained();
            $table->foreignId('state_id')->constrained();
            $table->decimal('price_per_unit', 10, 2);
            $table->date('effective_date');
            $table->timestamps();

            $table->index(
                ['material_id', 'state_id', 'effective_date'],
                'idx_material_prices_lookup'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_prices');
    }
};

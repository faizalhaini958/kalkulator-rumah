<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cost_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('state_id')->constrained();
            $table->foreignId('cost_category_id')->constrained();
            $table->foreignId('house_type_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('rate_per_sqft', 10, 2);
            $table->date('effective_date');
            $table->timestamps();

            $table->index(
                ['state_id', 'cost_category_id', 'house_type_id', 'effective_date'],
                'idx_cost_rates_lookup'
            );
            $table->unique(
                ['state_id', 'cost_category_id', 'house_type_id', 'effective_date'],
                'uq_cost_rates_composite'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cost_rates');
    }
};

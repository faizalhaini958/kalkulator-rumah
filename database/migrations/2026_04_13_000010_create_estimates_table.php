<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estimates', function (Blueprint $table) {
            $table->id();
            $table->string('session_id', 100);
            $table->foreignId('house_type_id')->constrained();
            $table->foreignId('state_id')->constrained();
            $table->unsignedInteger('built_up_sqft');
            $table->unsignedTinyInteger('floors')->default(1);
            $table->decimal('lot_width', 8, 2)->nullable();
            $table->decimal('lot_depth', 8, 2)->nullable();
            $table->decimal('total_cost', 12, 2);
            $table->json('cost_breakdown');
            $table->json('material_breakdown');
            $table->timestamp('created_at')->useCurrent();

            $table->index(
                ['house_type_id', 'state_id', 'created_at'],
                'idx_estimates_analytics'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estimates');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contractors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('state_id')->constrained()->cascadeOnDelete();
            $table->string('company_name');
            $table->string('registration_no', 100)->nullable();
            $table->string('phone', 15);
            $table->string('whatsapp', 15)->nullable();
            $table->string('email')->nullable();
            $table->string('district');
            $table->string('postcode', 5);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('bio')->nullable();
            $table->string('logo')->nullable();
            $table->json('specializations')->nullable();
            $table->string('status', 20)->default('pending');
            $table->timestamps();

            $table->index(['state_id', 'status']);
            $table->index('postcode');
            $table->index(['latitude', 'longitude']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contractors');
    }
};

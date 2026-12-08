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
        Schema::create('esim_destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('country_code', 3)->nullable(); // ISO country code
            $table->string('flag_url')->nullable();
            $table->decimal('price_per_day', 8, 2);
            $table->string('currency', 3)->default('USD');
            $table->string('coverage_info')->nullable(); // e.g., "40+ countries" for regions
            $table->enum('type', ['country', 'region', 'global'])->default('country');
            $table->integer('countries_count')->nullable();
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_best_value')->default(false);
            $table->integer('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('esim_destinations');
    }
};

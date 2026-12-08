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
        Schema::create('esim_bundles', function (Blueprint $table) {
            $table->id();
            $table->string('bundle_name')->unique(); // e.g., 'esim_1GB_7D_NL_V2'
            $table->string('description')->nullable();
            $table->decimal('data_amount_gb', 8, 2)->nullable(); // Data in GB
            $table->integer('validity_days')->nullable();
            $table->json('countries')->nullable(); // Array of country codes covered
            $table->string('region')->nullable(); // e.g., 'Europe', 'Global', 'Kenya'
            $table->decimal('price', 10, 2); // Cost from eSIM Go
            $table->string('price_currency', 3)->default('USD');
            $table->decimal('retail_price', 10, 2)->nullable(); // Our selling price
            $table->string('retail_currency', 3)->default('USD');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_popular')->default(false);
            $table->text('features')->nullable(); // JSON of features
            $table->integer('display_order')->default(0);
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();

            $table->index(['is_active', 'region']);
            $table->index('bundle_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('esim_bundles');
    }
};

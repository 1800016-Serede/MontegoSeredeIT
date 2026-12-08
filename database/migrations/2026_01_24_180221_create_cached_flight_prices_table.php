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
        Schema::create('cached_flight_prices', function (Blueprint $table) {
            $table->id();
            $table->string('origin_city_code'); // e.g., 'NBO' for Nairobi
            $table->string('destination_city_code'); // e.g., 'UKA' for Ukunda
            $table->string('origin_city_name'); // e.g., 'Nairobi'
            $table->string('destination_city_name'); // e.g., 'Ukunda'
            $table->string('country_code'); // e.g., 'KE' for Kenya
            $table->decimal('price', 10, 2); // Cached price from Duffel API
            $table->string('currency', 3); // e.g., 'KES'
            $table->string('airline_code')->nullable(); // e.g., 'KQ' for Kenya Airways
            $table->string('airline_name')->nullable();
            $table->integer('flight_duration')->nullable(); // in minutes
            $table->string('image_url')->nullable(); // Destination image URL
            $table->string('geolocation_region')->default('global'); // 'kenya', 'global', etc.
            $table->integer('priority')->default(0); // For ordering recommendations
            $table->timestamp('cached_at'); // When this price was cached
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['origin_city_code', 'destination_city_code'], 'cached_flight_prices_origin_dest_idx');
            $table->index(['geolocation_region', 'priority'], 'cached_flight_prices_region_priority_idx');
            $table->index('cached_at', 'cached_flight_prices_cached_at_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cached_flight_prices');
    }
};

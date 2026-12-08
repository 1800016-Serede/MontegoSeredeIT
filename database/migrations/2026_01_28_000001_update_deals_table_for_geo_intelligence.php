<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds geo-intelligence fields to the deals table for dynamic, location-based recommendations.
     */
    public function up(): void
    {
        Schema::table('deals', function (Blueprint $table) {
            // Geolocation fields for user-based filtering
            if (!Schema::hasColumn('deals', 'geolocation_region')) {
                $table->string('geolocation_region', 50)->default('global')->after('to_code');
            }
            if (!Schema::hasColumn('deals', 'origin_country')) {
                $table->string('origin_country', 2)->nullable()->after('geolocation_region');
            }
            if (!Schema::hasColumn('deals', 'dest_country')) {
                $table->string('dest_country', 2)->nullable()->after('origin_country');
            }
            
            // Viator integration for images
            if (!Schema::hasColumn('deals', 'viator_destination_id')) {
                $table->string('viator_destination_id')->nullable()->after('dest_country');
            }
            if (!Schema::hasColumn('deals', 'viator_image_url')) {
                $table->string('viator_image_url', 500)->nullable()->after('viator_destination_id');
            }
            
            // Duffel integration for live pricing
            if (!Schema::hasColumn('deals', 'cached_price')) {
                $table->decimal('cached_price', 10, 2)->nullable()->after('price');
            }
            if (!Schema::hasColumn('deals', 'cached_currency')) {
                $table->string('cached_currency', 3)->default('USD')->after('cached_price');
            }
            if (!Schema::hasColumn('deals', 'last_price_check')) {
                $table->timestamp('last_price_check')->nullable()->after('cached_currency');
            }
            if (!Schema::hasColumn('deals', 'price_fetch_failed')) {
                $table->boolean('price_fetch_failed')->default(false)->after('last_price_check');
            }
            
            // Global featured flag (shows regardless of user location)
            if (!Schema::hasColumn('deals', 'is_global_featured')) {
                $table->boolean('is_global_featured')->default(false)->after('is_featured');
            }
            
            // Coordinates for distance-based calculations
            if (!Schema::hasColumn('deals', 'origin_lat')) {
                $table->decimal('origin_lat', 10, 7)->nullable()->after('is_global_featured');
            }
            if (!Schema::hasColumn('deals', 'origin_lng')) {
                $table->decimal('origin_lng', 10, 7)->nullable()->after('origin_lat');
            }
            if (!Schema::hasColumn('deals', 'dest_lat')) {
                $table->decimal('dest_lat', 10, 7)->nullable()->after('origin_lng');
            }
            if (!Schema::hasColumn('deals', 'dest_lng')) {
                $table->decimal('dest_lng', 10, 7)->nullable()->after('dest_lat');
            }
            
            // Indexes for geo-based queries
            if (!Schema::hasColumn('deals', 'geolocation_region')) {
                $table->index('geolocation_region');
            }
            if (!Schema::hasColumn('deals', 'origin_country')) {
                $table->index('origin_country');
            }
            $table->index(['geolocation_region', 'is_active']);
            $table->index(['from_code', 'to_code']);
            if (!Schema::hasColumn('deals', 'last_price_check')) {
                $table->index('last_price_check');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('deals', function (Blueprint $table) {
            $table->dropIndex(['geolocation_region']);
            $table->dropIndex(['origin_country']);
            $table->dropIndex(['geolocation_region', 'is_active']);
            $table->dropIndex(['from_code', 'to_code']);
            $table->dropIndex(['last_price_check']);
            
            $table->dropColumn([
                'geolocation_region',
                'origin_country',
                'dest_country',
                'viator_destination_id',
                'viator_image_url',
                'cached_price',
                'cached_currency',
                'last_price_check',
                'price_fetch_failed',
                'is_global_featured',
                'origin_lat',
                'origin_lng',
                'dest_lat',
                'dest_lng',
            ]);
        });
    }
};

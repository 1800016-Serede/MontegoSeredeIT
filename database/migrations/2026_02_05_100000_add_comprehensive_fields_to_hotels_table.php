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
        Schema::table('hotels', function (Blueprint $table) {
            // Basic Information
            if (!Schema::hasColumn('hotels', 'hotel_type')) {
                $table->string('hotel_type', 50)->nullable()->after('name'); // boutique, resort, business, budget, apartment
            }
            if (!Schema::hasColumn('hotels', 'brand_chain')) {
                $table->string('brand_chain', 100)->nullable()->after('hotel_type');
            }
            if (!Schema::hasColumn('hotels', 'slug')) {
                $table->string('slug')->nullable()->unique()->after('name');
            }

            // Location & Geodata
            if (!Schema::hasColumn('hotels', 'full_address')) {
                $table->string('full_address', 500)->nullable()->after('location');
            }
            if (!Schema::hasColumn('hotels', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('country');
            }
            if (!Schema::hasColumn('hotels', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
            if (!Schema::hasColumn('hotels', 'nearest_airport_code')) {
                $table->string('nearest_airport_code', 10)->nullable()->after('longitude');
            }
            if (!Schema::hasColumn('hotels', 'postal_code')) {
                $table->string('postal_code', 20)->nullable()->after('full_address');
            }

            // Media Gallery
            if (!Schema::hasColumn('hotels', 'featured_image')) {
                $table->string('featured_image', 500)->nullable()->after('images');
            }
            if (!Schema::hasColumn('hotels', 'video_url')) {
                $table->string('video_url', 500)->nullable()->after('featured_image');
            }

            // Inventory & Pricing
            if (!Schema::hasColumn('hotels', 'room_types')) {
                $table->json('room_types')->nullable()->after('total_rooms');
                // Structure: [{name: "Deluxe", capacity_adults: 2, capacity_children: 1, price: 150, description: "..."}]
            }
            if (!Schema::hasColumn('hotels', 'check_in_time')) {
                $table->time('check_in_time')->nullable()->after('room_types');
            }
            if (!Schema::hasColumn('hotels', 'check_out_time')) {
                $table->time('check_out_time')->nullable()->after('check_in_time');
            }
            if (!Schema::hasColumn('hotels', 'minimum_nights')) {
                $table->unsignedTinyInteger('minimum_nights')->default(1)->after('check_out_time');
            }

            // Amenities - Property-wide and In-room
            if (!Schema::hasColumn('hotels', 'property_amenities')) {
                $table->json('property_amenities')->nullable()->after('amenities');
                // pool, gym, spa, wifi, restaurant, bar, parking, airport_shuttle, etc.
            }
            if (!Schema::hasColumn('hotels', 'room_amenities')) {
                $table->json('room_amenities')->nullable()->after('property_amenities');
                // ac, minibar, safe, balcony, workspace, tv, coffee_maker, etc.
            }

            // Contact & Policies
            if (!Schema::hasColumn('hotels', 'contact_email')) {
                $table->string('contact_email', 255)->nullable()->after('room_amenities');
            }
            if (!Schema::hasColumn('hotels', 'contact_phone')) {
                $table->string('contact_phone', 50)->nullable()->after('contact_email');
            }
            if (!Schema::hasColumn('hotels', 'website_url')) {
                $table->string('website_url', 500)->nullable()->after('contact_phone');
            }
            if (!Schema::hasColumn('hotels', 'cancellation_policy')) {
                $table->enum('cancellation_policy', ['flexible', 'moderate', 'strict', 'non_refundable'])->default('moderate')->after('website_url');
            }
            if (!Schema::hasColumn('hotels', 'pet_policy')) {
                $table->boolean('pet_policy')->default(false)->after('cancellation_policy');
            }
            if (!Schema::hasColumn('hotels', 'smoking_policy')) {
                $table->boolean('smoking_policy')->default(false)->after('pet_policy');
            }

            // Status & Visibility
            if (!Schema::hasColumn('hotels', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('is_manual');
            }
            if (!Schema::hasColumn('hotels', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('is_featured');
            }
            if (!Schema::hasColumn('hotels', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('is_active');
            }

            // Add indexes for common queries
            if (!Schema::hasIndex('hotels', 'hotels_hotel_type_index')) {
                $table->index('hotel_type');
            }
            if (!Schema::hasIndex('hotels', 'hotels_is_featured_index')) {
                $table->index('is_featured');
            }
            if (!Schema::hasIndex('hotels', 'hotels_nearest_airport_code_index')) {
                $table->index('nearest_airport_code');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $columns = [
                'hotel_type', 'brand_chain', 'slug', 'full_address', 'postal_code',
                'latitude', 'longitude', 'nearest_airport_code',
                'featured_image', 'video_url',
                'room_types', 'check_in_time', 'check_out_time', 'minimum_nights',
                'property_amenities', 'room_amenities',
                'contact_email', 'contact_phone', 'website_url',
                'cancellation_policy', 'pet_policy', 'smoking_policy',
                'is_featured', 'is_active', 'verified_at'
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('hotels', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

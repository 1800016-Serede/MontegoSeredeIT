<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Comprehensive car rental fields for Kenyan market
     */
    public function up(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            // Vehicle Specifications
            $table->enum('car_category', [
                'economy', 'compact', 'midsize', 'fullsize', 'luxury', 'premium',
                'suv', 'suv_4x4', 'van', 'minibus', 'pickup', 'convertible'
            ])->default('economy')->after('model');
            $table->string('sipp_code', 4)->nullable()->after('car_category'); // SIPP code for API compatibility
            $table->integer('engine_capacity_cc')->nullable()->after('fuel_type'); // Engine capacity in cc
            $table->string('color')->nullable()->after('engine_capacity_cc');
            
            // Capacity & Features
            $table->integer('doors')->default(4)->after('seats');
            $table->string('luggage_capacity')->nullable()->after('doors'); // e.g., "2 Large, 1 Small"
            $table->integer('large_bags')->default(2)->after('luggage_capacity');
            $table->integer('small_bags')->default(1)->after('large_bags');
            $table->json('amenities')->nullable()->after('features'); // AC, GPS, Bluetooth, Roof Rack, Child Seat, etc.
            
            // Location & Availability
            $table->unsignedBigInteger('city_id')->nullable()->after('location');
            $table->string('city_name')->nullable()->after('city_id');
            $table->string('branch_name')->nullable()->after('city_name'); // e.g., "JKIA Airport", "Westlands"
            $table->string('branch_address')->nullable()->after('branch_name');
            $table->decimal('latitude', 10, 7)->nullable()->after('branch_address');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->string('nearest_airport_code', 10)->nullable()->after('longitude');
            $table->json('pickup_locations')->nullable()->after('nearest_airport_code'); // Multiple pickup points
            $table->json('dropoff_locations')->nullable()->after('pickup_locations'); // Multiple dropoff points
            $table->boolean('airport_pickup')->default(false)->after('dropoff_locations');
            $table->boolean('hotel_delivery')->default(false)->after('airport_pickup');
            
            // Pricing & Policies
            $table->decimal('weekly_rate', 10, 2)->nullable()->after('daily_rate');
            $table->decimal('monthly_rate', 10, 2)->nullable()->after('weekly_rate');
            $table->decimal('weekly_discount_percent', 5, 2)->nullable()->after('monthly_rate'); // e.g., 10.00 for 10%
            $table->decimal('monthly_discount_percent', 5, 2)->nullable()->after('weekly_discount_percent');
            $table->decimal('security_deposit', 10, 2)->nullable()->after('monthly_discount_percent');
            $table->string('deposit_currency', 3)->default('KES')->after('security_deposit');
            $table->boolean('mpesa_deposit_accepted')->default(true)->after('deposit_currency');
            $table->enum('mileage_policy', ['unlimited', 'limited'])->default('unlimited')->after('mpesa_deposit_accepted');
            $table->integer('daily_mileage_limit')->nullable()->after('mileage_policy'); // km per day if limited
            $table->decimal('excess_mileage_rate', 8, 2)->nullable()->after('daily_mileage_limit'); // rate per km over limit
            $table->integer('minimum_rental_days')->default(1)->after('excess_mileage_rate');
            $table->integer('minimum_driver_age')->default(21)->after('minimum_rental_days');
            $table->integer('minimum_license_years')->default(1)->after('minimum_driver_age');
            
            // Chauffeur/Driver Options (Kenya specific)
            $table->boolean('chauffeur_available')->default(false)->after('minimum_license_years');
            $table->decimal('chauffeur_daily_rate', 10, 2)->nullable()->after('chauffeur_available');
            $table->boolean('self_drive_available')->default(true)->after('chauffeur_daily_rate');
            $table->boolean('cross_border_allowed')->default(false)->after('self_drive_available');
            $table->json('allowed_countries')->nullable()->after('cross_border_allowed'); // Countries allowed for cross-border
            
            // Insurance & Documentation (Hidden/Admin fields)
            $table->string('license_plate')->nullable()->after('allowed_countries');
            $table->string('vin_number')->nullable()->after('license_plate');
            $table->string('insurance_provider')->nullable()->after('vin_number');
            $table->string('insurance_policy_number')->nullable()->after('insurance_provider');
            $table->date('insurance_expiry')->nullable()->after('insurance_policy_number');
            $table->date('inspection_expiry')->nullable()->after('insurance_expiry');
            $table->enum('insurance_type', ['basic', 'comprehensive', 'full_coverage'])->default('comprehensive')->after('inspection_expiry');
            
            // Media
            $table->string('featured_image')->nullable()->after('images');
            $table->json('exterior_images')->nullable()->after('featured_image');
            $table->json('interior_images')->nullable()->after('exterior_images');
            $table->string('video_url')->nullable()->after('interior_images');
            
            // Status & Availability
            $table->boolean('is_active')->default(true)->after('video_url');
            $table->boolean('is_featured')->default(false)->after('is_active');
            $table->enum('availability_status', ['available', 'rented', 'maintenance', 'reserved'])->default('available')->after('is_featured');
            $table->date('available_from')->nullable()->after('availability_status');
            $table->date('available_until')->nullable()->after('available_from');
            
            // Additional Info
            $table->text('rental_terms')->nullable()->after('available_until');
            $table->text('pickup_instructions')->nullable()->after('rental_terms');
            $table->string('contact_phone')->nullable()->after('pickup_instructions');
            $table->string('contact_email')->nullable()->after('contact_phone');
            $table->string('contact_whatsapp')->nullable()->after('contact_email');
            
            // Indexes
            $table->index('car_category');
            $table->index('nearest_airport_code');
            $table->index('availability_status');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->dropIndex(['car_category']);
            $table->dropIndex(['nearest_airport_code']);
            $table->dropIndex(['availability_status']);
            $table->dropIndex(['is_active']);
            
            $table->dropColumn([
                'car_category', 'sipp_code', 'engine_capacity_cc', 'color',
                'doors', 'luggage_capacity', 'large_bags', 'small_bags', 'amenities',
                'city_id', 'city_name', 'branch_name', 'branch_address', 'latitude', 'longitude',
                'nearest_airport_code', 'pickup_locations', 'dropoff_locations', 'airport_pickup', 'hotel_delivery',
                'weekly_rate', 'monthly_rate', 'weekly_discount_percent', 'monthly_discount_percent',
                'security_deposit', 'deposit_currency', 'mpesa_deposit_accepted',
                'mileage_policy', 'daily_mileage_limit', 'excess_mileage_rate',
                'minimum_rental_days', 'minimum_driver_age', 'minimum_license_years',
                'chauffeur_available', 'chauffeur_daily_rate', 'self_drive_available',
                'cross_border_allowed', 'allowed_countries',
                'license_plate', 'vin_number', 'insurance_provider', 'insurance_policy_number',
                'insurance_expiry', 'inspection_expiry', 'insurance_type',
                'featured_image', 'exterior_images', 'interior_images', 'video_url',
                'is_active', 'is_featured', 'availability_status', 'available_from', 'available_until',
                'rental_terms', 'pickup_instructions', 'contact_phone', 'contact_email', 'contact_whatsapp'
            ]);
        });
    }
};

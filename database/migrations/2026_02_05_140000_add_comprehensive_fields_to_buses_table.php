<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Comprehensive bus/route fields for Busbud-ready integration
     */
    public function up(): void
    {
        Schema::table('buses', function (Blueprint $table) {
            // ========== 1. VEHICLE & OPERATOR DETAILS ==========
            // 'operator' already exists as string
            if (!Schema::hasColumn('buses', 'operator_name')) {
                $table->string('operator_name', 255)->nullable()->after('operator');
            }
            
            // Bus Type/Category
            if (!Schema::hasColumn('buses', 'bus_type')) {
                $table->enum('bus_type', [
                    'luxury',
                    'semi_luxury',
                    'executive',
                    'standard',
                    'sleeper',
                    'mini_bus',
                    'shuttle',
                    'double_decker'
                ])->default('standard')->after('name');
            }
            
            // Plate number for tracking
            if (!Schema::hasColumn('buses', 'plate_number')) {
                $table->string('plate_number', 50)->nullable();
            }
            
            // Amenities JSON array
            if (!Schema::hasColumn('buses', 'amenities')) {
                $table->json('amenities')->nullable();
            }
            
            // ========== 2. ROUTE & LOGISTICS ==========
            // Origin
            if (!Schema::hasColumn('buses', 'origin_city_id')) {
                $table->unsignedBigInteger('origin_city_id')->nullable();
            }
            if (!Schema::hasColumn('buses', 'origin_city')) {
                $table->string('origin_city', 255)->nullable();
            }
            if (!Schema::hasColumn('buses', 'origin_country_id')) {
                $table->unsignedBigInteger('origin_country_id')->nullable();
            }
            
            // Destination
            if (!Schema::hasColumn('buses', 'destination_city_id')) {
                $table->unsignedBigInteger('destination_city_id')->nullable();
            }
            if (!Schema::hasColumn('buses', 'destination_city')) {
                $table->string('destination_city', 255)->nullable();
            }
            if (!Schema::hasColumn('buses', 'destination_country_id')) {
                $table->unsignedBigInteger('destination_country_id')->nullable();
            }
            
            // Boarding Points (JSON array of stops)
            if (!Schema::hasColumn('buses', 'boarding_points')) {
                $table->json('boarding_points')->nullable();
            }
            
            // Drop-off Points (JSON array)
            if (!Schema::hasColumn('buses', 'dropoff_points')) {
                $table->json('dropoff_points')->nullable();
            }
            
            // Distance
            if (!Schema::hasColumn('buses', 'distance_km')) {
                $table->decimal('distance_km', 8, 2)->nullable();
            }
            
            // ========== 3. SCHEDULE & TIMING ==========
            // Days of operation (JSON array)
            if (!Schema::hasColumn('buses', 'days_of_operation')) {
                $table->json('days_of_operation')->nullable();
            }
            
            // Check-in policy
            if (!Schema::hasColumn('buses', 'checkin_policy')) {
                $table->string('checkin_policy', 255)->nullable();
            }
            
            // Duration in minutes for precision
            if (!Schema::hasColumn('buses', 'duration_minutes')) {
                $table->integer('duration_minutes')->nullable();
            }
            
            // ========== 4. PRICING & INVENTORY ==========
            // Currency
            if (!Schema::hasColumn('buses', 'currency_id')) {
                $table->unsignedBigInteger('currency_id')->nullable();
            }
            if (!Schema::hasColumn('buses', 'currency_code')) {
                $table->string('currency_code', 10)->default('KES');
            }
            
            // VIP/Executive price
            if (!Schema::hasColumn('buses', 'vip_price')) {
                $table->decimal('vip_price', 10, 2)->nullable();
            }
            
            // Child fare
            if (!Schema::hasColumn('buses', 'child_price')) {
                $table->decimal('child_price', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('buses', 'child_age_max')) {
                $table->tinyInteger('child_age_max')->default(12);
            }
            
            // Luggage policy
            if (!Schema::hasColumn('buses', 'luggage_policy')) {
                $table->text('luggage_policy')->nullable();
            }
            if (!Schema::hasColumn('buses', 'free_luggage_kg')) {
                $table->integer('free_luggage_kg')->default(15);
            }
            if (!Schema::hasColumn('buses', 'extra_luggage_rate')) {
                $table->decimal('extra_luggage_rate', 8, 2)->nullable();
            }
            
            // ========== 5. SEAT LAYOUT (BUSBUD-READY) ==========
            // Seat layout template
            if (!Schema::hasColumn('buses', 'seat_layout')) {
                $table->enum('seat_layout', [
                    '2x2',      // Standard (4 seats per row)
                    '2x1',      // VIP (3 seats per row)
                    '1x1x1',    // Sleeper
                    '2x2x2',    // Double decker
                    '3x2',      // Mini bus
                    'custom'    // Custom layout
                ])->default('2x2');
            }
            
            // Seat map JSON (detailed seat configuration)
            if (!Schema::hasColumn('buses', 'seat_map')) {
                $table->json('seat_map')->nullable();
            }
            
            // Number of rows
            if (!Schema::hasColumn('buses', 'seat_rows')) {
                $table->tinyInteger('seat_rows')->nullable();
            }
            
            // VIP seats available
            if (!Schema::hasColumn('buses', 'vip_seats')) {
                $table->integer('vip_seats')->default(0);
            }
            
            // ========== 6. PAYMENT & OPERATOR ==========
            // M-Pesa details
            if (!Schema::hasColumn('buses', 'mpesa_till_number')) {
                $table->string('mpesa_till_number', 50)->nullable();
            }
            if (!Schema::hasColumn('buses', 'mpesa_paybill')) {
                $table->string('mpesa_paybill', 50)->nullable();
            }
            if (!Schema::hasColumn('buses', 'mpesa_account_name')) {
                $table->string('mpesa_account_name', 100)->nullable();
            }
            
            // Bank details
            if (!Schema::hasColumn('buses', 'bank_name')) {
                $table->string('bank_name', 100)->nullable();
            }
            if (!Schema::hasColumn('buses', 'bank_account')) {
                $table->string('bank_account', 50)->nullable();
            }
            
            // Use global payment gateway?
            if (!Schema::hasColumn('buses', 'use_global_gateway')) {
                $table->boolean('use_global_gateway')->default(true);
            }
            
            // ========== 7. CONTACT & OPERATIONAL ==========
            if (!Schema::hasColumn('buses', 'contact_phone')) {
                $table->string('contact_phone', 50)->nullable();
            }
            if (!Schema::hasColumn('buses', 'contact_email')) {
                $table->string('contact_email', 255)->nullable();
            }
            if (!Schema::hasColumn('buses', 'contact_whatsapp')) {
                $table->string('contact_whatsapp', 50)->nullable();
            }
            if (!Schema::hasColumn('buses', 'booking_office')) {
                $table->string('booking_office', 500)->nullable();
            }
            
            // ========== 8. API & TRACKING ==========
            if (!Schema::hasColumn('buses', 'is_manual')) {
                $table->boolean('is_manual')->default(true);
            }
            if (!Schema::hasColumn('buses', 'api_id')) {
                $table->string('api_id', 100)->nullable();
            }
            if (!Schema::hasColumn('buses', 'provider_id')) {
                $table->string('provider_id', 100)->nullable();
            }
            
            // Featured/Status
            if (!Schema::hasColumn('buses', 'is_featured')) {
                $table->boolean('is_featured')->default(false);
            }
            if (!Schema::hasColumn('buses', 'featured_order')) {
                $table->integer('featured_order')->default(0);
            }
            
            // Images
            if (!Schema::hasColumn('buses', 'interior_images')) {
                $table->json('interior_images')->nullable();
            }
            if (!Schema::hasColumn('buses', 'exterior_images')) {
                $table->json('exterior_images')->nullable();
            }
            
            // Terms and policies
            if (!Schema::hasColumn('buses', 'cancellation_policy')) {
                $table->text('cancellation_policy')->nullable();
            }
            if (!Schema::hasColumn('buses', 'refund_policy')) {
                $table->text('refund_policy')->nullable();
            }
            
            // Rating
            if (!Schema::hasColumn('buses', 'rating')) {
                $table->decimal('rating', 3, 2)->nullable();
            }
            if (!Schema::hasColumn('buses', 'reviews_count')) {
                $table->integer('reviews_count')->default(0);
            }
            
            // Indexes
            $table->index('bus_type');
            $table->index('origin_city');
            $table->index('destination_city');
            $table->index('is_featured');
            $table->index(['origin_city', 'destination_city']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('buses', function (Blueprint $table) {
            $columns = [
                'operator_name',
                'bus_type',
                'plate_number',
                'amenities',
                'origin_city_id',
                'origin_city',
                'origin_country_id',
                'destination_city_id',
                'destination_city',
                'destination_country_id',
                'boarding_points',
                'dropoff_points',
                'distance_km',
                'days_of_operation',
                'checkin_policy',
                'duration_minutes',
                'currency_id',
                'currency_code',
                'vip_price',
                'child_price',
                'child_age_max',
                'luggage_policy',
                'free_luggage_kg',
                'extra_luggage_rate',
                'seat_layout',
                'seat_map',
                'seat_rows',
                'vip_seats',
                'mpesa_till_number',
                'mpesa_paybill',
                'mpesa_account_name',
                'bank_name',
                'bank_account',
                'use_global_gateway',
                'contact_phone',
                'contact_email',
                'contact_whatsapp',
                'booking_office',
                'is_manual',
                'api_id',
                'provider_id',
                'is_featured',
                'featured_order',
                'interior_images',
                'exterior_images',
                'cancellation_policy',
                'refund_policy',
                'rating',
                'reviews_count',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('buses', $column)) {
                    $table->dropColumn($column);
                }
            }
            
            // Drop indexes
            $table->dropIndex(['bus_type']);
            $table->dropIndex(['origin_city']);
            $table->dropIndex(['destination_city']);
            $table->dropIndex(['is_featured']);
            $table->dropIndex(['origin_city', 'destination_city']);
        });
    }
};

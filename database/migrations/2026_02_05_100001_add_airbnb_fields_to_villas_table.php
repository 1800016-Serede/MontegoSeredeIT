<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations - Add Airbnb-specific fields to villas table
     */
    public function up(): void
    {
        Schema::table('villas', function (Blueprint $table) {
            // Host/Contact Information
            if (!Schema::hasColumn('villas', 'host_name')) {
                $table->string('host_name', 100)->nullable()->after('agent_id');
            }
            if (!Schema::hasColumn('villas', 'contact_email')) {
                $table->string('contact_email')->nullable()->after('host_name');
            }
            if (!Schema::hasColumn('villas', 'contact_phone')) {
                $table->string('contact_phone', 50)->nullable()->after('contact_email');
            }
            
            // Address details
            if (!Schema::hasColumn('villas', 'full_address')) {
                $table->string('full_address', 500)->nullable()->after('location');
            }
            if (!Schema::hasColumn('villas', 'postal_code')) {
                $table->string('postal_code', 20)->nullable()->after('full_address');
            }
            if (!Schema::hasColumn('villas', 'nearest_airport_code')) {
                $table->string('nearest_airport_code', 10)->nullable()->after('longitude');
            }
            
            // Property specifications
            if (!Schema::hasColumn('villas', 'beds')) {
                $table->unsignedTinyInteger('beds')->nullable()->after('bathrooms');
            }
            if (!Schema::hasColumn('villas', 'property_size')) {
                $table->unsignedInteger('property_size')->nullable()->after('beds'); // in sq ft or sq m
            }
            if (!Schema::hasColumn('villas', 'property_size_unit')) {
                $table->enum('property_size_unit', ['sqft', 'sqm'])->default('sqft')->after('property_size');
            }
            
            // Booking rules
            if (!Schema::hasColumn('villas', 'minimum_nights')) {
                $table->unsignedTinyInteger('minimum_nights')->default(1)->after('price');
            }
            if (!Schema::hasColumn('villas', 'maximum_nights')) {
                $table->unsignedSmallInteger('maximum_nights')->nullable()->after('minimum_nights');
            }
            if (!Schema::hasColumn('villas', 'check_in_time')) {
                $table->time('check_in_time')->nullable()->after('maximum_nights');
            }
            if (!Schema::hasColumn('villas', 'check_out_time')) {
                $table->time('check_out_time')->nullable()->after('check_in_time');
            }
            
            // Fees
            if (!Schema::hasColumn('villas', 'cleaning_fee')) {
                $table->decimal('cleaning_fee', 10, 2)->nullable()->after('price');
            }
            if (!Schema::hasColumn('villas', 'service_fee_percent')) {
                $table->decimal('service_fee_percent', 5, 2)->nullable()->after('cleaning_fee');
            }
            if (!Schema::hasColumn('villas', 'security_deposit')) {
                $table->decimal('security_deposit', 10, 2)->nullable()->after('service_fee_percent');
            }
            
            // Policies
            if (!Schema::hasColumn('villas', 'cancellation_policy')) {
                $table->enum('cancellation_policy', ['flexible', 'moderate', 'strict', 'non_refundable'])->default('moderate')->after('check_out_time');
            }
            if (!Schema::hasColumn('villas', 'house_rules')) {
                $table->json('house_rules')->nullable()->after('cancellation_policy');
            }
            if (!Schema::hasColumn('villas', 'pet_policy')) {
                $table->boolean('pet_policy')->default(false)->after('house_rules');
            }
            if (!Schema::hasColumn('villas', 'smoking_policy')) {
                $table->boolean('smoking_policy')->default(false)->after('pet_policy');
            }
            if (!Schema::hasColumn('villas', 'party_policy')) {
                $table->boolean('party_policy')->default(false)->after('smoking_policy');
            }
            
            // Availability
            if (!Schema::hasColumn('villas', 'instant_book')) {
                $table->boolean('instant_book')->default(false)->after('is_active');
            }
            
            // Media
            if (!Schema::hasColumn('villas', 'featured_image')) {
                $table->string('featured_image', 500)->nullable()->after('images');
            }
            if (!Schema::hasColumn('villas', 'video_url')) {
                $table->string('video_url', 500)->nullable()->after('featured_image');
            }
            
            // Neighborhood/Location info
            if (!Schema::hasColumn('villas', 'neighborhood_description')) {
                $table->text('neighborhood_description')->nullable()->after('description');
            }
            if (!Schema::hasColumn('villas', 'getting_around')) {
                $table->text('getting_around')->nullable()->after('neighborhood_description');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('villas', function (Blueprint $table) {
            $columns = [
                'host_name', 'contact_email', 'contact_phone',
                'full_address', 'postal_code', 'nearest_airport_code',
                'beds', 'property_size', 'property_size_unit',
                'minimum_nights', 'maximum_nights', 'check_in_time', 'check_out_time',
                'cleaning_fee', 'service_fee_percent', 'security_deposit',
                'cancellation_policy', 'house_rules', 'pet_policy', 'smoking_policy', 'party_policy',
                'instant_book', 'featured_image', 'video_url',
                'neighborhood_description', 'getting_around'
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('villas', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

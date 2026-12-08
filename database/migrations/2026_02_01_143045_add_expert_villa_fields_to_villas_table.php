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
        Schema::table('villas', function (Blueprint $table) {
            // Property type (villa, airbnb, apartment, etc.)
            if (!Schema::hasColumn('villas', 'property_type')) {
                $table->string('property_type', 50)->default('villa')->after('name');
            }
            
            // Rating and reviews
            if (!Schema::hasColumn('villas', 'rating')) {
                $table->decimal('rating', 3, 1)->default(0)->after('price');
            }
            if (!Schema::hasColumn('villas', 'review_count')) {
                $table->unsignedInteger('review_count')->default(0)->after('rating');
            }
            
            // Trip.Best style fields
            if (!Schema::hasColumn('villas', 'saved_count')) {
                $table->unsignedInteger('saved_count')->default(0)->after('review_count');
            }
            if (!Schema::hasColumn('villas', 'highlights')) {
                $table->json('highlights')->nullable()->after('amenities');
            }
            if (!Schema::hasColumn('villas', 'ranking')) {
                $table->unsignedInteger('ranking')->nullable()->after('saved_count');
            }
            if (!Schema::hasColumn('villas', 'badge_text')) {
                $table->string('badge_text', 100)->nullable()->after('ranking');
            }
            
            // Agent/Expert who posted
            if (!Schema::hasColumn('villas', 'agent_id')) {
                $table->unsignedBigInteger('agent_id')->nullable()->after('provider_id');
            }
            
            // Status and visibility
            if (!Schema::hasColumn('villas', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('is_manual');
            }
            if (!Schema::hasColumn('villas', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('is_featured');
            }
            
            // Location details
            if (!Schema::hasColumn('villas', 'city')) {
                $table->string('city', 100)->nullable()->after('location');
            }
            if (!Schema::hasColumn('villas', 'country')) {
                $table->string('country', 100)->nullable()->after('city');
            }
            if (!Schema::hasColumn('villas', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('country');
            }
            if (!Schema::hasColumn('villas', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
            
            // Bedrooms/Bathrooms
            if (!Schema::hasColumn('villas', 'bedrooms')) {
                $table->unsignedTinyInteger('bedrooms')->nullable()->after('max_guests');
            }
            if (!Schema::hasColumn('villas', 'bathrooms')) {
                $table->unsignedTinyInteger('bathrooms')->nullable()->after('bedrooms');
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
                'property_type', 'rating', 'review_count', 'saved_count', 
                'highlights', 'ranking', 'badge_text', 'agent_id', 
                'is_featured', 'is_active', 'city', 'country', 
                'latitude', 'longitude', 'bedrooms', 'bathrooms'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('villas', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

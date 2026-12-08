<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Comprehensive tour fields matching Viator/GetYourGuide style listings
     */
    public function up(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            // ========== 1. EXPERIENCE IDENTITY ==========
            // Tour title - already exists as 'name' or 'title'
            
            // Tour Type/Category (enum for common types)
            if (!Schema::hasColumn('tours', 'tour_type')) {
                $table->enum('tour_type', [
                    'walking_tour',
                    'safari',
                    'day_trip',
                    'multi_day',
                    'food_drink',
                    'adventure',
                    'cultural',
                    'private_tour',
                    'group_tour',
                    'water_activity',
                    'wildlife',
                    'city_tour',
                    'photography',
                    'wellness',
                    'nightlife',
                    'workshop',
                    'other'
                ])->nullable()->after('type');
            }
            
            // Duration fields
            if (!Schema::hasColumn('tours', 'duration_value')) {
                $table->decimal('duration_value', 5, 1)->nullable()->after('duration');
            }
            if (!Schema::hasColumn('tours', 'duration_unit')) {
                $table->enum('duration_unit', ['hours', 'days', 'minutes'])->default('hours')->after('duration_value');
            }
            
            // Languages offered (JSON array)
            // 'languages' column already exists
            
            // ========== 2. LOCATION & LOGISTICS ==========
            if (!Schema::hasColumn('tours', 'city_id')) {
                $table->unsignedBigInteger('city_id')->nullable()->after('city');
            }
            
            // Meeting point
            if (!Schema::hasColumn('tours', 'meeting_point')) {
                $table->string('meeting_point', 500)->nullable()->after('location');
            }
            if (!Schema::hasColumn('tours', 'meeting_point_lat')) {
                $table->decimal('meeting_point_lat', 10, 7)->nullable();
            }
            if (!Schema::hasColumn('tours', 'meeting_point_lng')) {
                $table->decimal('meeting_point_lng', 10, 7)->nullable();
            }
            if (!Schema::hasColumn('tours', 'meeting_point_instructions')) {
                $table->text('meeting_point_instructions')->nullable();
            }
            
            // Pickup
            if (!Schema::hasColumn('tours', 'pickup_available')) {
                $table->boolean('pickup_available')->default(false);
            }
            if (!Schema::hasColumn('tours', 'pickup_areas')) {
                $table->text('pickup_areas')->nullable();
            }
            if (!Schema::hasColumn('tours', 'pickup_time')) {
                $table->string('pickup_time', 100)->nullable();
            }
            
            // End point
            if (!Schema::hasColumn('tours', 'end_point')) {
                $table->string('end_point', 500)->nullable();
            }
            if (!Schema::hasColumn('tours', 'ends_at_meeting_point')) {
                $table->boolean('ends_at_meeting_point')->default(true);
            }
            
            // ========== 3. ITINERARY (JSON) ==========
            if (!Schema::hasColumn('tours', 'itinerary')) {
                $table->json('itinerary')->nullable(); // Array of stops with name, description, duration, admission_included
            }
            
            // ========== 4. INCLUSIONS & EXCLUSIONS ==========
            // 'inclusions' already exists
            if (!Schema::hasColumn('tours', 'exclusions')) {
                $table->json('exclusions')->nullable();
            }
            if (!Schema::hasColumn('tours', 'what_to_bring')) {
                $table->json('what_to_bring')->nullable();
            }
            if (!Schema::hasColumn('tours', 'accessibility_info')) {
                $table->text('accessibility_info')->nullable();
            }
            
            // ========== 5. PRICING & AVAILABILITY ==========
            // Base price already exists as 'price'
            
            // Pricing tiers
            if (!Schema::hasColumn('tours', 'adult_price')) {
                $table->decimal('adult_price', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('tours', 'child_price')) {
                $table->decimal('child_price', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('tours', 'child_age_min')) {
                $table->tinyInteger('child_age_min')->default(3);
            }
            if (!Schema::hasColumn('tours', 'child_age_max')) {
                $table->tinyInteger('child_age_max')->default(12);
            }
            if (!Schema::hasColumn('tours', 'infant_free')) {
                $table->boolean('infant_free')->default(true);
            }
            if (!Schema::hasColumn('tours', 'infant_age_max')) {
                $table->tinyInteger('infant_age_max')->default(2);
            }
            
            // Group/Private pricing
            if (!Schema::hasColumn('tours', 'private_tour_available')) {
                $table->boolean('private_tour_available')->default(false);
            }
            if (!Schema::hasColumn('tours', 'private_tour_price')) {
                $table->decimal('private_tour_price', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('tours', 'group_discount_percent')) {
                $table->decimal('group_discount_percent', 5, 2)->nullable();
            }
            if (!Schema::hasColumn('tours', 'group_discount_min_size')) {
                $table->tinyInteger('group_discount_min_size')->nullable();
            }
            
            // Travelers limits
            if (!Schema::hasColumn('tours', 'min_travelers')) {
                $table->tinyInteger('min_travelers')->default(1);
            }
            if (!Schema::hasColumn('tours', 'max_travelers')) {
                // max_group_size already exists, but let's add max_travelers for clarity
                $table->tinyInteger('max_travelers')->nullable();
            }
            
            // Booking policies
            if (!Schema::hasColumn('tours', 'instant_confirmation')) {
                $table->boolean('instant_confirmation')->default(true);
            }
            if (!Schema::hasColumn('tours', 'free_cancellation')) {
                $table->boolean('free_cancellation')->default(false);
            }
            if (!Schema::hasColumn('tours', 'cancellation_policy')) {
                $table->text('cancellation_policy')->nullable();
            }
            if (!Schema::hasColumn('tours', 'cancellation_hours')) {
                $table->integer('cancellation_hours')->default(24);
            }
            
            // Availability
            if (!Schema::hasColumn('tours', 'available_days')) {
                $table->json('available_days')->nullable(); // e.g., ["monday", "tuesday", "wednesday"]
            }
            if (!Schema::hasColumn('tours', 'departure_times')) {
                $table->json('departure_times')->nullable(); // e.g., ["08:00", "14:00"]
            }
            if (!Schema::hasColumn('tours', 'blackout_dates')) {
                $table->json('blackout_dates')->nullable();
            }
            if (!Schema::hasColumn('tours', 'seasonal_availability')) {
                $table->string('seasonal_availability', 255)->nullable(); // e.g., "Year-round" or "June - September"
            }
            
            // ========== 6. MEDIA & TRUST ==========
            // 'image' and 'images' already exist
            if (!Schema::hasColumn('tours', 'hero_image')) {
                $table->string('hero_image', 500)->nullable();
            }
            if (!Schema::hasColumn('tours', 'gallery_images')) {
                $table->json('gallery_images')->nullable();
            }
            if (!Schema::hasColumn('tours', 'video_url')) {
                $table->string('video_url', 500)->nullable();
            }
            
            // Physical intensity
            if (!Schema::hasColumn('tours', 'physical_intensity')) {
                $table->enum('physical_intensity', ['easy', 'moderate', 'strenuous', 'extreme'])->default('moderate');
            }
            
            // Additional trust factors
            if (!Schema::hasColumn('tours', 'age_restriction')) {
                $table->string('age_restriction', 100)->nullable();
            }
            if (!Schema::hasColumn('tours', 'fitness_level')) {
                $table->string('fitness_level', 255)->nullable();
            }
            if (!Schema::hasColumn('tours', 'weather_dependent')) {
                $table->boolean('weather_dependent')->default(false);
            }
            if (!Schema::hasColumn('tours', 'wheelchair_accessible')) {
                $table->boolean('wheelchair_accessible')->default(false);
            }
            if (!Schema::hasColumn('tours', 'stroller_accessible')) {
                $table->boolean('stroller_accessible')->default(false);
            }
            if (!Schema::hasColumn('tours', 'service_animals_allowed')) {
                $table->boolean('service_animals_allowed')->default(true);
            }
            
            // ========== CONTACT & OPERATIONAL ==========
            if (!Schema::hasColumn('tours', 'contact_phone')) {
                $table->string('contact_phone', 50)->nullable();
            }
            if (!Schema::hasColumn('tours', 'contact_email')) {
                $table->string('contact_email', 255)->nullable();
            }
            if (!Schema::hasColumn('tours', 'contact_whatsapp')) {
                $table->string('contact_whatsapp', 50)->nullable();
            }
            if (!Schema::hasColumn('tours', 'operator_name')) {
                $table->string('operator_name', 255)->nullable();
            }
            if (!Schema::hasColumn('tours', 'operator_license')) {
                $table->string('operator_license', 100)->nullable();
            }
            
            // Featured/Status
            if (!Schema::hasColumn('tours', 'is_featured')) {
                $table->boolean('is_featured')->default(false);
            }
            if (!Schema::hasColumn('tours', 'featured_order')) {
                $table->integer('featured_order')->default(0);
            }
            
            // SEO
            if (!Schema::hasColumn('tours', 'slug')) {
                $table->string('slug', 500)->nullable();
            }
            if (!Schema::hasColumn('tours', 'meta_title')) {
                $table->string('meta_title', 255)->nullable();
            }
            if (!Schema::hasColumn('tours', 'meta_description')) {
                $table->text('meta_description')->nullable();
            }
            
            // Additional notes
            if (!Schema::hasColumn('tours', 'special_requirements')) {
                $table->text('special_requirements')->nullable();
            }
            if (!Schema::hasColumn('tours', 'covid_safety_measures')) {
                $table->text('covid_safety_measures')->nullable();
            }
            
            // Indexes
            $table->index('tour_type');
            $table->index('physical_intensity');
            $table->index('is_featured');
            $table->index(['pickup_available']);
            $table->index(['instant_confirmation']);
            $table->index(['free_cancellation']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            $columns = [
                'tour_type',
                'duration_value',
                'duration_unit',
                'city_id',
                'meeting_point',
                'meeting_point_lat',
                'meeting_point_lng',
                'meeting_point_instructions',
                'pickup_available',
                'pickup_areas',
                'pickup_time',
                'end_point',
                'ends_at_meeting_point',
                'itinerary',
                'exclusions',
                'what_to_bring',
                'accessibility_info',
                'adult_price',
                'child_price',
                'child_age_min',
                'child_age_max',
                'infant_free',
                'infant_age_max',
                'private_tour_available',
                'private_tour_price',
                'group_discount_percent',
                'group_discount_min_size',
                'min_travelers',
                'max_travelers',
                'instant_confirmation',
                'free_cancellation',
                'cancellation_policy',
                'cancellation_hours',
                'available_days',
                'departure_times',
                'blackout_dates',
                'seasonal_availability',
                'hero_image',
                'gallery_images',
                'video_url',
                'physical_intensity',
                'age_restriction',
                'fitness_level',
                'weather_dependent',
                'wheelchair_accessible',
                'stroller_accessible',
                'service_animals_allowed',
                'contact_phone',
                'contact_email',
                'contact_whatsapp',
                'operator_name',
                'operator_license',
                'is_featured',
                'featured_order',
                'slug',
                'meta_title',
                'meta_description',
                'special_requirements',
                'covid_safety_measures',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('tours', $column)) {
                    $table->dropColumn($column);
                }
            }
            
            // Drop indexes
            $table->dropIndex(['tour_type']);
            $table->dropIndex(['physical_intensity']);
            $table->dropIndex(['is_featured']);
            $table->dropIndex(['pickup_available']);
            $table->dropIndex(['instant_confirmation']);
            $table->dropIndex(['free_cancellation']);
        });
    }
};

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
            // Add rating column (decimal 2,1 for values like 4.5, 4.8)
            if (!Schema::hasColumn('hotels', 'rating')) {
                $table->decimal('rating', 2, 1)->nullable()->after('stars');
            }
            
            // Add review_count column
            if (!Schema::hasColumn('hotels', 'review_count')) {
                $table->unsignedInteger('review_count')->default(0)->after('rating');
            }
            
            // Add city_name column (extracted from location)
            if (!Schema::hasColumn('hotels', 'city_name')) {
                $table->string('city_name', 100)->nullable()->after('location');
            }
            
            // Add city_code column (IATA code like NYC, LON, NBO)
            if (!Schema::hasColumn('hotels', 'city_code')) {
                $table->string('city_code', 10)->nullable()->after('city_name');
            }
            
            // Add country column
            if (!Schema::hasColumn('hotels', 'country')) {
                $table->string('country', 100)->nullable()->after('city_code');
            }
            
            // Add aliases column for alternative names
            if (!Schema::hasColumn('hotels', 'aliases')) {
                $table->text('aliases')->nullable()->after('country');
            }
            
            // Add index for city_code for faster lookups
            $table->index('city_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropIndex(['city_code']);
            
            if (Schema::hasColumn('hotels', 'rating')) {
                $table->dropColumn('rating');
            }
            if (Schema::hasColumn('hotels', 'review_count')) {
                $table->dropColumn('review_count');
            }
            if (Schema::hasColumn('hotels', 'city_name')) {
                $table->dropColumn('city_name');
            }
            if (Schema::hasColumn('hotels', 'city_code')) {
                $table->dropColumn('city_code');
            }
            if (Schema::hasColumn('hotels', 'country')) {
                $table->dropColumn('country');
            }
            if (Schema::hasColumn('hotels', 'aliases')) {
                $table->dropColumn('aliases');
            }
        });
    }
};

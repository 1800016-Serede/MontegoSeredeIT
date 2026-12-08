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
        // Promotions table - stores all available promotions
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique(); // Promo code like NEWUSER10, WEEKEND5
            $table->string('title'); // Display title like "10% off"
            $table->string('description'); // Short description like "Hotels & Homes"
            $table->text('long_description')->nullable(); // Detailed T&C
            $table->string('button_text')->default('Claim');
            $table->string('icon')->default('gift'); // Icon name for display
            $table->string('color')->default('primary'); // Color theme
            
            // Discount configuration
            $table->enum('discount_type', ['percentage', 'fixed'])->default('percentage');
            $table->decimal('discount_value', 10, 2); // 10 for 10% or 50 for $50 off
            $table->decimal('min_booking_amount', 10, 2)->nullable(); // Minimum booking to apply
            $table->decimal('max_discount_amount', 10, 2)->nullable(); // Cap on discount
            
            // Eligibility rules
            $table->boolean('new_users_only')->default(false); // Only for users with 0 bookings
            $table->boolean('requires_login')->default(true); // Must be logged in to claim
            $table->integer('usage_limit_per_user')->default(1); // How many times each user can use
            $table->integer('total_usage_limit')->nullable(); // Total claims allowed (null = unlimited)
            $table->integer('total_claimed')->default(0); // Track total claims
            
            // Applicable to
            $table->json('applicable_services')->nullable(); // ['hotels', 'tours', 'flights'] etc.
            $table->json('applicable_destinations')->nullable(); // Specific city codes
            
            // Validity
            $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_until')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('display_order')->default(0); // Order on promo cards
            
            $table->timestamps();
            
            $table->index(['is_active', 'display_order']);
            $table->index(['valid_from', 'valid_until']);
        });
        
        // User promotions - tracks claimed and used promotions per user
        Schema::create('user_promotions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('promotion_id')->constrained()->onDelete('cascade');
            $table->timestamp('claimed_at');
            $table->timestamp('used_at')->nullable();
            $table->foreignId('booking_id')->nullable(); // Link to booking where it was applied
            $table->decimal('discount_applied', 10, 2)->nullable(); // Actual discount amount
            $table->integer('times_used')->default(0);
            $table->timestamps();
            
            $table->unique(['user_id', 'promotion_id']);
            $table->index(['user_id', 'claimed_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_promotions');
        Schema::dropIfExists('promotions');
    }
};

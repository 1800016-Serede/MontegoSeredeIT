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
        Schema::create('agent_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Starter, Pro, Enterprise
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('best_for')->nullable(); // "New Airbnb hosts", "Full-time Villa/Car owners", etc.
            
            // Pricing
            $table->decimal('monthly_price', 10, 2)->default(0);
            $table->decimal('yearly_price', 10, 2)->default(0);
            $table->string('currency', 3)->default('KES');
            
            // Listing Limits
            $table->integer('max_listings')->default(2); // -1 for unlimited
            $table->integer('max_hotels')->default(0);
            $table->integer('max_cars')->default(0);
            $table->integer('max_tours')->default(0);
            $table->integer('max_flights')->default(0);
            $table->integer('max_cruises')->default(0);
            $table->integer('max_buses')->default(0);
            
            // Commission Rate (percentage)
            $table->decimal('commission_rate', 5, 2)->default(15.00); // e.g., 15%, 10%, 5%
            
            // Features (JSON for flexibility)
            $table->json('features')->nullable(); // ["Featured Badge", "Analytics", "API Access", etc.]
            
            // Feature Flags
            $table->boolean('has_featured_badge')->default(false);
            $table->boolean('has_analytics')->default(false);
            $table->boolean('has_api_access')->default(false);
            $table->boolean('has_account_manager')->default(false);
            $table->boolean('has_priority_support')->default(false);
            $table->boolean('has_instant_payouts')->default(false);
            
            // Plan Status
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false); // Show as recommended
            $table->boolean('is_free')->default(false);
            $table->integer('sort_order')->default(0);
            
            // Trial
            $table->integer('trial_days')->default(0); // 0 = no trial
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agent_plans');
    }
};

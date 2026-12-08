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
        Schema::create('agent_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained()->onDelete('cascade');
            $table->foreignId('agent_plan_id')->constrained()->onDelete('cascade');
            
            // Subscription Details
            $table->string('billing_cycle')->default('monthly'); // monthly, yearly
            $table->decimal('price', 10, 2); // price at time of subscription
            $table->string('currency', 3)->default('KES');
            
            // Dates
            $table->timestamp('starts_at');
            $table->timestamp('ends_at')->nullable();
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamp('canceled_at')->nullable();
            $table->timestamp('paused_at')->nullable();
            
            // Status
            $table->enum('status', [
                'active',
                'trialing',
                'past_due',
                'canceled',
                'paused',
                'expired'
            ])->default('active');
            
            // Auto-renewal
            $table->boolean('auto_renew')->default(true);
            
            // Payment Gateway References
            $table->string('stripe_subscription_id')->nullable();
            $table->string('pesapal_subscription_id')->nullable();
            $table->string('paypal_subscription_id')->nullable();
            $table->string('mpesa_subscription_id')->nullable();
            
            // Payment Method
            $table->string('payment_method')->nullable(); // stripe, pesapal, mpesa, wallet
            
            // Notes
            $table->text('cancellation_reason')->nullable();
            $table->text('admin_notes')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['agent_id', 'status']);
            $table->index('ends_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agent_subscriptions');
    }
};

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
        Schema::table('agents', function (Blueprint $table) {
            // Business/Billing Information
            $table->string('business_name')->nullable()->after('company');
            $table->string('vat_pin_number')->nullable()->after('business_name'); // KRA PIN for Kenya
            $table->string('billing_address')->nullable()->after('vat_pin_number');
            $table->string('billing_city')->nullable()->after('billing_address');
            $table->string('billing_country')->nullable()->after('billing_city');
            $table->string('billing_postal_code')->nullable()->after('billing_country');
            $table->string('invoicing_email')->nullable()->after('billing_postal_code');
            
            // Current Plan Reference (denormalized for quick access)
            $table->foreignId('current_plan_id')->nullable()->after('invoicing_email')
                ->constrained('agent_plans')->nullOnDelete();
            $table->timestamp('subscription_starts_at')->nullable()->after('current_plan_id');
            $table->timestamp('subscription_ends_at')->nullable()->after('subscription_starts_at');
            $table->enum('subscription_status', [
                'active', 'trialing', 'past_due', 'canceled', 'paused', 'expired', 'none'
            ])->default('none')->after('subscription_ends_at');
            
            // Default Payment Method
            $table->string('default_payment_method')->nullable()->after('subscription_status');
            $table->string('stripe_customer_id')->nullable()->after('default_payment_method');
            $table->string('pesapal_customer_id')->nullable()->after('stripe_customer_id');
            
            // M-Pesa Details
            $table->string('mpesa_phone_number')->nullable()->after('pesapal_customer_id');
            
            // Indexes
            $table->index('current_plan_id');
            $table->index('subscription_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agents', function (Blueprint $table) {
            $table->dropForeign(['current_plan_id']);
            $table->dropIndex(['current_plan_id']);
            $table->dropIndex(['subscription_status']);
            
            $table->dropColumn([
                'business_name',
                'vat_pin_number',
                'billing_address',
                'billing_city',
                'billing_country',
                'billing_postal_code',
                'invoicing_email',
                'current_plan_id',
                'subscription_starts_at',
                'subscription_ends_at',
                'subscription_status',
                'default_payment_method',
                'stripe_customer_id',
                'pesapal_customer_id',
                'mpesa_phone_number'
            ]);
        });
    }
};

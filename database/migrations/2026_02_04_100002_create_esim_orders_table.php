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
        Schema::create('esim_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_reference')->unique(); // From eSIM Go
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('esim_bundle_id')->nullable()->constrained('esim_bundles')->nullOnDelete();
            $table->string('bundle_name'); // Store bundle name directly
            $table->integer('quantity')->default(1);
            $table->string('iccid')->nullable(); // eSIM ICCID after creation
            $table->string('matching_id')->nullable(); // For eSIM activation matching
            $table->string('smdp_address')->nullable(); // SM-DP+ server address
            $table->text('activation_code')->nullable(); // For manual activation
            $table->text('qr_code_url')->nullable(); // URL or base64 QR code
            $table->enum('status', [
                'pending',
                'processing',
                'completed',
                'failed',
                'refunded',
                'expired'
            ])->default('pending');
            $table->enum('esim_status', [
                'created',
                'installed',
                'active',
                'depleted',
                'expired',
                'revoked'
            ])->nullable();
            $table->decimal('amount_paid', 10, 2);
            $table->string('currency', 3)->default('USD');
            $table->string('payment_method')->nullable();
            $table->string('payment_reference')->nullable();
            $table->string('customer_email');
            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();
            $table->text('notes')->nullable();
            $table->json('api_response')->nullable(); // Store full API response
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('iccid');
            $table->index('customer_email');
            $table->index('order_reference');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('esim_orders');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('montego_orders', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('firebase_id');
            $table->string('payment_status')->nullable()->after('payment_method');
            $table->string('mpesa_checkout_request_id')->nullable()->index()->after('payment_status');
            $table->string('mpesa_merchant_request_id')->nullable()->after('mpesa_checkout_request_id');
            $table->string('mpesa_receipt_number')->nullable()->after('mpesa_merchant_request_id');
            $table->string('mpesa_phone_number')->nullable()->after('mpesa_receipt_number');
            $table->string('mpesa_transaction_date')->nullable()->after('mpesa_phone_number');
            $table->json('payment_meta')->nullable()->after('mpesa_transaction_date');
            $table->timestamp('paid_at')->nullable()->after('payment_meta');
        });
    }

    public function down(): void
    {
        Schema::table('montego_orders', function (Blueprint $table) {
            $table->dropColumn([
                'payment_method',
                'payment_status',
                'mpesa_checkout_request_id',
                'mpesa_merchant_request_id',
                'mpesa_receipt_number',
                'mpesa_phone_number',
                'mpesa_transaction_date',
                'payment_meta',
                'paid_at',
            ]);
        });
    }
};
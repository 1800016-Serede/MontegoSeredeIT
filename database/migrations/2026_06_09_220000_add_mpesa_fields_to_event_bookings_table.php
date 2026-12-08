<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('event_bookings', function (Blueprint $table) {
            $table->string('payment_status')->nullable()->after('payment_reference');
            $table->string('mpesa_receipt_number')->nullable()->after('payment_status');

            $table->index('mpesa_receipt_number');
            $table->index('payment_status');
        });
    }

    public function down(): void
    {
        Schema::table('event_bookings', function (Blueprint $table) {
            $table->dropIndex(['mpesa_receipt_number']);
            $table->dropIndex(['payment_status']);

            $table->dropColumn(['payment_status', 'mpesa_receipt_number']);
        });
    }
};
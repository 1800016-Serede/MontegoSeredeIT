<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_payment_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_booking_id')->nullable();
            $table->foreign('event_booking_id')->references('id')->on('event_bookings')->onDelete('set null');
            $table->string('booking_ref')->nullable();
            $table->string('provider');                     // mpesa, equity, card
            $table->string('direction');                    // outbound (request), inbound (callback)
            $table->string('endpoint')->nullable();
            $table->json('request_payload')->nullable();
            $table->json('response_payload')->nullable();
            $table->string('transaction_id')->nullable();
            $table->string('status')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->index(['event_booking_id', 'provider']);
            $table->index('transaction_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_payment_logs');
    }
};

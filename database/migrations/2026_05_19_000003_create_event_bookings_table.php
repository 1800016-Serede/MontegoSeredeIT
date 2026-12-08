<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_bookings', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('booking_ref')->unique();        // MM-YYYY-XXXXXXX

            // Relations
            $table->unsignedBigInteger('event_id');
            $table->foreign('event_id')->references('id')->on('events')->onDelete('restrict');
            $table->unsignedBigInteger('ticket_tier_id');
            $table->foreign('ticket_tier_id')->references('id')->on('ticket_tiers')->onDelete('restrict');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');

            // Attendee details
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone');
            $table->string('id_number')->nullable();

            // Booking details
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 12, 2);
            $table->decimal('total_amount', 12, 2);
            $table->string('currency', 10)->default('KES');

            // Payment
            $table->string('payment_method')->nullable();   // mpesa, equity, card
            $table->string('payment_reference')->nullable();
            $table->string('status')->default('pending');   // pending, confirmed, cancelled, refunded

            // E-ticket
            $table->string('qr_code_path')->nullable();
            $table->string('pdf_ticket_path')->nullable();

            // Gate check-in
            $table->boolean('ticket_used')->default(false);
            $table->timestamp('checked_in_at')->nullable();
            $table->unsignedBigInteger('checked_in_by')->nullable();
            $table->foreign('checked_in_by')->references('id')->on('users')->onDelete('set null');

            // Admin flags
            $table->boolean('refund_requested')->default(false);
            $table->timestamp('refunded_at')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['status', 'event_id']);
            $table->index('booking_ref');
            $table->index('email');
            $table->index('payment_reference');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_bookings');
    }
};

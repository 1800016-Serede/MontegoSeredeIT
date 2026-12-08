<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('generic_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code')->unique(); // MM-GEN-{8 uppercase hex chars}

            // Relations
            $table->unsignedBigInteger('event_id');
            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
            $table->unsignedBigInteger('tier_id');
            $table->foreign('tier_id')->references('id')->on('ticket_tiers')->onDelete('restrict');

            // Ticket details
            $table->string('label'); // e.g. "Sponsor Batch", "Walk-in Regular"
            $table->unsignedInteger('max_uses'); // total allowed scans
            $table->unsignedInteger('used_count')->default(0); // current scans
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable(); // internal admin notes

            $table->timestamps();

            $table->index(['event_id', 'is_active']);
            $table->index('ticket_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('generic_tickets');
    }
};

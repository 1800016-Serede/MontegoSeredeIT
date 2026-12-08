<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_tiers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
            $table->string('name');                         // e.g. "Early Bird", "VIP", "General"
            $table->text('description')->nullable();
            $table->json('inclusions')->nullable();         // array of what's included
            $table->decimal('price', 12, 2);
            $table->string('currency', 10)->default('KES');
            $table->unsignedInteger('capacity');            // total seats for this tier
            $table->unsignedInteger('tickets_sold')->default(0);
            $table->unsignedInteger('max_per_order')->default(10);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['event_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_tiers');
    }
};

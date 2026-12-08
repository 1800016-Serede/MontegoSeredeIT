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
        Schema::create('email_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Identifier like 'booking_confirmation'
            $table->string('label'); // Display name like 'Booking Confirmation'
            $table->string('subject'); // Email subject line
            $table->longText('body'); // HTML body with placeholders
            $table->text('description')->nullable(); // Admin notes about the template
            $table->json('available_placeholders')->nullable(); // List of placeholders available
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_templates');
    }
};

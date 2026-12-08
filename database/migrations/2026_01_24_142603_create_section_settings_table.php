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
        Schema::create('section_settings', function (Blueprint $table) {
            $table->id();
            $table->string('page'); // 'index', 'about', 'destination', etc.
            $table->string('section'); // 'destinations', 'benefits', 'trending', 'about', 'experts', 'clients', 'testimonial'
            $table->string('key'); // 'title', 'description', 'image', 'bg_image'
            $table->text('value')->nullable(); // text content
            $table->string('type')->default('text'); // 'text', 'image', 'html'
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            // Add indexes for better performance
            $table->index(['page', 'section']);
            $table->unique(['page', 'section', 'key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('section_settings');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category'); // sports, travel, music, networking, corporate
            $table->text('description')->nullable();
            $table->text('short_description')->nullable();
            $table->string('venue');
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->dateTime('start_date');
            $table->dateTime('end_date')->nullable();
            $table->string('organiser')->nullable();
            $table->string('organiser_email')->nullable();
            $table->string('thumbnail')->nullable();   // card thumbnail
            $table->string('banner')->nullable();       // hero banner on detail page
            $table->json('gallery')->nullable();
            $table->json('what_to_expect')->nullable(); // array of bullet points
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->timestamps();

            $table->index(['is_active', 'start_date']);
            $table->index('category');
            $table->index('slug');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};

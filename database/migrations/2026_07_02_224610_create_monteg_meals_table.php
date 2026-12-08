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
        Schema::create('montego_meals', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category')->default('Mains');
            $table->decimal('price', 10, 2);
            $table->string('delivery_price')->nullable();
            $table->integer('delivery_minutes')->default(30);
            $table->string('restaurant')->default('Montego Foods');
            $table->text('description')->nullable();
            $table->text('image_url')->nullable();
            $table->string('cuisine_tag')->nullable();
            $table->boolean('available')->default(true);
            $table->boolean('featured')->default(false);
            $table->string('firebase_id')->nullable()->unique();
            $table->timestamps();
            $table->index('available');
            $table->index('featured');
            $table->index('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('montego_meals');
    }
};

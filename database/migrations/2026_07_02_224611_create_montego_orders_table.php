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
        Schema::create('montego_orders', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('customer_phone')->nullable();
            $table->integer('item_count')->default(0);
            $table->decimal('total', 10, 2);
            $table->string('status')->default('pending'); // pending, completed, cancelled
            $table->json('items')->nullable(); // Array of ordered meals
            $table->text('notes')->nullable();
            $table->string('firebase_id')->nullable()->unique();
            $table->timestamps();
            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('montego_orders');
    }
};

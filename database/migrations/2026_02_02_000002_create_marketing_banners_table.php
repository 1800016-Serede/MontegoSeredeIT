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
        Schema::create('marketing_banners', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Internal name for admin reference
            $table->string('title'); // Main headline
            $table->text('subtitle')->nullable(); // Secondary text
            $table->json('feature_tags')->nullable(); // Array of feature badges ["App-only Deals", "Easy Trip Planning"]
            $table->string('background_image')->nullable(); // Background/gradient image
            $table->string('side_image')->nullable(); // Right side decorative image
            $table->string('qr_code_image')->nullable(); // QR code for app download
            $table->string('qr_code_text')->nullable(); // Text below QR code
            $table->json('stats')->nullable(); // Stats array [{"value": "1.8M+", "label": "Daily users"}, ...]
            $table->string('app_store_url')->nullable(); // iOS App Store link
            $table->string('google_play_url')->nullable(); // Google Play Store link
            $table->string('cta_text')->nullable(); // Call to action button text
            $table->string('cta_url')->nullable(); // Call to action button URL
            $table->boolean('is_active')->default(false);
            $table->integer('display_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketing_banners');
    }
};

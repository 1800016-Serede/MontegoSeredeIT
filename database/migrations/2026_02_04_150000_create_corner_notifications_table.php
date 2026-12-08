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
        Schema::create('corner_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Internal name for identification');
            $table->enum('type', ['flash_deal', 'social_proof', 'promo', 'info'])->default('info');
            $table->string('title');
            $table->text('text');
            $table->string('icon')->nullable()->comment('Font Awesome icon class');
            $table->string('image')->nullable()->comment('Image URL for social proof avatar');
            $table->string('discount')->nullable()->comment('Discount badge text e.g., -25%');
            $table->string('promo_code')->nullable();
            $table->string('cta_text')->nullable()->default('Learn More');
            $table->string('cta_link')->nullable();
            $table->integer('display_duration')->default(6000)->comment('Duration in milliseconds');
            $table->integer('priority')->default(0)->comment('Higher = shown first');
            $table->boolean('is_active')->default(true);
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();
            $table->json('target_pages')->nullable()->comment('Specific pages to show on');
            $table->json('excluded_pages')->nullable()->comment('Pages to exclude');
            $table->integer('display_count')->default(0)->comment('Times displayed');
            $table->integer('click_count')->default(0)->comment('Times clicked');
            $table->timestamps();
        });

        // Settings table for notification system configuration
        Schema::create('corner_notification_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('string')->comment('string, boolean, integer, json');
            $table->string('description')->nullable();
            $table->timestamps();
        });

        // Insert default settings
        DB::table('corner_notification_settings')->insert([
            ['key' => 'enabled', 'value' => 'true', 'type' => 'boolean', 'description' => 'Enable/disable all corner notifications', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'display_interval', 'value' => '45000', 'type' => 'integer', 'description' => 'Interval between notifications (ms)', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'initial_delay', 'value' => '5000', 'type' => 'integer', 'description' => 'Delay before first notification (ms)', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'max_visible', 'value' => '2', 'type' => 'integer', 'description' => 'Maximum notifications visible at once', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'social_proof_enabled', 'value' => 'true', 'type' => 'boolean', 'description' => 'Enable simulated social proof notifications', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'social_proof_names', 'value' => '["John","Sarah","Mike","Emma","David","Lisa","Ahmed","Fatima","Chen","Priya","James","Mary","Omar","Grace","Kevin"]', 'type' => 'json', 'description' => 'Names for social proof', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'social_proof_locations', 'value' => '["Nairobi","Mombasa","Dar es Salaam","Kampala","Kigali","Lagos","London","New York","Dubai","Johannesburg"]', 'type' => 'json', 'description' => 'Locations for social proof', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'social_proof_actions', 'value' => '["just booked","is viewing","just purchased","saved to wishlist"]', 'type' => 'json', 'description' => 'Actions for social proof', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('corner_notification_settings');
        Schema::dropIfExists('corner_notifications');
    }
};

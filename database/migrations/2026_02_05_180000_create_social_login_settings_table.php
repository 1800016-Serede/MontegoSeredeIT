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
        Schema::create('social_login_settings', function (Blueprint $table) {
            $table->id();
            $table->string('provider')->unique(); // google, facebook, twitter, etc.
            $table->string('client_id')->nullable();
            $table->text('client_secret')->nullable(); // text for longer secrets
            $table->string('redirect_url')->nullable();
            $table->boolean('is_enabled')->default(false);
            $table->json('scopes')->nullable(); // Optional: store requested scopes
            $table->timestamps();
        });

        // Seed default providers
        DB::table('social_login_settings')->insert([
            [
                'provider' => 'google',
                'client_id' => null,
                'client_secret' => null,
                'is_enabled' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'provider' => 'facebook',
                'client_id' => null,
                'client_secret' => null,
                'is_enabled' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_login_settings');
    }
};

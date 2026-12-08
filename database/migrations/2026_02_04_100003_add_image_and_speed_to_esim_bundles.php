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
        Schema::table('esim_bundles', function (Blueprint $table) {
            $table->string('image_url')->nullable()->after('retail_currency');
            $table->string('speed')->nullable()->after('image_url'); // e.g., "2G, 3G, 4G, 5G"
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('esim_bundles', function (Blueprint $table) {
            $table->dropColumn(['image_url', 'speed']);
        });
    }
};

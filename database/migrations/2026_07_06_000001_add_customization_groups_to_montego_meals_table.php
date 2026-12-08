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
        Schema::table('montego_meals', function (Blueprint $table) {
            if (!Schema::hasColumn('montego_meals', 'customization_groups')) {
                $table->json('customization_groups')->nullable()->after('cuisine_tag');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('montego_meals', function (Blueprint $table) {
            if (Schema::hasColumn('montego_meals', 'customization_groups')) {
                $table->dropColumn('customization_groups');
            }
        });
    }
};

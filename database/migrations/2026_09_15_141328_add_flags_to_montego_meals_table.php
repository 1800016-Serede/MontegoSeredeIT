<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('montego_meals', function (Blueprint $table) {
            if (!Schema::hasColumn('montego_meals', 'most_loved')) {
                $table->boolean('most_loved')->default(false)->after('customization_groups');
            }
            if (!Schema::hasColumn('montego_meals', 'today_offer')) {
                $table->boolean('today_offer')->default(false)->after('most_loved');
            }
            if (!Schema::hasColumn('montego_meals', 'is_new')) {
                $table->boolean('is_new')->default(false)->after('today_offer');
            }
        });
    }

    public function down(): void
    {
        Schema::table('montego_meals', function (Blueprint $table) {
            foreach (['most_loved', 'today_offer', 'is_new'] as $col) {
                if (Schema::hasColumn('montego_meals', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};

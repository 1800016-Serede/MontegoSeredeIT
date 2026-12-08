<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('deals', function (Blueprint $table) {
            if (Schema::hasColumn('deals', 'provider_deal_id')) {
                $table->dropColumn('provider_deal_id');
            }
            if (Schema::hasColumn('deals', 'origin_lat')) {
                $table->dropColumn('origin_lat');
            }
            if (Schema::hasColumn('deals', 'origin_lng')) {
                $table->dropColumn('origin_lng');
            }
            if (Schema::hasColumn('deals', 'dest_lat')) {
                $table->dropColumn('dest_lat');
            }
            if (Schema::hasColumn('deals', 'dest_lng')) {
                $table->dropColumn('dest_lng');
            }
        });
    }

    public function down(): void
    {
        Schema::table('deals', function (Blueprint $table) {
            if (!Schema::hasColumn('deals', 'provider_deal_id')) {
                $table->string('provider_deal_id')->nullable()->after('provider');
            }
            if (!Schema::hasColumn('deals', 'origin_lat')) {
                $table->decimal('origin_lat', 10, 7)->nullable()->after('is_global_featured');
            }
            if (!Schema::hasColumn('deals', 'origin_lng')) {
                $table->decimal('origin_lng', 10, 7)->nullable()->after('origin_lat');
            }
            if (!Schema::hasColumn('deals', 'dest_lat')) {
                $table->decimal('dest_lat', 10, 7)->nullable()->after('origin_lng');
            }
            if (!Schema::hasColumn('deals', 'dest_lng')) {
                $table->decimal('dest_lng', 10, 7)->nullable()->after('dest_lat');
            }
        });
    }
};
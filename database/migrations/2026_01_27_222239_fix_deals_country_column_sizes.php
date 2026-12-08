<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Fix the origin_country and dest_country columns to hold full country names instead of 2-letter codes.
     */
    public function up(): void
    {
        Schema::table('deals', function (Blueprint $table) {
            $table->string('origin_country', 100)->nullable()->change();
            $table->string('dest_country', 100)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('deals', function (Blueprint $table) {
            $table->string('origin_country', 2)->nullable()->change();
            $table->string('dest_country', 2)->nullable()->change();
        });
    }
};

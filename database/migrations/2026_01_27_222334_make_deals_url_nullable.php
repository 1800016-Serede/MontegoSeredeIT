<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Make the url field nullable since we dynamically compute search_url in the model.
     */
    public function up(): void
    {
        Schema::table('deals', function (Blueprint $table) {
            $table->string('url', 500)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('deals', function (Blueprint $table) {
            $table->string('url', 500)->nullable(false)->change();
        });
    }
};

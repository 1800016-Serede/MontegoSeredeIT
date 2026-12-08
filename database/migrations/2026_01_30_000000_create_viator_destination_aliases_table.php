<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('viator_destination_aliases')) {
            Schema::create('viator_destination_aliases', function (Blueprint $table) {
                $table->id();
                // Viator uses a numeric 'destinationId' which may not match the column type exactly
                // Store as a plain integer and avoid strict foreign keys for robustness across environments
                $table->unsignedInteger('viator_destination_id')->index();
                $table->string('alias')->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('viator_destination_aliases');
    }
};
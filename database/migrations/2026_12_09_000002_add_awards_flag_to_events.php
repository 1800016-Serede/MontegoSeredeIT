<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Marks an event as an awards event so the create/edit form can offer the
 * voting setup and the public page can advertise the ballot before the first
 * category exists.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('events', 'has_awards')) {
            return;
        }

        Schema::table('events', function (Blueprint $table) {
            $table->boolean('has_awards')->default(false)->after('is_featured');
        });
    }

    public function down(): void
    {
        if (!Schema::hasColumn('events', 'has_awards')) {
            return;
        }

        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('has_awards');
        });
    }
};

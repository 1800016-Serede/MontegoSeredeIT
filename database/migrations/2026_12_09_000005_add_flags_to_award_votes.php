<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Organisers need to mark a vote for review without deleting it, so a flagged
 * vote keeps its audit trail (who flagged it, when, and why).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('award_votes', 'flagged_at')) {
            return;
        }

        Schema::table('award_votes', function (Blueprint $table) {
            $table->timestamp('flagged_at')->nullable();
            $table->unsignedBigInteger('flagged_by')->nullable();
            $table->string('flag_reason', 255)->nullable();
            $table->index('flagged_at');
        });
    }

    public function down(): void
    {
        if (!Schema::hasColumn('award_votes', 'flagged_at')) {
            return;
        }

        Schema::table('award_votes', function (Blueprint $table) {
            $table->dropIndex(['flagged_at']);
            $table->dropColumn(['flagged_at', 'flagged_by', 'flag_reason']);
        });
    }
};

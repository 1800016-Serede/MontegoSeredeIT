<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Voters can be sent by a creator or campaign, and the code is kept so the
 * organiser can attribute votes later. Nothing is deducted here.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('award_votes', 'referral_code')) {
            return;
        }

        Schema::table('award_votes', function (Blueprint $table) {
            $table->string('referral_code', 40)->nullable();
            $table->index('referral_code');
        });
    }

    public function down(): void
    {
        if (!Schema::hasColumn('award_votes', 'referral_code')) {
            return;
        }

        Schema::table('award_votes', function (Blueprint $table) {
            $table->dropIndex(['referral_code']);
            $table->dropColumn('referral_code');
        });
    }
};

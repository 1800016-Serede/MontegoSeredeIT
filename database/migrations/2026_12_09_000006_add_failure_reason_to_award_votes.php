<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Why a vote payment failed, so the payment screen can tell the voter
     * instead of only logging it.
     */
    public function up(): void
    {
        Schema::table('award_votes', function (Blueprint $table) {
            if (!Schema::hasColumn('award_votes', 'failure_reason')) {
                $table->string('failure_reason', 255)->nullable()->after('payment_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('award_votes', function (Blueprint $table) {
            if (Schema::hasColumn('award_votes', 'failure_reason')) {
                $table->dropColumn('failure_reason');
            }
        });
    }
};

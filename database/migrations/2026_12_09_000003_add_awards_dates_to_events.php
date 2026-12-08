<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Nomination and voting windows belong to the awards event, not to each
 * category: set them once when you switch the event on, and every category
 * added afterwards inherits them.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            if (!Schema::hasColumn('events', 'awards_nominations_open_at')) {
                $table->timestamp('awards_nominations_open_at')->nullable()->after('has_awards');
            }
            if (!Schema::hasColumn('events', 'awards_nominations_close_at')) {
                $table->timestamp('awards_nominations_close_at')->nullable()->after('awards_nominations_open_at');
            }
            if (!Schema::hasColumn('events', 'awards_voting_open_at')) {
                $table->timestamp('awards_voting_open_at')->nullable()->after('awards_nominations_close_at');
            }
            if (!Schema::hasColumn('events', 'awards_voting_close_at')) {
                $table->timestamp('awards_voting_close_at')->nullable()->after('awards_voting_open_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            foreach ([
                'awards_nominations_open_at',
                'awards_nominations_close_at',
                'awards_voting_open_at',
                'awards_voting_close_at',
            ] as $column) {
                if (Schema::hasColumn('events', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

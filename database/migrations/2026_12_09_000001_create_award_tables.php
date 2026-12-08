<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Awards module: nomination categories, nominees, vote bundles and paid votes.
 *
 * Awards hang off an existing event, so a gala or awards night is just an
 * event with one or more award categories attached.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── Categories ────────────────────────────────────────────────
        Schema::create('award_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->string('image')->nullable();

            // Nomination window
            $table->dateTime('nominations_open_at')->nullable();
            $table->dateTime('nominations_close_at')->nullable();

            // Voting window
            $table->dateTime('voting_open_at')->nullable();
            $table->dateTime('voting_close_at')->nullable();

            // Money
            $table->decimal('nomination_fee', 12, 2)->default(0);
            $table->decimal('vote_price', 12, 2)->default(0);
            $table->string('currency', 3)->default('KES');

            // Controls
            $table->unsignedSmallInteger('min_votes_per_order')->default(1);
            $table->unsignedSmallInteger('max_votes_per_order')->default(100);
            $table->unsignedSmallInteger('free_votes_per_email_per_day')->default(1);
            $table->boolean('require_approval')->default(true);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            $table->timestamps();

            $table->unique(['event_id', 'slug']);
            $table->index(['event_id', 'is_active']);
        });

        // ── Nominees ──────────────────────────────────────────────────
        Schema::create('award_nominees', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('award_category_id')->constrained('award_categories')->cascadeOnDelete();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();

            $table->string('name');
            $table->string('slug');
            $table->string('organisation')->nullable();
            $table->string('role_title')->nullable();
            $table->text('bio')->nullable();
            $table->string('image')->nullable();

            // Nominee contact (optional, used for approval notices)
            $table->string('contact_email')->nullable();
            $table->string('contact_phone', 30)->nullable();

            // Who nominated them
            $table->string('nominator_name')->nullable();
            $table->string('nominator_email')->nullable();
            $table->string('nominator_phone', 30)->nullable();

            $table->string('nomination_ref', 20)->unique();
            $table->string('status', 20)->default('pending'); // pending|approved|rejected
            $table->string('rejection_reason')->nullable();

            // Nomination fee tracking
            $table->boolean('is_paid')->default(false);
            $table->string('payment_method', 20)->nullable();
            $table->string('payment_reference')->nullable();
            $table->string('payment_status', 20)->default('not_required');

            // Denormalised tally, incremented atomically with each confirmed vote
            $table->unsignedBigInteger('votes_count')->default(0);

            $table->dateTime('approved_at')->nullable();
            $table->timestamps();

            $table->unique(['award_category_id', 'slug']);
            $table->index(['award_category_id', 'status']);
            $table->index(['event_id', 'status']);
        });

        // ── Vote bundles ──────────────────────────────────────────────
        // A null award_category_id means the bundle applies to every category.
        Schema::create('award_vote_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('award_category_id')->nullable()->constrained('award_categories')->cascadeOnDelete();
            $table->string('name');
            $table->unsignedSmallInteger('votes');
            $table->decimal('price', 12, 2);
            $table->string('currency', 3)->default('KES');
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['award_category_id', 'is_active']);
        });

        // ── Votes ─────────────────────────────────────────────────────
        Schema::create('award_votes', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('vote_ref', 20)->unique();

            $table->foreignId('award_category_id')->constrained('award_categories')->cascadeOnDelete();
            $table->foreignId('award_nominee_id')->constrained('award_nominees')->cascadeOnDelete();
            $table->foreignId('award_vote_package_id')->nullable()->constrained('award_vote_packages')->nullOnDelete();

            $table->unsignedInteger('votes');           // number of votes bought
            $table->decimal('unit_price', 12, 2)->default(0);
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('currency', 3)->default('KES');

            $table->string('voter_name')->nullable();
            $table->string('voter_email')->nullable();
            $table->string('voter_phone', 30)->nullable();

            $table->string('payment_method', 20);        // mpesa|card|free
            $table->string('payment_reference')->nullable();
            $table->string('payment_status', 20)->default('pending'); // pending|paid|failed
            $table->string('status', 20)->default('pending');         // pending|completed|failed
            $table->boolean('counted')->default(false);

            $table->json('gateway_payload')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->dateTime('paid_at')->nullable();

            $table->timestamps();

            $table->index(['award_nominee_id', 'status']);
            $table->index(['payment_status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('award_votes');
        Schema::dropIfExists('award_vote_packages');
        Schema::dropIfExists('award_nominees');
        Schema::dropIfExists('award_categories');
    }
};

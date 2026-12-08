<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class AwardCategory extends Model
{
    protected $fillable = [
        'event_id',
        'name',
        'slug',
        'description',
        'image',
        'nominations_open_at',
        'nominations_close_at',
        'voting_open_at',
        'voting_close_at',
        'nomination_fee',
        'vote_price',
        'currency',
        'min_votes_per_order',
        'max_votes_per_order',
        'free_votes_per_email_per_day',
        'require_approval',
        'is_active',
        'sort_order',
    ];

    /**
     * Defaults so a freshly created (unsaved) instance still has usable
     * limits, fees and flags instead of nulls.
     */
    protected $attributes = [
        'currency'                     => 'KES',
        'nomination_fee'               => 0,
        'vote_price'                   => 0,
        'min_votes_per_order'          => 1,
        'max_votes_per_order'          => 100,
        'free_votes_per_email_per_day' => 1,
        'require_approval'             => true,
        'is_active'                    => true,
        'sort_order'                   => 0,
    ];

    protected $casts = [
        'nominations_open_at'         => 'datetime',
        'nominations_close_at'        => 'datetime',
        'voting_open_at'              => 'datetime',
        'voting_close_at'             => 'datetime',
        'nomination_fee'              => 'decimal:2',
        'vote_price'                  => 'decimal:2',
        'min_votes_per_order'         => 'integer',
        'max_votes_per_order'         => 'integer',
        'free_votes_per_email_per_day'=> 'integer',
        'require_approval'            => 'boolean',
        'is_active'                   => 'boolean',
        'sort_order'                  => 'integer',
    ];

    // -------------------------------------------------------
    // Boot
    // -------------------------------------------------------
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (AwardCategory $category) {
            if (empty($category->slug)) {
                $category->slug = static::generateUniqueSlug($category->name, $category->event_id);
            }
        });
    }

    public static function generateUniqueSlug(string $name, ?int $eventId = null): string
    {
        $base = Str::slug($name) ?: 'category';
        $slug = $base;
        $i    = 1;

        while (static::where('event_id', $eventId)->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    // -------------------------------------------------------
    // Relationships
    // -------------------------------------------------------
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function nominees(): HasMany
    {
        return $this->hasMany(AwardNominee::class);
    }

    public function approvedNominees(): HasMany
    {
        return $this->hasMany(AwardNominee::class)
            ->where('status', 'approved')
            ->orderByDesc('votes_count')
            ->orderBy('name');
    }

    public function votePackages(): HasMany
    {
        return $this->hasMany(AwardVotePackage::class)->orderBy('sort_order')->orderBy('votes');
    }

    public function votes(): HasMany
    {
        return $this->hasMany(AwardVote::class);
    }

    // -------------------------------------------------------
    // Windows
    // -------------------------------------------------------
    /**
     * The event's dates are the default for every category, so a category only
     * needs its own dates when it genuinely differs from the rest.
     */
    public function effectiveNominationsOpenAt(): ?\Illuminate\Support\Carbon
    {
        return $this->nominations_open_at ?? $this->event?->awards_nominations_open_at;
    }

    public function effectiveNominationsCloseAt(): ?\Illuminate\Support\Carbon
    {
        return $this->nominations_close_at ?? $this->event?->awards_nominations_close_at;
    }

    public function effectiveVotingOpenAt(): ?\Illuminate\Support\Carbon
    {
        return $this->voting_open_at ?? $this->event?->awards_voting_open_at;
    }

    public function effectiveVotingCloseAt(): ?\Illuminate\Support\Carbon
    {
        return $this->voting_close_at ?? $this->event?->awards_voting_close_at;
    }

    public function nominationsOpen(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $now = now();
        $opens  = $this->effectiveNominationsOpenAt();
        $closes = $this->effectiveNominationsCloseAt();

        if ($opens && $now->lt($opens)) {
            return false;
        }

        if ($closes && $now->gt($closes)) {
            return false;
        }

        return true;
    }

    public function votingOpen(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $now = now();
        $opens  = $this->effectiveVotingOpenAt();
        $closes = $this->effectiveVotingCloseAt();

        if ($opens && $now->lt($opens)) {
            return false;
        }

        if ($closes && $now->gt($closes)) {
            return false;
        }

        return true;
    }

    public function getVotingStatusLabelAttribute(): string
    {
        if (!$this->is_active) {
            return 'Closed';
        }

        $opens  = $this->effectiveVotingOpenAt();
        $closes = $this->effectiveVotingCloseAt();

        if ($opens && now()->lt($opens)) {
            return 'Opens ' . $opens->format('j M, H:i');
        }

        if ($closes && now()->gt($closes)) {
            return 'Voting closed';
        }

        return 'Voting open';
    }

    public function getRequiresNominationPaymentAttribute(): bool
    {
        return (float) $this->nomination_fee > 0;
    }

    public function getIsFreeVotingAttribute(): bool
    {
        return (float) $this->vote_price <= 0;
    }

    // -------------------------------------------------------
    // Vote bundles
    // -------------------------------------------------------

    /**
     * Active bundles for this category, falling back to the global ones.
     *
     * @return Collection<int, AwardVotePackage>
     */
    public function effectiveVotePackages(): Collection
    {
        $packages = $this->votePackages()->where('is_active', true)->get();

        if ($packages->isNotEmpty()) {
            return $packages;
        }

        return AwardVotePackage::whereNull('award_category_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('votes')
            ->get();
    }

    /**
     * Price for a given number of votes, using bundles when they match.
     */
    public function priceForVotes(int $votes): float
    {
        $package = $this->effectiveVotePackages()->firstWhere('votes', $votes);

        if ($package) {
            return (float) $package->price;
        }

        return round($votes * (float) $this->vote_price, 2);
    }

    // -------------------------------------------------------
    // Scopes
    // -------------------------------------------------------
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

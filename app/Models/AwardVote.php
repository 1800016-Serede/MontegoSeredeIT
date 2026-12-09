<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class AwardVote extends Model
{
    protected $fillable = [
        'uuid',
        'vote_ref',
        'award_category_id',
        'award_nominee_id',
        'award_vote_package_id',
        'votes',
        'unit_price',
        'amount',
        'currency',
        'voter_name',
        'voter_email',
        'voter_phone',
        'referral_code',
        'payment_method',
        'payment_reference',
        'payment_status',
        'status',
        'counted',
        'gateway_payload',
        'ip_address',
        'user_agent',
        'paid_at',
    ];

    protected $casts = [
        'votes'           => 'integer',
        'unit_price'      => 'decimal:2',
        'amount'          => 'decimal:2',
        'counted'         => 'boolean',
        'gateway_payload' => 'array',
        'paid_at'         => 'datetime',
    ];

    // -------------------------------------------------------
    // Boot
    // -------------------------------------------------------
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (AwardVote $vote) {
            if (empty($vote->uuid)) {
                $vote->uuid = (string) Str::uuid();
            }

            if (empty($vote->vote_ref)) {
                $vote->vote_ref = static::generateVoteRef();
            }
        });
    }

    /**
     * 12 characters so it survives M-Pesa's AccountReference limit.
     */
    public static function generateVoteRef(): string
    {
        do {
            $ref = 'VT' . strtoupper(Str::random(10));
        } while (static::where('vote_ref', $ref)->exists());

        return $ref;
    }

    // -------------------------------------------------------
    // Relationships
    // -------------------------------------------------------
    public function nominee(): BelongsTo
    {
        return $this->belongsTo(AwardNominee::class, 'award_nominee_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(AwardCategory::class, 'award_category_id');
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(AwardVotePackage::class, 'award_vote_package_id');
    }

    // -------------------------------------------------------
    // State
    // -------------------------------------------------------
    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function isPending(): bool
    {
        return in_array($this->status, ['pending'], true);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'completed' => 'Completed',
            'failed'    => 'Failed',
            default     => 'Awaiting payment',
        };
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}

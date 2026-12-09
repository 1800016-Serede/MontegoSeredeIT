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
        'failure_reason',
        'status',
        'counted',
        'gateway_payload',
        'ip_address',
        'user_agent',
        'paid_at',
        'flagged_at',
        'flagged_by',
        'flag_reason',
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
    // Display
    // -------------------------------------------------------
    /**
     * 254725382392 and 0725382392 both read as 0725 382 392.
     */
    public function getFormattedPhoneAttribute(): ?string
    {
        $raw = preg_replace('/\D+/', '', (string) $this->voter_phone);

        if ($raw === '') {
            return $this->voter_phone;
        }

        if (str_starts_with($raw, '254') && strlen($raw) === 12) {
            $raw = '0' . substr($raw, 3);
        }

        if (strlen($raw) === 10 && str_starts_with($raw, '0')) {
            return substr($raw, 0, 4) . ' ' . substr($raw, 4, 3) . ' ' . substr($raw, 7);
        }

        return $this->voter_phone;
    }

    /**
     * The reference an organiser would quote back to the voter: the M-Pesa
     * receipt when there is one, otherwise our own vote reference.
     */
    public function getDisplayReferenceAttribute(): string
    {
        $reference = trim((string) $this->payment_reference);

        if ($reference === '' || str_starts_with($reference, 'FREE-')) {
            return (string) $this->vote_ref;
        }

        return $reference;
    }

    /**
     * Organisers read times in East Africa Time, the app stores UTC.
     */
    public function getLocalCreatedAtAttribute(): ?string
    {
        return $this->created_at
            ?->copy()
            ->timezone(\App\Support\SiteClock::tz())
            ->format('Y-m-d H:i:s');
    }

    public function isFlagged(): bool
    {
        return $this->flagged_at !== null;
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

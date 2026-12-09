<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class AwardNominee extends Model
{
    protected $fillable = [
        'uuid',
        'award_category_id',
        'event_id',
        'name',
        'slug',
        'organisation',
        'role_title',
        'bio',
        'image',
        'contact_email',
        'contact_phone',
        'nominator_name',
        'nominator_email',
        'nominator_phone',
        'nomination_ref',
        'status',
        'rejection_reason',
        'is_paid',
        'payment_method',
        'payment_reference',
        'payment_status',
        'votes_count',
        'approved_at',
    ];

    protected $casts = [
        'is_paid'     => 'boolean',
        'votes_count' => 'integer',
        'approved_at' => 'datetime',
    ];

    // -------------------------------------------------------
    // Boot
    // -------------------------------------------------------
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (AwardNominee $nominee) {
            if (empty($nominee->uuid)) {
                $nominee->uuid = (string) Str::uuid();
            }

            if (empty($nominee->nomination_ref)) {
                $nominee->nomination_ref = static::generateNominationRef();
            }

            if (empty($nominee->slug)) {
                $nominee->slug = static::generateUniqueSlug($nominee->name, $nominee->award_category_id);
            }
        });
    }

    /**
     * 12 characters so it survives M-Pesa's AccountReference limit.
     */
    public static function generateNominationRef(): string
    {
        do {
            $ref = 'NM' . strtoupper(Str::random(10));
        } while (static::where('nomination_ref', $ref)->exists());

        return $ref;
    }

    public static function generateUniqueSlug(string $name, ?int $categoryId = null): string
    {
        $base = Str::slug($name) ?: 'nominee';
        $slug = $base;
        $i    = 1;

        while (static::where('award_category_id', $categoryId)->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    // -------------------------------------------------------
    // Relationships
    // -------------------------------------------------------
    public function category(): BelongsTo
    {
        return $this->belongsTo(AwardCategory::class, 'award_category_id');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(AwardVote::class);
    }

    public function paidVotes(): HasMany
    {
        return $this->hasMany(AwardVote::class)->where('payment_status', 'paid');
    }

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------
    /**
     * Uploaded photos are stored as a disk path; pasted ones are absolute URLs.
     * Views need a usable src either way.
     */
    public function getImageUrlAttribute(): ?string
    {
        $image = $this->image;

        if (!$image) {
            return null;
        }

        if (Str::startsWith($image, ['http://', 'https://', '//', 'data:'])) {
            return $image;
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->url($image);
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim((string) $this->name)) ?: [];
        $parts = array_filter($parts);

        if (count($parts) === 0) {
            return '?';
        }

        if (count($parts) === 1) {
            return Str::upper(Str::substr($parts[0], 0, 2));
        }

        return Str::upper(Str::substr($parts[0], 0, 1) . Str::substr(end($parts), 0, 1));
    }

    public function getRankAttribute(): ?int
    {
        $category = $this->relationLoaded('category') ? $this->category : $this->category()->first();

        if (!$category) {
            return null;
        }

        $higher = $category->nominees()
            ->where('status', 'approved')
            ->where('votes_count', '>', $this->votes_count)
            ->count();

        return $higher + 1;
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}

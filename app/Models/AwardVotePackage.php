<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AwardVotePackage extends Model
{
    protected $fillable = [
        'award_category_id',
        'name',
        'votes',
        'price',
        'currency',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'votes'      => 'integer',
        'price'      => 'decimal:2',
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(AwardCategory::class, 'award_category_id');
    }

    public function getUnitPriceAttribute(): float
    {
        return $this->votes > 0 ? round((float) $this->price / $this->votes, 2) : 0.0;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

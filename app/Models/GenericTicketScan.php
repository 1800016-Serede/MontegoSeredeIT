<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GenericTicketScan extends Model
{
    protected $fillable = [
        'generic_ticket_id',
        'scanned_at',
        'scanned_by',
        'location',
    ];

    protected $casts = [
        'scanned_at' => 'datetime',
    ];

    // -------------------------------------------------------
    // Relationships
    // -------------------------------------------------------
    public function genericTicket(): BelongsTo
    {
        return $this->belongsTo(GenericTicket::class);
    }

    // -------------------------------------------------------
    // Scopes
    // -------------------------------------------------------
    public function scopeForTicket($query, int $ticketId)
    {
        return $query->where('generic_ticket_id', $ticketId);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventPaymentLog extends Model
{
    protected $fillable = [
        'event_booking_id',
        'booking_ref',
        'provider',
        'direction',
        'endpoint',
        'request_payload',
        'response_payload',
        'transaction_id',
        'status',
        'error_message',
    ];

    protected $casts = [
        'request_payload'  => 'array',
        'response_payload' => 'array',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(EventBooking::class, 'event_booking_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class EventBooking extends Model
{
    protected $fillable = [
        'uuid',
        'booking_ref',
        'event_id',
        'ticket_tier_id',
        'user_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'id_number',
        'quantity',
        'unit_price',
        'total_amount',
        'currency',
        'payment_method',
        'payment_reference',
        'payment_status',
        'mpesa_receipt_number',
        'status',
        'qr_code_path',
        'pdf_ticket_path',
        'ticket_used',
        'checked_in_at',
        'checked_in_by',
        'refund_requested',
        'refunded_at',
        'notes',
    ];

    protected $casts = [
        'quantity'         => 'integer',
        'unit_price'       => 'decimal:2',
        'total_amount'     => 'decimal:2',
        'ticket_used'      => 'boolean',
        'refund_requested' => 'boolean',
        'checked_in_at'    => 'datetime',
        'refunded_at'      => 'datetime',
    ];

    // -------------------------------------------------------
    // Boot
    // -------------------------------------------------------
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (EventBooking $booking) {
            if (empty($booking->uuid)) {
                $booking->uuid = (string) Str::uuid();
            }
            if (empty($booking->booking_ref)) {
                $booking->booking_ref = static::generateBookingRef();
            }
        });
    }

    /**
     * Generate a unique booking reference: MM-YYYY-XXXXXXX
     */
    public static function generateBookingRef(): string
    {
        do {
            $ref = 'MM-' . date('Y') . '-' . strtoupper(Str::random(7));
        } while (static::where('booking_ref', $ref)->exists());

        return $ref;
    }

    // -------------------------------------------------------
    // Relationships
    // -------------------------------------------------------
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function ticketTier(): BelongsTo
    {
        return $this->belongsTo(TicketTier::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function checkedInBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    public function paymentLogs(): HasMany
    {
        return $this->hasMany(EventPaymentLog::class);
    }

    // -------------------------------------------------------
    // Accessors
    // -------------------------------------------------------
    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'confirmed'  => 'success',
            'pending'    => 'warning',
            'cancelled'  => 'secondary',
            'refunded'   => 'info',
            default      => 'secondary',
        };
    }

    // -------------------------------------------------------
    // Scopes
    // -------------------------------------------------------
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeForEvent($query, int $eventId)
    {
        return $query->where('event_id', $eventId);
    }
}

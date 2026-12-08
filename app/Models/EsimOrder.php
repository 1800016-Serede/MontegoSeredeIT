<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EsimOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_reference',
        'user_id',
        'esim_bundle_id',
        'bundle_name',
        'quantity',
        'iccid',
        'matching_id',
        'smdp_address',
        'activation_code',
        'qr_code_url',
        'status',
        'esim_status',
        'amount_paid',
        'currency',
        'payment_method',
        'payment_reference',
        'customer_email',
        'customer_name',
        'customer_phone',
        'notes',
        'api_response',
        'activated_at',
        'expires_at',
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'api_response' => 'array',
        'activated_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    /**
     * Get the user who placed the order
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the bundle for this order
     */
    public function bundle()
    {
        return $this->belongsTo(EsimBundle::class, 'esim_bundle_id');
    }

    /**
     * Scope to get orders by status
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to get completed orders
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope to get pending orders
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Check if order is completed
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if eSIM is active
     */
    public function isActive(): bool
    {
        return $this->esim_status === 'active';
    }

    /**
     * Check if eSIM has expired
     */
    public function isExpired(): bool
    {
        return $this->esim_status === 'expired' || 
               ($this->expires_at && $this->expires_at->isPast());
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'completed' => 'success',
            'pending' => 'warning',
            'processing' => 'info',
            'failed' => 'danger',
            'refunded' => 'secondary',
            'expired' => 'dark',
            default => 'secondary',
        };
    }

    /**
     * Get eSIM status badge color
     */
    public function getEsimStatusColorAttribute(): string
    {
        return match($this->esim_status) {
            'active' => 'success',
            'created' => 'info',
            'installed' => 'primary',
            'depleted' => 'warning',
            'expired' => 'secondary',
            'revoked' => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Get formatted amount
     */
    public function getFormattedAmountAttribute(): string
    {
        $symbol = $this->currency === 'USD' ? '$' : $this->currency . ' ';
        return $symbol . number_format($this->amount_paid, 2);
    }

    /**
     * Get remaining days
     */
    public function getRemainingDaysAttribute(): ?int
    {
        if ($this->expires_at) {
            $days = now()->diffInDays($this->expires_at, false);
            return max(0, $days);
        }
        return null;
    }

    /**
     * Generate order reference
     */
    public static function generateReference(): string
    {
        return 'ESM-' . strtoupper(uniqid()) . '-' . date('ymd');
    }
}

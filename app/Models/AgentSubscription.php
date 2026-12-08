<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class AgentSubscription extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'agent_id',
        'agent_plan_id',
        'billing_cycle',
        'price',
        'currency',
        'starts_at',
        'ends_at',
        'trial_ends_at',
        'canceled_at',
        'paused_at',
        'status',
        'auto_renew',
        'stripe_subscription_id',
        'pesapal_subscription_id',
        'paypal_subscription_id',
        'mpesa_subscription_id',
        'payment_method',
        'cancellation_reason',
        'admin_notes'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'trial_ends_at' => 'datetime',
        'canceled_at' => 'datetime',
        'paused_at' => 'datetime',
        'auto_renew' => 'boolean',
    ];

    /**
     * Get the agent
     */
    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    /**
     * Get the plan
     */
    public function plan()
    {
        return $this->belongsTo(AgentPlan::class, 'agent_plan_id');
    }

    /**
     * Check if subscription is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active' || $this->status === 'trialing';
    }

    /**
     * Check if subscription is on trial
     */
    public function onTrial(): bool
    {
        return $this->status === 'trialing' && 
               $this->trial_ends_at && 
               $this->trial_ends_at->isFuture();
    }

    /**
     * Check if subscription is canceled
     */
    public function isCanceled(): bool
    {
        return $this->status === 'canceled' || $this->canceled_at !== null;
    }

    /**
     * Check if subscription is past due
     */
    public function isPastDue(): bool
    {
        return $this->status === 'past_due';
    }

    /**
     * Check if subscription has ended
     */
    public function hasEnded(): bool
    {
        return $this->ends_at && $this->ends_at->isPast();
    }

    /**
     * Get days remaining
     */
    public function getDaysRemaining(): int
    {
        if (!$this->ends_at) return 0;
        return max(0, now()->diffInDays($this->ends_at, false));
    }

    /**
     * Scope for active subscriptions
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['active', 'trialing']);
    }

    /**
     * Scope for expiring soon
     */
    public function scopeExpiringSoon($query, $days = 7)
    {
        return $query->active()
            ->whereDate('ends_at', '<=', now()->addDays($days));
    }

    /**
     * Cancel the subscription
     */
    public function cancel(string $reason = null): self
    {
        $this->update([
            'status' => 'canceled',
            'canceled_at' => now(),
            'cancellation_reason' => $reason,
            'auto_renew' => false,
        ]);

        return $this;
    }

    /**
     * Pause the subscription
     */
    public function pause(): self
    {
        $this->update([
            'status' => 'paused',
            'paused_at' => now(),
        ]);

        return $this;
    }

    /**
     * Resume the subscription
     */
    public function resume(): self
    {
        $this->update([
            'status' => 'active',
            'paused_at' => null,
        ]);

        return $this;
    }

    /**
     * Renew the subscription
     */
    public function renew(): self
    {
        $duration = $this->billing_cycle === 'yearly' ? 1 : 1;
        $unit = $this->billing_cycle === 'yearly' ? 'year' : 'month';

        $this->update([
            'starts_at' => now(),
            'ends_at' => now()->add($unit, $duration),
            'status' => 'active',
        ]);

        return $this;
    }

    /**
     * Mark as past due
     */
    public function markAsPastDue(): self
    {
        $this->update(['status' => 'past_due']);
        return $this;
    }

    /**
     * Get formatted price
     */
    public function getFormattedPrice(): string
    {
        return $this->currency . ' ' . number_format($this->price, 0);
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'active' => 'bg-success',
            'trialing' => 'bg-info',
            'past_due' => 'bg-warning',
            'canceled' => 'bg-danger',
            'paused' => 'bg-secondary',
            'expired' => 'bg-dark',
            default => 'bg-secondary',
        };
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AgentWalletTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_wallet_id',
        'agent_id',
        'type',
        'amount',
        'balance_before',
        'balance_after',
        'currency',
        'description',
        'reference',
        'source',
        'transactionable_type',
        'transactionable_id',
        'status',
        'mpesa_receipt_number',
        'mpesa_phone_number',
        'processed_by'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
    ];

    /**
     * Get the wallet
     */
    public function wallet()
    {
        return $this->belongsTo(AgentWallet::class, 'agent_wallet_id');
    }

    /**
     * Get the agent
     */
    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    /**
     * Get the related transactionable model
     */
    public function transactionable()
    {
        return $this->morphTo();
    }

    /**
     * Get the admin who processed
     */
    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Check if transaction is credit
     */
    public function isCredit(): bool
    {
        return $this->type === 'credit';
    }

    /**
     * Check if transaction is debit
     */
    public function isDebit(): bool
    {
        return $this->type === 'debit';
    }

    /**
     * Get formatted amount with sign
     */
    public function getFormattedAmount(): string
    {
        $sign = $this->isCredit() ? '+' : '-';
        return $sign . $this->currency . ' ' . number_format($this->amount, 2);
    }

    /**
     * Get source label
     */
    public function getSourceLabel(): string
    {
        return match($this->source) {
            'mpesa_topup' => 'M-Pesa Top-up',
            'bank_transfer' => 'Bank Transfer',
            'card_topup' => 'Card Top-up',
            'subscription_fee' => 'Subscription Fee',
            'commission_deduction' => 'Commission Deduction',
            'refund' => 'Refund',
            'adjustment' => 'Admin Adjustment',
            'bonus' => 'Bonus',
            default => ucfirst(str_replace('_', ' ', $this->source)),
        };
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'completed' => 'bg-success',
            'pending' => 'bg-warning',
            'failed' => 'bg-danger',
            'reversed' => 'bg-secondary',
            default => 'bg-secondary',
        };
    }

    /**
     * Scope for credits
     */
    public function scopeCredits($query)
    {
        return $query->where('type', 'credit');
    }

    /**
     * Scope for debits
     */
    public function scopeDebits($query)
    {
        return $query->where('type', 'debit');
    }

    /**
     * Scope for completed
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}

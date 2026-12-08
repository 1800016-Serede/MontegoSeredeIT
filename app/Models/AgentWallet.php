<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class AgentWallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'balance',
        'currency',
        'low_balance_threshold',
        'low_balance_alert_sent'
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'low_balance_threshold' => 'decimal:2',
        'low_balance_alert_sent' => 'boolean',
    ];

    /**
     * Get the agent
     */
    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    /**
     * Get wallet transactions
     */
    public function transactions()
    {
        return $this->hasMany(AgentWalletTransaction::class);
    }

    /**
     * Credit the wallet
     */
    public function credit(
        float $amount,
        string $description,
        string $source = 'mpesa_topup',
        string $reference = null,
        $transactionable = null,
        array $metadata = []
    ): AgentWalletTransaction {
        return DB::transaction(function () use ($amount, $description, $source, $reference, $transactionable, $metadata) {
            $balanceBefore = $this->balance;
            $this->increment('balance', $amount);
            $this->refresh();

            // Reset low balance alert if topped up
            if ($this->balance > $this->low_balance_threshold && $this->low_balance_alert_sent) {
                $this->update(['low_balance_alert_sent' => false]);
            }

            return $this->transactions()->create([
                'agent_id' => $this->agent_id,
                'type' => 'credit',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $this->balance,
                'currency' => $this->currency,
                'description' => $description,
                'reference' => $reference,
                'source' => $source,
                'transactionable_type' => $transactionable ? get_class($transactionable) : null,
                'transactionable_id' => $transactionable?->id,
                'mpesa_receipt_number' => $metadata['mpesa_receipt_number'] ?? null,
                'mpesa_phone_number' => $metadata['mpesa_phone_number'] ?? null,
            ]);
        });
    }

    /**
     * Debit the wallet
     */
    public function debit(
        float $amount,
        string $description,
        string $source = 'subscription_fee',
        string $reference = null,
        $transactionable = null
    ): AgentWalletTransaction {
        if ($amount > $this->balance) {
            throw new \Exception('Insufficient wallet balance');
        }

        return DB::transaction(function () use ($amount, $description, $source, $reference, $transactionable) {
            $balanceBefore = $this->balance;
            $this->decrement('balance', $amount);
            $this->refresh();

            // Check if low balance alert should be sent
            if ($this->balance <= $this->low_balance_threshold && !$this->low_balance_alert_sent) {
                $this->update(['low_balance_alert_sent' => true]);
                // TODO: Trigger low balance notification to agent
            }

            return $this->transactions()->create([
                'agent_id' => $this->agent_id,
                'type' => 'debit',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $this->balance,
                'currency' => $this->currency,
                'description' => $description,
                'reference' => $reference,
                'source' => $source,
                'transactionable_type' => $transactionable ? get_class($transactionable) : null,
                'transactionable_id' => $transactionable?->id,
            ]);
        });
    }

    /**
     * Check if wallet can pay amount
     */
    public function canPay(float $amount): bool
    {
        return $this->balance >= $amount;
    }

    /**
     * Check if balance is low
     */
    public function isLowBalance(): bool
    {
        return $this->balance <= $this->low_balance_threshold;
    }

    /**
     * Get formatted balance
     */
    public function getFormattedBalance(): string
    {
        return $this->currency . ' ' . number_format($this->balance, 2);
    }

    /**
     * Get or create wallet for agent
     * @param Agent|int $agent Agent model or agent ID
     */
    public static function getOrCreateForAgent(Agent|int $agent): self
    {
        $agentId = $agent instanceof Agent ? $agent->id : $agent;
        
        return static::firstOrCreate(
            ['agent_id' => $agentId],
            [
                'balance' => 0,
                'currency' => 'KES',
                'low_balance_threshold' => 500
            ]
        );
    }
}

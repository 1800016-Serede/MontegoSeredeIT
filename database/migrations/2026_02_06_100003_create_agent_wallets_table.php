<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('agent_wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained()->onDelete('cascade');
            
            // Wallet Balance
            $table->decimal('balance', 15, 2)->default(0);
            $table->string('currency', 3)->default('KES');
            
            // Low Balance Alert
            $table->decimal('low_balance_threshold', 10, 2)->default(500); // Alert when balance falls below this
            $table->boolean('low_balance_alert_sent')->default(false);
            
            $table->timestamps();
            
            // Only one wallet per agent
            $table->unique('agent_id');
        });

        // Wallet Transactions Table
        Schema::create('agent_wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_wallet_id')->constrained()->onDelete('cascade');
            $table->foreignId('agent_id')->constrained()->onDelete('cascade');
            
            // Transaction Details
            $table->enum('type', ['credit', 'debit']);
            $table->decimal('amount', 15, 2);
            $table->decimal('balance_before', 15, 2);
            $table->decimal('balance_after', 15, 2);
            $table->string('currency', 3)->default('KES');
            
            // Description & Reference
            $table->string('description');
            $table->string('reference')->nullable(); // M-Pesa transaction ID, etc.
            
            // Source
            $table->enum('source', [
                'mpesa_topup',
                'bank_transfer',
                'card_topup',
                'subscription_fee',
                'commission_deduction',
                'refund',
                'adjustment',
                'bonus'
            ]);
            
            // Related entities (manually created to avoid long index name)
            $table->string('transactionable_type')->nullable();
            $table->unsignedBigInteger('transactionable_id')->nullable();
            $table->index(['transactionable_type', 'transactionable_id'], 'wallet_txn_morphs_idx');
            
            // Status
            $table->enum('status', ['pending', 'completed', 'failed', 'reversed'])->default('completed');
            
            // M-Pesa specific fields
            $table->string('mpesa_receipt_number')->nullable();
            $table->string('mpesa_phone_number')->nullable();
            
            // Admin who processed (for manual adjustments)
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['agent_id', 'created_at']);
            $table->index('reference');
            $table->index('mpesa_receipt_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agent_wallet_transactions');
        Schema::dropIfExists('agent_wallets');
    }
};

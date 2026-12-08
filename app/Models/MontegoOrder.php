<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MontegoOrder extends Model
{
    use HasFactory;

    protected $table = 'montego_orders';

    protected $fillable = [
        'customer_name',
        'customer_email',
        'customer_phone',
        'item_count',
        'total',
        'status',
        'items',
        'notes',
        'firebase_id',
        'payment_method',
        'payment_status',
        'mpesa_checkout_request_id',
        'mpesa_merchant_request_id',
        'mpesa_receipt_number',
        'mpesa_phone_number',
        'mpesa_transaction_date',
        'payment_meta',
        'paid_at',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'items' => 'array',
        'payment_meta' => 'array',
        'paid_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function getTotalRevenueAttribute()
    {
        return $this->sum('total');
    }
}


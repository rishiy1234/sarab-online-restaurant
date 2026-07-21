<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'provider', 'method', 'status',
        'transaction_reference', 'amount', 'currency', 'provider_payload', 'paid_at',
    ];

    protected $casts = [
        'amount'           => 'decimal:2',
        'provider_payload' => 'array',
        'paid_at'          => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}

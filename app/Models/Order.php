<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number', 'user_id', 'address_id',
        'customer_name', 'customer_email', 'customer_phone',
        'fulfillment_type', 'status', 'payment_status', 'currency',
        'subtotal', 'discount_total', 'tax_total', 'delivery_fee', 'tip_total', 'grand_total',
        'delivery_address', 'customer_note', 'internal_note',
        'scheduled_for', 'placed_at', 'confirmed_at', 'completed_at', 'cancelled_at',
    ];

    protected $casts = [
        'delivery_address' => 'array',
        'subtotal'         => 'decimal:2',
        'discount_total'   => 'decimal:2',
        'tax_total'        => 'decimal:2',
        'delivery_fee'     => 'decimal:2',
        'tip_total'        => 'decimal:2',
        'grand_total'      => 'decimal:2',
        'scheduled_for'    => 'datetime',
        'placed_at'        => 'datetime',
        'confirmed_at'     => 'datetime',
        'completed_at'     => 'datetime',
        'cancelled_at'     => 'datetime',
    ];

    // Statuses that make sense for a restaurant order lifecycle.
    public const STATUSES = ['pending', 'confirmed', 'preparing', 'ready', 'completed', 'cancelled'];

    // Use the order number in URLs instead of the numeric id.
    public function getRouteKeyName(): string
    {
        return 'order_number';
    }

    public static function generateOrderNumber(): string
    {
        do {
            $number = 'ORD-'.now()->format('ymd').'-'.strtoupper(Str::random(5));
        } while (static::where('order_number', $number)->exists());

        return $number;
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

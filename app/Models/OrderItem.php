<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'menu_item_id', 'item_name', 'sku', 'item_description',
        'unit_price', 'quantity', 'line_total', 'selected_options', 'special_instructions',
    ];

    protected $casts = [
        'unit_price'       => 'decimal:2',
        'line_total'       => 'decimal:2',
        'selected_options' => 'array',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }
}

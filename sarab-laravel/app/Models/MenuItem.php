<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'name', 'slug', 'sku', 'description',
        'price', 'compare_at_price', 'image_path',
        'calories', 'preparation_minutes',
        'is_vegetarian', 'is_spicy', 'is_featured', 'is_available', 'sort_order',
    ];

    protected $casts = [
        'price'              => 'decimal:2',
        'compare_at_price'   => 'decimal:2',
        'is_vegetarian'      => 'boolean',
        'is_spicy'           => 'boolean',
        'is_featured'        => 'boolean',
        'is_available'       => 'boolean',
    ];

    // Auto-generate slug from name if not provided
    protected static function booted()
    {
        static::creating(function ($item) {
            if (empty($item->slug)) {
                $item->slug = Str::slug($item->name) . '-' . Str::random(5);
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}

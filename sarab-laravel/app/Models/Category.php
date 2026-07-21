<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'image_path', 'description', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    // Auto-generate slug from name if not provided
    protected static function booted()
    {
        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }
}

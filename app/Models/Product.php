<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'brand_id', 'name', 'slug', 'sku', 'description',
        'price', 'old_price', 'badge', 'rating', 'stock', 'image',
        'sizes', 'colors', 'is_featured', 'is_active',
    ];

    protected $casts = [
        'sizes' => 'array',
        'colors' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // দেখা যাওয়া রিভিউ থেকে গড় রেটিং আর সংখ্যা আবার হিসাব করে
    public function refreshRating(): void
    {
        $count = $this->reviews()->where('is_visible', true)->count();
        $average = $this->reviews()->where('is_visible', true)->avg('rating');

        $this->reviews_count = $count;
        $this->rating = $count > 0 ? round($average, 1) : 0;
        $this->save();
    }

    // পণ্যটা কিনে হাতে পেয়েছে (অর্ডার Delivered) এমন কাস্টমারই রিভিউ দিতে পারবে
    public function canBeReviewedBy($user): bool
    {
        if (!$user) {
            return false;
        }

        return OrderItem::where('product_id', $this->id)
            ->whereHas('order', function ($q) use ($user) {
                $q->where('user_id', $user->id)->where('status', 'delivered');
            })
            ->exists();
    }
}

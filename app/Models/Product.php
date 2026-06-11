<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Wishlist;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'thumbnail',
        'gallery',
        'sale_price',
        'original_price',
        'stock',
        'description',
        'color',
        'weight',

    ];

    protected $appends = ['isWishlisted'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function getIsWishlistedAttribute()
    {
        if (!Auth::check()) {
            return false;
        }

        return Wishlist::where('user_id', Auth::id())->where('product_id', $this->id)->exists();
    }
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}

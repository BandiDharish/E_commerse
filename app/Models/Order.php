<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Product;
use App\Models\Address;

class Order extends Model
{
    protected $fillable = [

        'user_id',
        'address_id',
        'product_id',
        'quantity',
        'product_summary',
        'payment_method',
        'subtotal',
        'shipping',
        'discount',
        'total_amount',
        'status'
    ];

    /**
     * User Relation
     */
    public function user()
    {
        return $this->belongsTo(
            User::class
        );
    }

    /**
     * Product Relation
     */
    public function product()
    {
        return $this->belongsTo( Product::class
        );
    }

    /**
     * Address Relation
     */
    public function address()
    {
        return $this->belongsTo( Address::class);
    }
    
}


<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Product;
use App\Models\Address;
use App\Models\Payment;

class Order extends Model
{
    protected $fillable = [

        'user_id',
        'address_id',
        'product_id',
        'quantity',
        'product_summary',
        'subtotal',
        'shipping',
        'discount',
        'total_amount',
        'status',

        // Tracking Dates
        'expected_delivery_date',
        'delivered_at',
        'cancelled_at',
    ];

    /**
     * Type Casting
     */
    protected $casts = [

        'subtotal' =>
        'decimal:2',

        'shipping' =>
        'decimal:2',

        'discount' =>
        'decimal:2',

        'total_amount' =>
        'decimal:2',

        'quantity' =>
        'integer',

        // Tracking Dates
        'expected_delivery_date' =>
        'datetime',

        'delivered_at' =>
        'datetime',

        'cancelled_at' =>
        'datetime',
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
        return $this->belongsTo(Product::class );
    }

    /**
     * Address Relation
     */
    public function address()
    {
        return $this->belongsTo(
            Address::class
        );
    }

    /**
     * Payment Relation
     */
    public function payment()
    {
        return $this->hasOne(
            Payment::class
        );
    }
 
}

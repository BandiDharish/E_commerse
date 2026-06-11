<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Order;
use App\Models\User;

class Payment extends Model
{
    protected $fillable = [

        'order_id',
        'user_id',
        'payment_method',
        'payment_gateway',
        'transaction_id',
        'gateway_order_id',
        'amount',
        'payment_status',
        'gateway_response',
    ];

    /**
     * Type Casting
     */
    protected $casts = [

        'amount' =>
        'decimal:2',

        'gateway_response' =>
        'array',
    ];

    /**
     * Order Relation
     */
    public function order()
    {
        return $this->belongsTo(
            Order::class
        );
    }

    /**
     * User Relation
     */
    public function user()
    {
        return $this->belongsTo(
            User::class
        );
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [

        'user_id',

        'first_name',
        'last_name',
        'email',
        'phone',

        'country',
        'city',
        'street',
        'state',
        'postal_code',
    ];

    /**
     * Address belongs to User
     */
    public function user()
    {
        return $this->belongsTo(
            User::class
        );
    }
}
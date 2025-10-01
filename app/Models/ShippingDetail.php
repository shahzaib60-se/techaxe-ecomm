<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'email',
        'address',
        'state',
        'country',
        'zip_code',
        'order_notes',
        'cart_items',
        'total',
        'order_number',
    ];

    protected $casts = [
        'cart_items' => 'array', // JSON cast
    ];
}


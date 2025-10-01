<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillingDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'payment_method',
        'account_holder_name',
        'account_number',
        'expiry_year',
        'expiry_month',
        'cvc',
        'order_number',
        'order_status',
        'expected_delivery_date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

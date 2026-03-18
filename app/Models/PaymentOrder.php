<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentOrder extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'package_name',
        'amount',
        'currency',
        'payment_method',
        'gateway_reference',
        'status',
        'notes',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoicePayment extends Model
{
    protected $fillable = [
        'user_id',
        'invoice_number',

        'from_name',
        'from_address',
        'from_contact',
        'from_number',

        'to_name',
        'to_address',
        'to_country',

        'currency',
        'status',
        'invoice_date',
        'billing_period',

        'description',
        'amount',

        'payment_method',
        'payment_info',

        'logo',
        'reference',
    ];
}
